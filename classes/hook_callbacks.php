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

namespace theme_manaselab;

use core\hook\output\before_http_headers;
use theme_manaselab\models\call;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\enrolment;
use theme_manaselab\models\mentoring;
use theme_manaselab\models\reservation;
use theme_manaselab\output\drawer_blocks;

/**
 * Hook callbacks of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * @var string[] Page types that belong to the sign-in flow but do not ask for its layout.
     *
     * login/signup.php prints the confirmation notice at :92, before it sets the
     * sign-in layout at :103, and login/confirm.php never sets it at all. Both are
     * screens of the flow in the prototype, so the theme puts them on its layout.
     */
    private const SIGNIN_PAGETYPES = ['login-signup', 'login-confirm'];

    /**
     * Puts the notice screens of the sign-in flow on the sign-in layout.
     *
     * It also fills the drawer of the dashboard, and asks for the accessibility
     * attributes the theme adds to the sign-up form of the core and to the search of
     * the booking catalogue (theme_manaselab/a11y).
     *
     * This runs before the renderer resolves the layout file
     * (lib/classes/output/core_renderer.php:836 against :860), which is the last
     * moment the page layout can still be changed.
     *
     * @param  before_http_headers $hook The output hook.
     * @return void
     */
    public static function before_http_headers(before_http_headers $hook): void {
        $page = $hook->renderer->get_page();

        $theme = $page->theme;
        if ($theme->name !== 'manaselab' && !in_array('manaselab', $theme->parents, true)) {
            return;
        }

        if ($page->pagelayout !== 'login' && in_array($page->pagetype, self::SIGNIN_PAGETYPES, true)) {
            $page->set_pagelayout('login');
        }

        if (manaselab::is_dashboard($page) && isloggedin() && !isguestuser()) {
            self::add_drawer_blocks($hook);
        }

        if ($page->pagetype === 'login-signup') {
            $page->requires->js_call_amd('theme_manaselab/a11y', 'enhanceSignup', [
                get_string('choose') . '...',
            ]);
        }

        if (str_starts_with($page->pagetype, 'mod-booking-')) {
            $page->requires->js_call_amd('theme_manaselab/a11y', 'labelSearch', [
                get_string('booking_search_label', manaselab::COMPONENT),
            ]);
        }
    }

    /**
     * Adds the pieces of the theme to the right drawer of the dashboard.
     *
     * This is where those pieces read their data. It has to happen before the
     * layout asks the core for the blocks of the region, which is the moment the
     * core closes it for good (lib/blocklib.php:612-616).
     *
     * @param  before_http_headers $hook The output hook.
     * @return void
     */
    private static function add_drawer_blocks(before_http_headers $hook): void {
        global $USER;

        $userid = (int) $USER->id;
        $limit = manaselab::DASHBOARD_LIMIT;
        $projects = enrolment::find_by_type($userid, course_fields::TYPE_PROJECT, 1);
        $mentors = $projects === [] ? [] : mentoring::find_mentors_of($projects[0]->courseid, $limit);

        drawer_blocks::inject(
            $hook->renderer,
            $mentors,
            reservation::find_of_user($userid, $limit),
            array_slice(call::find_published(manaselab::get_frontpage_call_states()), 0, $limit),
        );
    }
}
