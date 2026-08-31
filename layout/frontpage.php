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
 * Everything the template needs is built by frontpage_view. The three arrays of
 * cards are the data layer of the platform, which is not part of this phase, so
 * the bands render their validated empty state.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_manaselab\output\frontpage_view;

defined('MOODLE_INTERNAL') || die();

echo $OUTPUT->render(new frontpage_view($OUTPUT->body_attributes(['uses-drawers'])));
