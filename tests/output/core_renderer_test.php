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

use advanced_testcase;

/**
 * Unit tests for the navbar slot of the Manas E-Lab renderer.
 *
 * What the slot carries is the language menu, for everyone, and the Create
 * account button, for whoever has no account. The menu itself is exported by
 * `\theme_manaselab\output\components\language_menu` and has its own test; what
 * is asserted here is who gets what in the bar.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\core_renderer::navbar_plugin_output
 */
final class core_renderer_test extends advanced_testcase {
    /**
     * The renderer of the theme, built on the page of the test.
     *
     * The renderer is instantiated directly instead of through the theme, so the
     * test does not depend on which theme the site has selected.
     *
     * @return core_renderer The renderer under test.
     */
    private function get_renderer(): core_renderer {
        global $PAGE;

        return new core_renderer($PAGE, RENDERER_TARGET_GENERAL);
    }

    /**
     * Installs a second translation, so the language menu has something to show.
     *
     * @param string $lang Code of the translation to fake.
     */
    private function install_translation(string $lang): void {
        global $CFG;

        mkdir("$CFG->dataroot/lang/$lang", 0777, true);
        get_string_manager()->reset_caches(true);
    }

    /**
     * A visitor is offered the language menu and an account.
     */
    public function test_a_visitor_gets_the_language_menu_and_an_account(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->setUser(null);
        $this->install_translation('ru');
        set_config('registerauth', 'email');

        $output = $this->get_renderer()->navbar_plugin_output();

        $this->assertStringContainsString('manaselab-lang', $output);
        $this->assertStringContainsString('manaselab-navbar-signup', $output);
        $this->assertStringContainsString('/login/signup.php', $output);
    }

    /**
     * A member keeps the language menu, which the core would have filed inside the user menu.
     */
    public function test_a_member_keeps_the_language_menu_and_gets_no_account_button(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->setUser($this->getDataGenerator()->create_user());
        $this->install_translation('ru');
        set_config('registerauth', 'email');

        $output = $this->get_renderer()->navbar_plugin_output();

        $this->assertStringContainsString('manaselab-lang', $output);
        $this->assertStringNotContainsString('manaselab-navbar-signup', $output);
    }

    /**
     * With self registration closed the visitor gets no button.
     */
    public function test_a_site_without_registration_offers_no_account(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->setUser(null);
        set_config('registerauth', '');

        $this->assertStringNotContainsString('manaselab-navbar-signup', $this->get_renderer()->navbar_plugin_output());
    }

    /**
     * On a site with one translation nobody gets a menu, member or visitor.
     */
    public function test_a_site_with_one_language_gets_no_menu(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->setUser($this->getDataGenerator()->create_user());

        $this->assertStringNotContainsString('manaselab-lang', $this->get_renderer()->navbar_plugin_output());
    }
}
