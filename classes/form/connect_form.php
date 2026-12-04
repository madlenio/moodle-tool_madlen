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

namespace tool_madlen\form;

use tool_madlen\local\registration;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * "Connect Madlen" form: one field for the registration URL or invite code.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class connect_form extends \moodleform {
    /**
     * Form definition.
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement(
            'text',
            'registration',
            get_string('registrationurl', 'tool_madlen'),
            ['size' => 70, 'placeholder' => registration::DEFAULT_REGISTRATION_URL . '?invite=…']
        );
        $mform->setType('registration', PARAM_RAW_TRIMMED);
        $mform->addRule('registration', null, 'required', null, 'client');
        $mform->addHelpButton('registration', 'registrationurl', 'tool_madlen');

        $this->add_action_buttons(false, get_string('connect', 'tool_madlen'));
    }

    /**
     * Validate the pasted URL/code and check that Madlen answers for it.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array Errors keyed by element name.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        try {
            $url = registration::normalise_input((string)($data['registration'] ?? ''));
        } catch (\moodle_exception $e) {
            $errors['registration'] = get_string('errorinvalidinput', 'tool_madlen');
            return $errors;
        }
        $error = registration::preflight($url);
        if ($error !== null) {
            $errors['registration'] = get_string($error, 'tool_madlen', parse_url($url, PHP_URL_HOST));
        }
        return $errors;
    }
}
