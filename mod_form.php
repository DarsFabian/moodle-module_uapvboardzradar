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
 * Form for 'mod_uapvboardzradar'.
 *
 * @package    mod_uapvboardzradar
 * @copyright  2026 Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * undocumented class
 */
class mod_uapvboardzradar_mod_form extends moodleform_mod {
    /**
     * Defines the form when creating the course
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('text', 'name', get_string('name', 'uapvboardzradar'), ['size' => '255']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        $mform->addElement('text', 'year', get_string('year', 'uapvboardzradar'), ['size' => '4']);
        $mform->setType('year', PARAM_INT);
        $mform->addRule('year', null, 'required', null, 'client');
        $mform->addRule('year', null, 'numeric', null, 'client');
        $mform->addRule('year', null, 'maxlength', 4, 'client');
        $mform->addRule('year', null, 'minlength', 4, 'client');

        $mform->addElement('text', 'apiurl', get_string('apiurl', 'uapvboardzradar'), ['size' => '255']);
        $mform->setType('apiurl', PARAM_TEXT);
        $mform->addRule('apiurl', null, 'required', null, 'client');

        $this->standard_intro_elements();
        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }
}
