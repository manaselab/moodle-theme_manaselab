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

use advanced_testcase;
use context_system;
use core\navigation\views\primary;

/**
 * Unit tests for the primary navigation of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\hook_callbacks
 */
final class hook_callbacks_test extends advanced_testcase {
    /**
     * Puts the theme in use and configures the given navigation items.
     *
     * @param  string[] $items Navigation items that get a URL.
     * @return void
     */
    private function set_up_theme(array $items): void {
        global $CFG, $PAGE;

        $CFG->theme = 'manaselab';
        foreach ($items as $item) {
            set_config("nav_{$item}_url", "/local/manaselab/$item.php", 'theme_manaselab');
        }
        $PAGE->set_context(context_system::instance());
        $PAGE->set_url('/');
    }

    /**
     * The keys of the primary navigation, in the order they are rendered.
     *
     * @return string[] Node keys.
     */
    private function get_primary_nav_keys(): array {
        global $PAGE;

        $view = new primary($PAGE);
        $view->initialise();

        return $view->get_children_key_list();
    }

    /**
     * With every item configured, the order is the one the consortium validated.
     */
    public function test_the_validated_order_is_produced(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->set_up_theme(manaselab::NAVIGATION_ITEMS);

        $this->assertSame([
            'manaselab_community',
            'myhome',
            'manaselab_calls',
            'manaselab_training',
            'manaselab_booking',
        ], $this->get_primary_nav_keys());
    }

    /**
     * Site administration stays the last node of the bar.
     */
    public function test_site_administration_stays_last(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->set_up_theme(manaselab::NAVIGATION_ITEMS);

        $keys = $this->get_primary_nav_keys();

        $this->assertSame('manaselab_community', reset($keys));
        $this->assertSame('siteadminnode', end($keys));
    }

    /**
     * An item without a URL configured is not rendered.
     */
    public function test_items_without_a_url_are_skipped(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->set_up_theme(['community', 'booking']);

        $this->assertSame([
            'manaselab_community',
            'myhome',
            'manaselab_booking',
        ], $this->get_primary_nav_keys());
    }

    /**
     * Without a session there is no Dashboard, and the four items keep their order.
     */
    public function test_a_visitor_does_not_get_the_dashboard(): void {
        $this->resetAfterTest();
        $this->setUser(null);
        $this->set_up_theme(manaselab::NAVIGATION_ITEMS);

        $this->assertSame([
            'manaselab_community',
            'manaselab_calls',
            'manaselab_training',
            'manaselab_booking',
        ], $this->get_primary_nav_keys());
    }

    /**
     * The callback only touches the navigation of its own theme.
     */
    public function test_another_theme_is_left_alone(): void {
        global $CFG, $PAGE;

        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->set_up_theme(manaselab::NAVIGATION_ITEMS);
        $CFG->theme = 'boost';
        $PAGE->reset_theme_and_output();

        $keys = $this->get_primary_nav_keys();

        $this->assertNotContains('manaselab_community', $keys);
        $this->assertContains('myhome', $keys);
    }
}
