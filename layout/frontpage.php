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
 * Front page layout of the Manas E-Lab theme.
 *
 * Everything the template needs is built by frontpage_view. This is where the
 * page reads data: the calls, the learning spaces and the projects of the showcase
 * all come from the course custom fields of the site.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_manaselab\manaselab;
use theme_manaselab\models\call;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\project;
use theme_manaselab\models\space;
use theme_manaselab\output\frontpage_view;

defined('MOODLE_INTERNAL') || die();

echo $OUTPUT->render(new frontpage_view(
    bodyattributes: $OUTPUT->body_attributes(['uses-drawers']),
    calls: call::find_published(manaselab::get_frontpage_call_states()),
    spaces: space::find_by_type(course_fields::TYPE_TRAINING, manaselab::get_frontpage_space_limit()),
    projects: project::find_published(manaselab::get_frontpage_project_limit()),
));
