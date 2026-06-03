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
 * API mock used for tests.
 *
 * @package
 * @copyright  2026 Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_login();

$uid = required_param('uid', PARAM_INT);
$year = required_param('year', PARAM_INT);

header('Content-Type: application/json');

echo json_encode([
    "data" => [
        [ "id" => 1, "titre" => "Item 1", "valeur1" => 13, "valeur2" => 28 ],
        [ "id" => 2, "titre" => "Item 2", "valeur1" => 24, "valeur2" => 20 ],
        [ "id" => 3, "titre" => "Item 3", "valeur1" => 8, "valeur2" => 15 ],
        [ "id" => 4, "titre" => "Item 4", "valeur1" => 15, "valeur2" => 25 ],
        [ "id" => 5, "titre" => "Item 5", "valeur1" => 21, "valeur2" => 18 ],
    ],
]);
