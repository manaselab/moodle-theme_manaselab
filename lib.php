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
 * Theme callbacks of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\output\theme_config;

/**
 * Returns the main SCSS content: theme tokens, the Boost default preset and theme components.
 *
 * @param  theme_config $theme The theme config object.
 * @return string The SCSS to compile.
 */
function theme_manaselab_get_main_scss_content(theme_config $theme): string {
    global $CFG;
    return file_get_contents($CFG->dirroot . '/theme/manaselab/scss/pre.scss')
        . file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss')
        . file_get_contents($CFG->dirroot . '/theme/manaselab/scss/post.scss');
}
