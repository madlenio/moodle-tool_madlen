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

namespace tool_madlen;

use tool_madlen\local\registration;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/lti/locallib.php');

#[\PHPUnit\Framework\Attributes\CoversClass(registration::class)]
/**
 * Tests for tool_madlen\local\registration.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \tool_madlen\local\registration
 */
final class registration_test extends \advanced_testcase {
    /**
     * Only https Madlen registration links (or a bare invite code) are handed to core.
     */
    public function test_normalise_input(): void {
        $this->assertSame(
            'https://api.madlen.io/api/lti/register?invite=abc123',
            registration::normalise_input('  abc123 ')
        );
        $this->assertSame(
            'https://lti.madlen.io/api/lti/register?invite=abc123',
            registration::normalise_input('https://LTI.Madlen.IO/api/lti/register?invite=abc123')
        );

        $rejected = [
            'http://api.madlen.io/api/lti/register?invite=abc123',
            'https://api.madlen.io.evil.example/api/lti/register?invite=abc123',
            'https://evilmadlen.io/api/lti/register?invite=abc123',
            'https://api.madlen.io/api/lti/launch?invite=abc123',
            'https://api.madlen.io/api/lti/register',
            'https://user:pass@api.madlen.io/api/lti/register?invite=abc123',
            'abc',
        ];
        foreach ($rejected as $input) {
            try {
                registration::normalise_input($input);
                $this->fail('Accepted ' . $input);
            } catch (\moodle_exception $e) {
                $this->assertSame('errorinvalidinput', $e->errorcode);
            }
        }
    }

    /**
     * Enabling activates a pending Madlen tool, shows it in the chooser and refuses other tools;
     * uninstalling removes the plugin icon again.
     */
    public function test_enable(): void {
        global $DB;
        $this->resetAfterTest();

        $madlenid = $this->create_type('api.madlen.io', LTI_TOOL_STATE_PENDING);
        $otherid = $this->create_type('tool.example.com', LTI_TOOL_STATE_PENDING);

        $tools = registration::get_madlen_tools();
        $this->assertSame([$madlenid], array_keys($tools));
        $this->assertSame(registration::STATUS_PENDING, registration::get_status($tools[$madlenid]));

        registration::enable($madlenid);

        $type = lti_get_type($madlenid);
        $this->assertEquals(LTI_TOOL_STATE_CONFIGURED, $type->state);
        $this->assertEquals(LTI_COURSEVISIBLE_ACTIVITYCHOOSER, $type->coursevisible);
        $this->assertStringEndsWith('/admin/tool/madlen/pix/icon.png', $type->icon);
        $this->assertSame(registration::STATUS_CONNECTED, registration::get_status($type));

        // Uninstall clears only the icon this plugin set; other tools keep theirs.
        $DB->set_field('lti_types', 'icon', 'https://tool.example.com/icon.png', ['id' => $otherid]);
        registration::clear_plugin_icons();
        $this->assertSame('', lti_get_type($madlenid)->icon);
        $this->assertSame('', lti_get_type($madlenid)->secureicon);
        $this->assertSame('https://tool.example.com/icon.png', lti_get_type($otherid)->icon);

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('errornotmadlentool', 'tool_madlen'));
        registration::enable($otherid);
    }

    /**
     * Create a site-level LTI 1.3 tool type the way dynamic registration does.
     *
     * @param string $domain Tool domain.
     * @param int $state Tool state.
     * @return int Type id.
     */
    private function create_type(string $domain, int $state): int {
        $type = (object)[
            'state' => $state,
            'course' => SITEID,
            'baseurl' => 'https://' . $domain . '/launch',
            'tooldomain' => $domain,
            'ltiversion' => LTI_VERSION_1P3,
            'clientid' => random_string(15),
            'coursevisible' => LTI_COURSEVISIBLE_PRECONFIGURED,
        ];
        $config = (object)[
            'lti_typename' => 'Tool ' . $domain,
            'lti_toolurl' => $type->baseurl,
            'lti_ltiversion' => LTI_VERSION_1P3,
            'lti_coursevisible' => LTI_COURSEVISIBLE_PRECONFIGURED,
        ];
        return lti_add_type($type, $config);
    }
}
