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
use theme_manaselab\manaselab;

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

/**
 * Serves the files uploaded to the settings of the theme.
 *
 * @param  stdClass $course        The course the file belongs to.
 * @param  stdClass $cm            The course module the file belongs to.
 * @param  context  $context       The context of the file.
 * @param  string   $filearea      The file area, one of the two image settings of the theme.
 * @param  array    $args          The remaining path of the file, revision first.
 * @param  bool     $forcedownload Whether the file is sent as a download.
 * @param  array    $options       Options for sending the file.
 * @return bool                    False when the file cannot be served.
 */
function theme_manaselab_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_SYSTEM || !in_array($filearea, manaselab::FILEAREAS, true)) {
        send_file_not_found();
    }

    // Theme files are cacheable by browsers and proxies unless told otherwise.
    if (!array_key_exists('cacheability', $options)) {
        $options['cacheability'] = 'public';
    }

    return theme_config::load('manaselab')->setting_file_serve($filearea, $args, $forcedownload, $options);
}
