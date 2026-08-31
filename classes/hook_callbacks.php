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

use core\hook\navigation\primary_extend;
use core\hook\output\before_http_headers;
use core\navigation\navigation_node;
use core\navigation\views\primary;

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

    /**
     * Adds the four navigation items of the platform to the primary navigation.
     *
     * Community goes before the Dashboard node of the core; the other three go
     * after it and before Site administration. An item without a URL is skipped.
     *
     * @param  primary_extend $hook The primary navigation hook.
     * @return void
     */
    public static function extend_primary_navigation(primary_extend $hook): void {
        global $PAGE;

        // Hook callbacks are registered for every installed plugin, themes
        // included, so the theme has to check that it is the one in use.
        $theme = $PAGE->theme;
        if ($theme->name !== 'manaselab' && !in_array('manaselab', $theme->parents, true)) {
            return;
        }

        $view = $hook->get_primaryview();

        $keys = $view->get_children_key_list();
        self::add_navigation_node($view, 'community', $keys[0] ?? null);

        // Site administration is the last node the core adds, and it stays last.
        $keys = $view->get_children_key_list();
        $beforekey = in_array('siteadminnode', $keys, true) ? 'siteadminnode' : null;
        foreach (['calls', 'training', 'booking'] as $item) {
            self::add_navigation_node($view, $item, $beforekey);
        }
    }

    /**
     * Adds one navigation item, if it has a URL configured.
     *
     * @param  primary     $view      The primary navigation view.
     * @param  string      $item      One of manaselab::NAVIGATION_ITEMS.
     * @param  string|null $beforekey Key of the node to insert before, or null to append.
     * @return void
     */
    private static function add_navigation_node(primary $view, string $item, ?string $beforekey): void {
        $url = manaselab::get_navigation_url($item);
        if ($url === null) {
            return;
        }

        $node = navigation_node::create(
            get_string("nav_$item", 'theme_manaselab'),
            $url,
            navigation_node::TYPE_CUSTOM,
            null,
            "manaselab_$item",
        );

        $view->add_node($node, $beforekey);
    }
}
