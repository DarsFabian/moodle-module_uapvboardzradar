<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin view.
 *
 * @package
 * @copyright  2026 Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
use core\user;


/** @var moodle_database $DB */
/** @var moodle_page $PAGE */
/** @var core_renderer $OUTPUT */
/** @var stdClass $USER */

require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('uapvboardzradar', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$moduleinstance = $DB->get_record('uapvboardzradar', ['id' => $cm->instance], '*', MUST_EXIST);

$PAGE->set_url('/mod/uapvboardzradar/view.php', ['id' => $cm->id]);

require_login($course, true, $cm);

global $USER;
$context = context_module::instance($cm->id, MUST_EXIST);

if (!$context instanceof \context) {
    throw new \moodle_exception('invalidcontext');
}

$PAGE->set_context($context);
$PAGE->set_title("Boardz");
$PAGE->set_heading($course->fullname);

$isalumni = strpos($USER->email, 'alumni.univ-avignon') !== false;
$canedit = has_capability('moodle/course:manageactivities', $context);
$isadmin = is_siteadmin();
$isediting = $PAGE->user_is_editing();
$isauthorized = $isalumni || (($canedit || $isadmin) && $isediting);

if (!$isauthorized) {
    throw new \moodle_exception(
        'error',
        'uapvboardzradar',
        new moodle_url(
            '/course/view.php',
            ['id' => $course->id]
        ),
        'Accès réservé.'
    );
}

echo $OUTPUT->header();

echo \html_writer::tag(
    'div',
    \html_writer::tag('canvas', '', ['id' => 'uapvRadarChart']),
    ['style' => 'position: relative; height:50vh; width:100%;']
);

$uid = $USER->username;
$year = $moduleinstance->year;
$apiurl = new moodle_url('/mod/uapvboardzradar/api.php');

$PAGE->requires->js_call_amd('mod_uapvboardzradar/chart', 'init', [
    'uapvRadarChart',
    $apiurl->out(false),
    $uid,
    $year,
    get_string('nodata', 'uapvboardzradar'),
]);

echo $OUTPUT->footer();
