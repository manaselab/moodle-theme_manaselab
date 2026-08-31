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
 * Sign-in layout of the Manas E-Lab theme.
 *
 * Replaces the split screen of Boost with the single column of the visual system:
 * a slim header, the form of the core, the context panel of the theme and the
 * institutional footer. Everything the template needs is built by login_view.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_manaselab\output\login_view;

defined('MOODLE_INTERNAL') || die();

echo $OUTPUT->render(new login_view($PAGE->pagetype, $OUTPUT->body_attributes()));
