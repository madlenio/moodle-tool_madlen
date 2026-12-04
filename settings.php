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
 * Admin tree entry for tool_madlen.
 *
 * The page sits next to core's "Manage tools" (Site administration > Plugins >
 * Activity modules > External tool). If the External tool category is not in the
 * tree (mod_lti disabled), it falls back to Site administration > Plugins > Admin tools.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $parent = $ADMIN->locate('modltifolder') ? 'modltifolder' : 'tools';
    $ADMIN->add($parent, new admin_externalpage(
        'tool_madlen',
        new lang_string('connectmadlen', 'tool_madlen'),
        new moodle_url('/admin/tool/madlen/index.php'),
        'moodle/site:config'
    ));
}
