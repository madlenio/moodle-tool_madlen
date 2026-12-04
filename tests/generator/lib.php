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

/**
 * Data generator for tool_madlen.
 *
 * @package    tool_madlen
 * @category   test
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tool_madlen_generator extends component_generator_base {
    /**
     * Create a site-level LTI 1.3 tool type the way core dynamic registration does.
     *
     * By default the type is pending and "preconfigured" only, which is what
     * mod/lti/openid-registration.php leaves behind after a registration.
     *
     * @param array|stdClass $record Fields: domain (required), name, state, coursevisible.
     * @return stdClass The lti_types record.
     */
    public function create_tool_type($record): stdClass {
        global $CFG;
        require_once($CFG->dirroot . '/mod/lti/locallib.php');

        $record = (array)$record;
        if (empty($record['domain'])) {
            throw new coding_exception('A tool type needs a domain.');
        }
        $domain = $record['domain'];
        $name = $record['name'] ?? 'Tool ' . $domain;
        $coursevisible = (int)($record['coursevisible'] ?? LTI_COURSEVISIBLE_PRECONFIGURED);

        $type = (object)[
            'state' => (int)($record['state'] ?? LTI_TOOL_STATE_PENDING),
            'course' => SITEID,
            'baseurl' => 'https://' . $domain . '/launch',
            'tooldomain' => $domain,
            'ltiversion' => LTI_VERSION_1P3,
            'clientid' => random_string(15),
            'coursevisible' => $coursevisible,
        ];
        $config = (object)[
            'lti_typename' => $name,
            'lti_toolurl' => $type->baseurl,
            'lti_ltiversion' => LTI_VERSION_1P3,
            'lti_coursevisible' => $coursevisible,
        ];
        return lti_get_type(lti_add_type($type, $config));
    }
}
