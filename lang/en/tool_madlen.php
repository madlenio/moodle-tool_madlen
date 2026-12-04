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
 * English strings for tool_madlen.
 *
 * @package    tool_madlen
 * @category   string
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activateandshow'] = 'Activate and show in activity chooser';
$string['connect'] = 'Connect Madlen';
$string['connectheading'] = 'Connect with a registration link';
$string['connectmadlen'] = 'Connect Madlen';
$string['enabled'] = 'Madlen is active. Teachers can now add it from the activity chooser.';
$string['errorinvalidinput'] = 'This is not a Madlen registration link. Paste the full link you received from Madlen (it starts with https:// and ends with ?invite=…) or the invite code on its own.';
$string['errorinvitenotfound'] = 'Madlen did not accept this registration link. It may have expired or already been used. Ask Madlen for a new link.';
$string['errornotmadlentool'] = 'This external tool is not a Madlen tool.';
$string['errorunreachable'] = 'Madlen could not be reached from this Moodle server. Check that the server can open https://{$a} and try again.';
$string['intro'] = 'Connect this Moodle site to Madlen so teachers can add Madlen content to their courses and receive grades in the gradebook. Paste the registration link you received from Madlen. Moodle will register Madlen as an LTI 1.3 external tool; you then activate it here.';
$string['managetools'] = 'Open Manage tools (all external tools)';
$string['pluginname'] = 'Madlen';
$string['privacy:metadata'] = 'The Madlen plugin stores no personal data. It only sets up the Madlen external tool. What an external tool launch sends to Madlen (such as name and email) is controlled by the privacy settings of that tool in Manage tools.';
$string['registrationfinished'] = 'The registration window was closed. If Madlen was registered, it appears below; activate it to make it available to teachers.';
$string['registrationframe'] = 'Madlen registration';
$string['registrationinprogress'] = 'Complete the steps below. This window closes automatically when Madlen is registered.';
$string['registrationurl'] = 'Registration link or invite code';
$string['registrationurl_help'] = 'The one-time link Madlen gave you, for example https://api.madlen.io/api/lti/register?invite=… You can also paste only the invite code.';
$string['showinchooser'] = 'Show in activity chooser';
$string['status_connected'] = 'Connected';
$string['status_connected_help'] = 'Teachers can add Madlen from the activity chooser.';
$string['status_hidden'] = 'Active, not in activity chooser';
$string['status_hidden_help'] = 'Madlen works, but teachers only find it under "External tool". Show it in the activity chooser to make it easy to find.';
$string['status_none'] = 'Madlen is not connected to this site yet.';
$string['status_pending'] = 'Waiting for activation';
$string['status_pending_help'] = 'Madlen is registered. Activate it so teachers can add it to their courses.';
$string['status_rejected'] = 'Rejected';
$string['status_rejected_help'] = 'This registration was rejected in Manage tools. Connect again with a new link, or change it in Manage tools.';
$string['statusheading'] = 'Madlen on this site';
