<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace tool_madlen\local;

use moodle_exception;
use moodle_url;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/lti/locallib.php');

/**
 * Helpers for connecting Madlen through core LTI Advantage dynamic registration.
 *
 * The protocol itself is handled entirely by mod_lti (startltiadvregistration.php,
 * openid-configuration.php, openid-registration.php). This class only validates the
 * registration URL the admin pastes, finds the Madlen tool types core created, and
 * makes an approved type visible in the activity chooser.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class registration {
    /** @var string Registration endpoint used when the admin pastes only an invite code. */
    const DEFAULT_REGISTRATION_URL = 'https://api.madlen.io/api/lti/register';

    /** @var string Path every Madlen registration URL must have. */
    const REGISTRATION_PATH = '/api/lti/register';

    /** @var string Domain that every Madlen host belongs to. */
    const MADLEN_DOMAIN = 'madlen.io';

    /** @var string Path of the icon given to Madlen tools that were registered without one. */
    const ICON_PATH = '/admin/tool/madlen/pix/icon.png';

    /** @var string Tool is approved and shown in the activity chooser. */
    const STATUS_CONNECTED = 'connected';

    /** @var string Tool is approved but only usable as a preconfigured tool. */
    const STATUS_HIDDEN = 'hidden';

    /** @var string Tool was registered and waits for the admin to activate it. */
    const STATUS_PENDING = 'pending';

    /** @var string Tool was rejected in Manage tools. */
    const STATUS_REJECTED = 'rejected';

    /**
     * Turn what the admin pasted (full registration URL or bare invite code) into a registration URL.
     *
     * @param string $input Pasted text.
     * @return string Normalised https registration URL.
     * @throws moodle_exception errorinvalidinput when the text is not a Madlen registration URL or invite code.
     */
    public static function normalise_input(string $input): string {
        $input = trim($input);

        if (preg_match('/^[A-Za-z0-9._~-]{6,256}$/', $input)) {
            $url = new moodle_url(self::DEFAULT_REGISTRATION_URL, ['invite' => $input]);
            return $url->out(false);
        }

        $parts = parse_url($input) ?: [];
        $query = [];
        parse_str($parts['query'] ?? '', $query);
        $valid = strtolower($parts['scheme'] ?? '') === 'https'
            && self::is_madlen_host($parts['host'] ?? '')
            && empty($parts['user']) && empty($parts['pass'])
            && rtrim($parts['path'] ?? '', '/') === self::REGISTRATION_PATH
            && !empty($query['invite']) && is_string($query['invite']);
        if (!$valid) {
            throw new moodle_exception('errorinvalidinput', 'tool_madlen');
        }

        $port = isset($parts['port']) ? ':' . (int)$parts['port'] : '';
        $url = new moodle_url(
            'https://' . strtolower($parts['host']) . $port . self::REGISTRATION_PATH,
            ['invite' => $query['invite']]
        );
        return $url->out(false);
    }

    /**
     * Whether a host name is madlen.io or one of its subdomains.
     *
     * @param string $host Host name.
     * @return bool
     */
    public static function is_madlen_host(string $host): bool {
        $host = strtolower(rtrim($host, '.'));
        return $host === self::MADLEN_DOMAIN || substr($host, -strlen('.' . self::MADLEN_DOMAIN)) === '.' . self::MADLEN_DOMAIN;
    }

    /**
     * Origin (scheme://host[:port]) of a URL, as browsers report it in postMessage events.
     *
     * @param string $url Absolute URL.
     * @return string
     */
    public static function origin_of(string $url): string {
        $parts = parse_url($url);
        return strtolower($parts['scheme'] ?? '') . '://' . strtolower($parts['host'] ?? '')
            . (isset($parts['port']) ? ':' . (int)$parts['port'] : '');
    }

    /**
     * Check that the registration URL answers before handing it to core.
     *
     * Only a missing endpoint/invite (404, 410), a server error or a network failure stop the
     * flow; any other answer is left for the registration page itself to handle.
     *
     * @param string $url Normalised registration URL.
     * @return string|null Language string identifier of the error, or null when the URL can be used.
     */
    public static function preflight(string $url): ?string {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');

        $curl = new \curl();
        $curl->head($url, ['CURLOPT_TIMEOUT' => 10, 'CURLOPT_CONNECTTIMEOUT' => 5]);
        if ($curl->get_errno()) {
            return 'errorunreachable';
        }
        $info = $curl->get_info();
        $code = (int)($info['http_code'] ?? 0);
        if ($code === 404 || $code === 410) {
            return 'errorinvitenotfound';
        }
        if ($code === 0 || $code >= 500) {
            return 'errorunreachable';
        }
        return null;
    }

    /**
     * Site-level LTI 1.3 tool types that point at a Madlen host.
     *
     * @return stdClass[] lti_types records keyed by id.
     */
    public static function get_madlen_tools(): array {
        global $DB;

        $like = $DB->sql_like('tooldomain', ':domain', false);
        $records = $DB->get_records_select(
            'lti_types',
            "course = :siteid AND ltiversion = :version AND {$like}",
            ['siteid' => SITEID, 'version' => LTI_VERSION_1P3, 'domain' => '%' . self::MADLEN_DOMAIN],
            'id ASC'
        );

        return array_filter($records, function (stdClass $type): bool {
            return self::is_madlen_host((string)$type->tooldomain);
        });
    }

    /**
     * Status of a Madlen tool type.
     *
     * @param stdClass $type lti_types record.
     * @return string One of the STATUS_* constants.
     */
    public static function get_status(stdClass $type): string {
        if ((int)$type->state === LTI_TOOL_STATE_PENDING) {
            return self::STATUS_PENDING;
        }
        if ((int)$type->state === LTI_TOOL_STATE_REJECTED) {
            return self::STATUS_REJECTED;
        }
        if ((int)$type->coursevisible === LTI_COURSEVISIBLE_ACTIVITYCHOOSER) {
            return self::STATUS_CONNECTED;
        }
        return self::STATUS_HIDDEN;
    }

    /**
     * Activate a Madlen tool type and show it in the activity chooser.
     *
     * Core dynamic registration creates tools as pending and "preconfigured" only. This makes the
     * tool usable by teachers in one step and gives it the Madlen icon when the registration did not
     * provide one.
     *
     * @param int $typeid lti_types id.
     * @throws moodle_exception errornotmadlentool when the id is not a site-level Madlen tool.
     */
    public static function enable(int $typeid): void {
        global $DB;

        $tools = self::get_madlen_tools();
        if (!isset($tools[$typeid])) {
            throw new moodle_exception('errornotmadlentool', 'tool_madlen');
        }
        $type = $tools[$typeid];

        $update = (object)[
            'id' => $type->id,
            'state' => LTI_TOOL_STATE_CONFIGURED,
            'coursevisible' => LTI_COURSEVISIBLE_ACTIVITYCHOOSER,
            'timemodified' => time(),
        ];
        $iconchanged = false;
        if (empty($type->icon) && empty($type->secureicon)) {
            $icon = (new moodle_url(self::ICON_PATH))->out(false);
            $update->icon = $icon;
            $update->secureicon = $icon;
            $iconchanged = true;
        }
        $DB->update_record('lti_types', $update);

        if ($iconchanged) {
            self::purge_course_caches($type->id);
        }
    }

    /**
     * Remove this plugin's icon from every External tool that uses it.
     *
     * Called on uninstall: the icon file goes away with the plugin, so the tools fall back to the
     * default External tool icon instead of showing a broken image.
     */
    public static function clear_plugin_icons(): void {
        global $DB;

        $iconlike = $DB->sql_like('icon', ':icon', false);
        $securelike = $DB->sql_like('secureicon', ':secureicon', false);
        $types = $DB->get_records_select(
            'lti_types',
            "{$iconlike} OR {$securelike}",
            ['icon' => '%' . self::ICON_PATH, 'secureicon' => '%' . self::ICON_PATH],
            '',
            'id, icon, secureicon'
        );
        foreach ($types as $type) {
            $update = (object)['id' => $type->id, 'timemodified' => time()];
            foreach (['icon', 'secureicon'] as $field) {
                if (substr((string)$type->$field, -strlen(self::ICON_PATH)) === self::ICON_PATH) {
                    $update->$field = '';
                }
            }
            $DB->update_record('lti_types', $update);
            self::purge_course_caches($type->id);
        }
    }

    /**
     * Rebuild the course caches of courses using a tool type, as core lti_update_type() does when an icon changes.
     *
     * @param int $typeid lti_types id.
     */
    private static function purge_course_caches(int $typeid): void {
        global $DB, $CFG;
        require_once($CFG->libdir . '/modinfolib.php');

        $courseids = $DB->get_fieldset_select('lti', 'DISTINCT course', 'typeid = ?', [$typeid]);
        foreach ($courseids as $courseid) {
            rebuild_course_cache($courseid, true);
        }
    }
}
