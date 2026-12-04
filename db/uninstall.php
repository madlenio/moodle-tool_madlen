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
 * Uninstall steps for tool_madlen.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Stop Madlen tools from pointing at this plugin's icon once the plugin is gone.
 *
 * The External tools themselves belong to mod_lti and keep working; only the icon URL that
 * {@see \tool_madlen\local\registration::enable()} may have set is cleared, so Moodle falls back
 * to the default External tool icon instead of a broken image.
 *
 * @return bool
 */
function xmldb_tool_madlen_uninstall() {
    \tool_madlen\local\registration::clear_plugin_icons();
    return true;
}
