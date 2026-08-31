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
    }
}
