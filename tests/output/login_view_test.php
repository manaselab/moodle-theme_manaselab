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
use coding_exception;
use core\output\renderer_base;
use theme_manaselab\output\components\login_context;

/**
 * Unit tests for the sign-in page of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\login_view
 * @covers     \theme_manaselab\output\components\login_context
 */
final class login_view_test extends advanced_testcase {
    /**
     * The renderer the page and its panel are exported against.
     *
     * @return renderer_base The core renderer.
     */
    private function get_renderer(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * The page exports everything its template prints, whatever the page type.
     */
    public function test_the_page_exports_its_frame(): void {
        $this->resetAfterTest();

        $context = (new login_view(login_context::PAGE_LOGIN, 'class="pagelayout-login"'))
            ->export_for_template($this->get_renderer());

        $this->assertSame('class="pagelayout-login"', $context['bodyattributes']);
        $this->assertNotEmpty($context['sitename']);
        $this->assertNotEmpty($context['homeurl']);
        $this->assertSame(get_string('login_backtosite', 'theme_manaselab'), $context['backlabel']);
        $this->assertArrayHasKey('output', $context);
        // The language menu is rendered HTML, empty on a site with one translation.
        $this->assertIsString($context['langmenu']);
    }

    /**
     * The sign-in layout is the one Boost layout without the after main region slot,
     * so the page has to carry the institutional footer itself.
     */
    public function test_the_page_carries_the_institutional_footer(): void {
        $this->resetAfterTest();

        $context = (new login_view(login_context::PAGE_LOGIN))->export_for_template($this->get_renderer());

        $this->assertStringContainsString('manaselab-footer', $context['footer']);
        $this->assertStringContainsString('101236593', $context['footer']);
        $this->assertStringContainsString('EACEA', $context['footer']);
    }

    /**
     * Each of the three pages of the layout gets its own panel; anything else gets none.
     */
    public function test_the_context_panel_follows_the_page_type(): void {
        $this->resetAfterTest();

        foreach (array_keys(login_context::PAGES) as $pagetype) {
            $context = (new login_view($pagetype))->export_for_template($this->get_renderer());
            $this->assertStringContainsString('manaselab-login-context', $context['logincontext']);
            $this->assertStringContainsString("manaselab-login-context--$pagetype", $context['logincontext']);
        }

        // Multi-factor authentication and age verification also run on this layout.
        $context = (new login_view('admin-tool-mfa-auth'))->export_for_template($this->get_renderer());
        $this->assertSame('', $context['logincontext']);
    }

    /**
     * The panel of each page says what the platform is and offers the action the page lacks.
     */
    public function test_the_panel_exports_its_text_and_action(): void {
        $this->resetAfterTest();

        $expected = [
            login_context::PAGE_LOGIN => '/login/signup.php',
            login_context::PAGE_SIGNUP => '/login/index.php',
            login_context::PAGE_FORGOT => '/login/index.php',
        ];
        foreach ($expected as $pagetype => $target) {
            $panel = (new login_context($pagetype, true))->export_for_template($this->get_renderer());

            $this->assertSame($pagetype, $panel['pagetype']);
            $this->assertNotEmpty($panel['title']);
            $this->assertNotEmpty($panel['text']);
            $this->assertTrue($panel['hasaction']);
            $this->assertNotEmpty($panel['actionlabel']);
            $this->assertStringContainsString($target, $panel['actionurl']);
        }
    }

    /**
     * With self registration closed the sign-in panel keeps its text and loses its action.
     *
     * The other two panels lead back to a page that is always there, so they keep theirs.
     */
    public function test_a_site_without_registration_loses_only_the_action(): void {
        $this->resetAfterTest();

        $panel = (new login_context(login_context::PAGE_LOGIN, false))->export_for_template($this->get_renderer());
        $this->assertFalse($panel['hasaction']);
        $this->assertNotEmpty($panel['text']);

        $panel = (new login_context(login_context::PAGE_SIGNUP, false))->export_for_template($this->get_renderer());
        $this->assertTrue($panel['hasaction']);
    }

    /**
     * A page type the panel has no text for is a coding error, not an empty panel.
     */
    public function test_an_unknown_page_type_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        new login_context('login-elsewhere');
    }
}
