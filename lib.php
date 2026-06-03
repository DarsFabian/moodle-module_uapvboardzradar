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
 * Handles background logic and course page display.
 *
 * @package
 * @copyright  2026 Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var moodle_database $DB */

/**
 * Returns the features
 * @param stdClass $feature
 * @return bool
 */
function uapvboardzradar_supports($feature) {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        default:
            return null;
    }
}

/**
 * Handles the addition of the instance.
 * @param stdClass $data
 * @param stdClass $mform
 * @return void
 */
function uapvboardzradar_add_instance($data, $mform) {
    global $DB;
    return $DB->insert_record('uapvboardzradar', $data);
}

/**
 * Handles the update of the instance.
 * @param stdClass $data
 * @param stdClass $mform
 * @return bool
 */
function uapvboardzradar_update_instance($data, $mform) {
    global $DB;
    return $DB->update_record('uapvboardzradar', $data);
}

/**
 * Handles the deletion of the instance.
 * @param stdClass $id
 * @return bool
 */
function uapvboardzradar_delete_instance($id) {
    global $DB;
    if (!$DB->record_exists('uapvboardzradar', ['id' => $id])) {
        return false;
    }
    $DB->delete_records('uapvboardzradar', ['id' => $id]);
    return true;
}

/**
 * Handles the display on the course page before clicking on the title.
 */
function uapvboardzradar_cm_info_dynamic(\cm_info $cm) {
    global $PAGE, $USER, $DB;

    $context = context_module::instance($cm->id, IGNORE_MISSING);
    if (!$context instanceof \context) {
        throw new \moodle_exception('invalidcontext');
    }

    $isalumni = (strpos($USER->email, 'alumni.univ-avignon') !== false);
    $canmanage = has_capability('moodle/course:manageactivities', $context);
    $isadmin = is_siteadmin();
    $isediting = $PAGE->user_is_editing();

    if (($canmanage || $isadmin) && !$isediting) {
        return;
    }

    if (!$canmanage && !$isadmin && !$isalumni) {
        $cm->set_user_visible(false);
        return;
    }

    $canvasid = 'uapvRadarChart_course_' . $cm->instance;

    $html = \html_writer::tag(
        'div',
        \html_writer::tag('canvas', '', ['id' => $canvasid]),
        ['style' => 'position: relative; height:300px; width:100%; margin-top: 15px; max-width: 600px;']
    );

    $cm->set_content($html);

    $moduleinstance = $DB->get_record('uapvboardzradar', ['id' => $cm->instance], '*', MUST_EXIST);
    $uid = $USER->username;
    $year = $moduleinstance->year;
    $apiurl = new moodle_url('/mod/uapvboardzradar/api.php');

    $PAGE->requires->js_call_amd('mod_uapvboardzradar/chart', 'init', [
        $canvasid,
        $apiurl->out(false),
        $uid,
        $year,
        get_string('nodata', 'uapvboardzradar'),
    ]);
}
