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
 * Dashboard layout of the Manas E-Lab theme.
 *
 * The shell is the one of theme/boost/layout/drawers.php, which is the layout this
 * page uses in Boost, with the block drawer kept and the central column replaced.
 * This is where the page reads data: the variant of the dashboard comes from the
 * enrolments and the roles of the user. Only the dashboard itself (page type
 * my-index) is painted here; any other page on the mydashboard layout is handed to
 * the drawers layout of Boost.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_manaselab\manaselab;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\enrolment;
use theme_manaselab\models\mentoring;
use theme_manaselab\models\nextstep;
use theme_manaselab\models\programme;
use theme_manaselab\models\reservation;
use theme_manaselab\models\reviewqueue;
use theme_manaselab\models\variant;
use theme_manaselab\output\dashboard_view;

defined('MOODLE_INTERNAL') || die();

// The core puts other pages on this layout too (message/index.php). Those get the
// drawers layout of Boost, as they would without the theme, and read nothing here.
if (!manaselab::is_dashboard($PAGE)) {
    require($CFG->dirroot . '/theme/boost/layout/drawers.php');
    return;
}

$manaselabuserid = (int) $USER->id;
$manaselablimit = manaselab::DASHBOARD_LIMIT;
$manaselabvariant = variant::resolve($manaselabuserid);
$manaselabprojects = [];
$manaselabnextstep = null;
$manaselabmentored = [];
$manaselabreviews = [];
// Every variant shows the bookings of the reader in the central column.
$manaselabbookings = reservation::find_of_user($manaselabuserid, $manaselablimit);
$manaselabtoday = [];
$manaselabprogrammes = programme::find_of_user($manaselabuserid, $manaselablimit);

if ($manaselabvariant === variant::PROJECT) {
    $manaselabprojects = enrolment::find_by_type($manaselabuserid, course_fields::TYPE_PROJECT, $manaselablimit);
    $manaselabnextstep = $manaselabprojects === []
        ? null
        : nextstep::find($manaselabuserid, $manaselabprojects[0]->courseid);
}

if ($manaselabvariant === variant::MENTOR) {
    $manaselabmentored = mentoring::find_mentored_projects($manaselabuserid, $manaselablimit);
    $manaselabreviews = reviewqueue::find(
        array_map(fn(enrolment $item): int => $item->courseid, $manaselabmentored),
        $manaselablimit,
    );
}

if ($manaselabvariant === variant::MANAGER) {
    $manaselabtoday = reservation::find_of_day(time(), manaselab::DASHBOARD_ROWS);
    $manaselabreviews = reviewqueue::find(
        array_map(
            fn(enrolment $item): int => $item->courseid,
            mentoring::find_mentored_projects($manaselabuserid, $manaselablimit),
        ),
        $manaselablimit,
    );
}

echo $OUTPUT->render(new dashboard_view(
    bodyattributes: $OUTPUT->body_attributes(['uses-drawers']),
    variant: $manaselabvariant,
    userid: $manaselabuserid,
    spaces: enrolment::find_by_type($manaselabuserid, course_fields::TYPE_TRAINING, $manaselablimit),
    projects: $manaselabprojects,
    nextstep: $manaselabnextstep,
    mentored: $manaselabmentored,
    reviews: $manaselabreviews,
    bookings: $manaselabbookings,
    today: $manaselabtoday,
    programmes: $manaselabprogrammes,
    featured: $manaselabprogrammes === [] ? programme::find_featured() : null,
));
