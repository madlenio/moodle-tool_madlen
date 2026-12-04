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
 * "Connect Madlen" admin page.
 *
 * @package    tool_madlen
 * @copyright  2026 Madlen Technology Ltd <https://madlen.io>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/mod/lti/locallib.php');

use tool_madlen\local\registration;

admin_externalpage_setup('tool_madlen');

$pageurl = new moodle_url('/admin/tool/madlen/index.php');
$PAGE->set_url($pageurl);

$action = optional_param('action', '', PARAM_ALPHA);
if ($action === 'enable') {
    require_sesskey();
    registration::enable(required_param('typeid', PARAM_INT));
    redirect($pageurl, get_string('enabled', 'tool_madlen'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$form = new \tool_madlen\form\connect_form($pageurl);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('connectmadlen', 'tool_madlen'));

if (optional_param('registered', 0, PARAM_BOOL)) {
    echo $OUTPUT->notification(get_string('registrationfinished', 'tool_madlen'), \core\output\notification::NOTIFY_INFO);
}

if ($data = $form->get_data()) {
    // Hand the URL to core's LTI Advantage registration, exactly like "Manage tools" > "Add LTI Advantage".
    $registrationurl = registration::normalise_input($data->registration);
    $frameurl = new moodle_url('/mod/lti/startltiadvregistration.php', [
        'url' => $registrationurl,
        'sesskey' => sesskey(),
    ]);
    $returnurl = new moodle_url($pageurl, ['registered' => 1]);
    echo $OUTPUT->render_from_template('tool_madlen/registration_frame', [
        'frameurl' => $frameurl->out(false),
        'cancelurl' => $pageurl->out(false),
    ]);
    $PAGE->requires->js_call_amd('tool_madlen/registration', 'init', [
        // The close message may come from the Madlen page or from core's "update existing tool?" page.
        [registration::origin_of($registrationurl), registration::origin_of($CFG->wwwroot)],
        $returnurl->out(false),
    ]);
    echo $OUTPUT->footer();
    exit;
}

$tools = [];
foreach (registration::get_madlen_tools() as $type) {
    $status = registration::get_status($type);
    $tool = [
        'name' => format_string($type->name, true, ['context' => context_system::instance()]),
        'domain' => $type->tooldomain,
        'statuslabel' => get_string('status_' . $status, 'tool_madlen'),
        'statushelp' => get_string('status_' . $status . '_help', 'tool_madlen'),
        'statusclass' => [
            registration::STATUS_CONNECTED => 'success',
            registration::STATUS_HIDDEN => 'info',
            registration::STATUS_PENDING => 'warning',
            registration::STATUS_REJECTED => 'danger',
        ][$status],
        'actionhtml' => '',
    ];
    if ($status === registration::STATUS_PENDING || $status === registration::STATUS_HIDDEN) {
        $label = $status === registration::STATUS_PENDING ? 'activateandshow' : 'showinchooser';
        $tool['actionhtml'] = $OUTPUT->single_button(
            new moodle_url($pageurl, ['action' => 'enable', 'typeid' => $type->id]),
            get_string($label, 'tool_madlen'),
            'post',
            ['type' => single_button::BUTTON_PRIMARY]
        );
    }
    $tools[] = $tool;
}

echo $OUTPUT->render_from_template('tool_madlen/status', [
    'intro' => get_string('intro', 'tool_madlen'),
    'hastools' => !empty($tools),
    'tools' => $tools,
    'manageurl' => (new moodle_url('/mod/lti/toolconfigure.php'))->out(false),
]);

$form->display();

echo $OUTPUT->footer();
