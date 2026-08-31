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
use core\output\renderer_base;
use theme_manaselab\output\components\language_menu;

/**
 * Unit tests for the language menu of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\components\language_menu
 */
final class language_menu_test extends advanced_testcase {
    /**
     * The renderer the component is exported against.
     *
     * @return renderer_base The core renderer.
     */
    private function get_renderer(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * Installs a second translation, the way the test of the core renderable does.
     *
     * The folder carries no langconfig.php, so the name of the language falls back
     * to English and the core exports it as "English ‎(ru)‎". That is exactly the
     * shape this component has to take the code off, so it is the case worth
     * asserting: a name of one language with the suffix of another.
     *
     * @param string $lang Code of the translation to fake.
     */
    private function install_translation(string $lang): void {
        global $CFG;

        mkdir("$CFG->dataroot/lang/$lang", 0777, true);
        get_string_manager()->reset_caches(true);
    }

    /**
     * A site with one translation gets no menu, which is what the core does too.
     */
    public function test_a_site_with_one_language_has_no_menu(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');

        $this->assertSame([], (new language_menu($PAGE))->export_for_template($this->get_renderer()));
    }

    /**
     * With the language menu switched off site wide there is no menu either.
     */
    public function test_a_site_with_the_menu_switched_off_has_no_menu(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->install_translation('ru');
        set_config('langmenu', 0);

        $this->assertSame([], (new language_menu($PAGE))->export_for_template($this->get_renderer()));
    }

    /**
     * Every language becomes a row with its name on one side and its code on the other.
     */
    public function test_each_language_is_a_row_of_name_and_code(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->install_translation('ru');

        $context = (new language_menu($PAGE))->export_for_template($this->get_renderer());

        $this->assertTrue($context['hasmenu']);
        $this->assertCount(2, $context['items']);

        $rows = array_column($context['items'], null, 'code');
        $codes = array_keys($rows);
        sort($codes);
        $this->assertSame(['en', 'ru'], $codes);

        // The code the core appends to the name is off, and nothing else is.
        $this->assertSame('English', $rows['en']['native']);
        $this->assertSame('English', $rows['ru']['native']);
        $this->assertSame('English', $context['current']);
    }

    /**
     * The language being read is the marked row, and the only one that leads nowhere.
     */
    public function test_the_language_being_read_is_the_active_row(): void {
        global $PAGE;

        $this->resetAfterTest();
        $PAGE->set_url('/');
        $this->install_translation('ru');

        $rows = array_column(
            (new language_menu($PAGE))->export_for_template($this->get_renderer())['items'],
            null,
            'code',
        );

        $this->assertTrue($rows['en']['isactive']);
        $this->assertFalse($rows['ru']['isactive']);
        $this->assertStringContainsString('lang=ru', $rows['ru']['url']);
        $this->assertSame('ru', $rows['ru']['lang']);
    }
}
