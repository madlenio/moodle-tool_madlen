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

namespace tool_madlen\privacy;

/**
 * Privacy provider for tool_madlen.
 *
 * The plugin stores no personal data and sends none. It only changes the state of a
 * core External tool (mod_lti) type. Its one outgoing request is a HEAD request to the
 * Madlen registration link the admin pasted, which carries the one-time invite code and
 * nothing about any user. The registration itself is core LTI Advantage dynamic
 * registration (site-level tool data only). Personal data sent to Madlen during LTI
 * launches (name, email, roles) is sent by mod_lti, controlled by the tool's privacy
 * settings in Manage tools and declared by mod_lti's own privacy provider.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\null_provider {
    /**
     * Get the language string identifier explaining why this plugin stores no data.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
