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
use core\hook\output\before_http_headers;

/**
 * Unit tests for the hook callbacks of the Manas E-Lab theme.
 *
 * The primary navigation is no longer built by the theme: the four items of the
 * platform are custom menu items of the site, so the only callback left is the
 * one that puts the notice screens of the sign-in flow on the sign-in layout.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\hook_callbacks
 */
final class hook_callbacks_test extends advanced_testcase {
    /**
     * Puts a theme in use and prepares a page of the given page type.
     *
     * The layout starts as standard, which is the one the notice screens of the
     * flow get from the core.
     *
     * @param  string $theme    Name of the theme that is in use.
     * @param  string $pagetype Page type of the page under test.
     * @return void
     */
    private function set_up_page(string $theme, string $pagetype): void {
        global $CFG, $PAGE;

        $CFG->theme = $theme;
        $PAGE->reset_theme_and_output();
        $PAGE->set_context(context_system::instance());
        $PAGE->set_url('/login/signup.php');
        $PAGE->set_pagetype($pagetype);
        $PAGE->set_pagelayout('standard');
    }

    /**
     * Dispatches the callback against the page of the test.
     *
     * @return void
     */
    private function call_before_http_headers(): void {
        global $PAGE;

        hook_callbacks::before_http_headers(new before_http_headers($PAGE->get_renderer('core')));
    }

    /**
     * The confirmation notice of the sign-up form gets the sign-in layout.
     */
    public function test_the_sign_up_notice_gets_the_sign_in_layout(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'login-signup');

        $this->call_before_http_headers();

        $this->assertSame('login', $PAGE->pagelayout);
    }

    /**
     * The confirmation screen, which never sets a layout, gets the sign-in one.
     */
    public function test_the_confirmation_screen_gets_the_sign_in_layout(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'login-confirm');

        $this->call_before_http_headers();

        $this->assertSame('login', $PAGE->pagelayout);
    }

    /**
     * A page outside the sign-in flow keeps the layout the core gave it.
     */
    public function test_another_page_type_is_left_alone(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'site-index');

        $this->call_before_http_headers();

        $this->assertSame('standard', $PAGE->pagelayout);
    }

    /**
     * The callback only touches the pages of its own theme.
     */
    public function test_another_theme_is_left_alone(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('boost', 'login-signup');

        $this->call_before_http_headers();

        $this->assertSame('standard', $PAGE->pagelayout);
    }

    /**
     * The sign-up form asks for the module that adds the purpose of its fields,
     * with the text of the empty choice of its required menus.
     */
    public function test_the_sign_up_form_gets_the_accessibility_module(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'login-signup');

        $this->call_before_http_headers();

        $code = $PAGE->requires->get_end_code();
        $this->assertStringContainsString('enhanceSignup', $code);
        $this->assertStringContainsString(json_encode(get_string('choose') . '...'), $code);
    }

    /**
     * The pages of the booking activity get a name for the search of their tables.
     */
    public function test_the_booking_pages_get_a_label_for_their_search(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'mod-booking-view');

        $this->call_before_http_headers();

        $code = $PAGE->requires->get_end_code();
        $this->assertStringContainsString('labelSearch', $code);
        $this->assertStringContainsString(get_string('booking_search_label', 'theme_manaselab'), $code);
    }

    /**
     * Any other page asks for nothing.
     */
    public function test_another_page_gets_no_accessibility_module(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->set_up_page('manaselab', 'site-index');

        $this->call_before_http_headers();

        $this->assertStringNotContainsString('theme_manaselab/a11y', $PAGE->requires->get_end_code());
    }
}
