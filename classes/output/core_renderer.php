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

namespace theme_manaselab\output;

use core\url;
use theme_boost\output\core_renderer as boost_core_renderer;

/**
 * Core renderer of the Manas E-Lab theme.
 *
 * Extends the Boost renderer so that the five methods Boost overrides keep
 * working in the child theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends boost_core_renderer {
    /**
     * Adds the Create account button of the header to the navbar plugin slot.
     *
     * @return string HTML for the navbar.
     */
    public function navbar_plugin_output() {
        global $CFG;

        $output = parent::navbar_plugin_output();

        if (isloggedin() && !isguestuser()) {
            return $output;
        }

        require_once($CFG->libdir . '/authlib.php');
        if (!signup_is_enabled()) {
            return $output;
        }

        return $output . $this->render_from_template('theme_manaselab/components/navbar_signup', [
            'url' => (new url('/login/signup.php'))->out(false),
        ]);
    }
}
