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
use core\context\system as context_system;
use core\output\renderer_base;
use core\url;
use theme_manaselab\output\components\card_call;
use theme_manaselab\output\components\card_project;
use theme_manaselab\output\components\card_space;
use theme_manaselab\output\components\list_row;

/**
 * Unit tests for the cards and the rows that print names of courses.
 *
 * Every name these components take has already been through format_string(), which
 * answers with HTML and not with plain text: it turns a bare ampersand into an
 * entity and leaves the markup the site allows. Printing it escaped again would
 * show the entity on screen, so the templates print these values raw and what is
 * asserted here is that the name reaches the page escaped exactly once.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\components\card_call
 * @covers     \theme_manaselab\output\components\card_space
 * @covers     \theme_manaselab\output\components\card_project
 * @covers     \theme_manaselab\output\components\list_row
 */
final class cards_test extends advanced_testcase {
    /**
     * Puts the page in a state where a template can be rendered.
     */
    protected function setUp(): void {
        global $PAGE;

        parent::setUp();
        $this->resetAfterTest();
        $PAGE->set_context(context_system::instance());
        $PAGE->set_url('/');
    }

    /**
     * The renderer the components are rendered against.
     *
     * @return renderer_base The core renderer.
     */
    private function get_renderer(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * The name of a course as format_string() hands it over.
     *
     * @return string The name, with its ampersand already turned into an entity.
     */
    private function formatted_name(): string {
        return format_string('R&D Manas', true, ['context' => context_system::instance()]);
    }

    /**
     * Asserts that one piece of HTML carries the name once and not twice escaped.
     *
     * @param  string $html The rendered component.
     * @return void
     */
    private function assert_escaped_once(string $html): void {
        $this->assertStringContainsString('R&amp;D Manas', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
    }

    /**
     * format_string() answers with an entity, which is what these tests build on.
     */
    public function test_the_core_hands_over_an_entity(): void {
        $this->assertSame('R&amp;D Manas', $this->formatted_name());
    }

    /**
     * The card of a call prints the name of the call escaped once.
     */
    public function test_the_card_of_a_call_prints_the_name_once_escaped(): void {
        $card = new card_call(
            title: $this->formatted_name(),
            url: new url('/course/view.php', ['id' => 2]),
            actionlabel: 'Read the call',
        );

        $this->assert_escaped_once($this->get_renderer()->render($card));
    }

    /**
     * The card of a learning space prints the name of the space escaped once.
     */
    public function test_the_card_of_a_space_prints_the_name_once_escaped(): void {
        $card = new card_space(
            title: $this->formatted_name(),
            summary: 'What the space teaches.',
            url: new url('/course/view.php', ['id' => 3]),
            actionlabel: 'Open space',
        );

        $this->assert_escaped_once($this->get_renderer()->render($card));
    }

    /**
     * The card of a project prints the name and the need escaped once.
     */
    public function test_the_card_of_a_project_prints_its_text_once_escaped(): void {
        $card = new card_project(
            title: $this->formatted_name(),
            need: format_string('Looking for R&D help', true, ['context' => context_system::instance()]),
        );

        $html = $this->get_renderer()->render($card);

        $this->assert_escaped_once($html);
        $this->assertStringContainsString('Looking for R&amp;D help', $html);
    }

    /**
     * A row of work prints its heading and its lines escaped once.
     */
    public function test_a_row_prints_its_heading_and_lines_once_escaped(): void {
        $row = new list_row(
            title: $this->formatted_name(),
            lines: [format_string('Bench & tools', true, ['context' => context_system::instance()])],
        );

        $html = $this->get_renderer()->render($row);

        $this->assert_escaped_once($html);
        $this->assertStringContainsString('Bench &amp; tools', $html);
    }

    /**
     * An empty line is dropped rather than printed as an empty paragraph.
     */
    public function test_an_empty_line_is_dropped(): void {
        $row = new list_row(title: 'Laser cutter', lines: ['', 'Basement']);
        $context = $row->export_for_template($this->get_renderer());

        $this->assertSame(['Basement'], $context['lines']);
    }

    /**
     * A card only advertises its action when it has both a label and a target.
     */
    public function test_a_card_needs_both_halves_of_its_action(): void {
        $renderer = $this->get_renderer();

        $withouturl = new card_call(title: 'A call', actionlabel: 'Read the call');
        $withoutlabel = new card_call(title: 'A call', url: new url('/course/view.php', ['id' => 2]));
        $complete = new card_call(
            title: 'A call',
            url: new url('/course/view.php', ['id' => 2]),
            actionlabel: 'Read the call',
        );

        $this->assertFalse($withouturl->export_for_template($renderer)['hasaction']);
        $this->assertFalse($withoutlabel->export_for_template($renderer)['hasaction']);
        $this->assertTrue($complete->export_for_template($renderer)['hasaction']);
    }
}
