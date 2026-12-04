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
 * Return to the status page when the registration frame posts the LTI close message.
 *
 * Same contract as core mod_lti/tool_configure_controller: the tool's registration page
 * posts {subject: 'org.imsglobal.lti.close'} to its parent when it is done.
 *
 * @module     tool_madlen/registration
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Listen for the close message from the registration frame.
 *
 * @param {string[]} allowedOrigins Origins allowed to send the close message.
 * @param {string} returnUrl Where to go once registration is closed.
 */
export const init = (allowedOrigins, returnUrl) => {
    window.addEventListener('message', (e) => {
        if (!allowedOrigins.includes(e.origin)) {
            return;
        }
        if (e.data && e.data.subject === 'org.imsglobal.lti.close') {
            window.location.href = returnUrl;
        }
    });
};
