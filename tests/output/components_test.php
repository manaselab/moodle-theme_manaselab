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
use core\url;
use theme_manaselab\output\components\band;
use theme_manaselab\output\components\card_slider;
use theme_manaselab\output\components\empty_state;
use theme_manaselab\output\components\status_pill;
use theme_manaselab\output\components\taxonomy_tag;

/**
 * Unit tests for the base components of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\components\band
 * @covers     \theme_manaselab\output\components\card_slider
 * @covers     \theme_manaselab\output\components\empty_state
 * @covers     \theme_manaselab\output\components\status_pill
 * @covers     \theme_manaselab\output\components\taxonomy_tag
 */
final class components_test extends advanced_testcase {
    /**
     * The renderer the components are exported against.
     *
     * @return renderer_base The core renderer.
     */
    private function get_renderer(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * Every state of the two closed vocabularies carries a colour, an icon and a word.
     */
    public function test_the_state_vocabularies_are_complete(): void {
        $this->resetAfterTest();

        $states = [
            'equipment' => ['available', 'booked', 'maintenance', 'blocked'],
            'call' => ['draft', 'soon', 'open', 'closed', 'resolved', 'archived'],
        ];
        foreach ($states as $vocabulary => $keys) {
            foreach ($keys as $key) {
                $pill = $vocabulary === 'equipment'
                    ? status_pill::for_equipment_state($key)
                    : status_pill::for_call_state($key);
                $context = $pill->export_for_template($this->get_renderer());

                $this->assertContains($context['tone'], status_pill::TONES);
                $this->assertStringStartsWith('fa-solid fa-', $context['icon']);
                $this->assertSame(
                    get_string("state_{$vocabulary}_{$key}", 'theme_manaselab'),
                    $context['label']
                );
            }
        }
    }

    /**
     * A pill of a state that is not part of the vocabulary is a coding error.
     */
    public function test_an_unknown_state_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        status_pill::for_call_state('requireschanges');
    }

    /**
     * The pill template is the one of the theme.
     */
    public function test_the_pill_names_its_template(): void {
        $this->resetAfterTest();

        $pill = status_pill::for_equipment_state('available');

        $this->assertSame(
            'theme_manaselab/components/status_pill',
            $pill->get_template_name($this->get_renderer())
        );
    }

    /**
     * A tag without a target renders as text, one with a target as a link.
     */
    public function test_a_tag_exports_its_optional_target(): void {
        $this->resetAfterTest();

        $plain = new taxonomy_tag('Clean energy');
        $this->assertNull($plain->export_for_template($this->get_renderer())['url']);
        $this->assertSame('default', $plain->export_for_template($this->get_renderer())['variant']);

        $linked = new taxonomy_tag('Clean energy', 'brand', new url('/course/search.php'));
        $context = $linked->export_for_template($this->get_renderer());
        $this->assertStringContainsString('/course/search.php', $context['url']);
        $this->assertSame('brand', $context['variant']);
    }

    /**
     * A variant that is not part of the component is a coding error.
     */
    public function test_an_unknown_tag_variant_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        new taxonomy_tag('Clean energy', 'shiny');
    }

    /**
     * An empty state only advertises its action when it has both label and target.
     */
    public function test_an_empty_state_needs_both_halves_of_its_action(): void {
        $this->resetAfterTest();

        $without = new empty_state('No open calls yet', 'We will publish the next ones here.');
        $context = $without->export_for_template($this->get_renderer());
        $this->assertFalse($context['hasaction']);
        $this->assertNull($context['actionurl']);
        $this->assertSame('fa-solid fa-inbox', $context['icon']);

        $with = new empty_state(
            'No open calls yet',
            'We will publish the next ones here.',
            'fa-solid fa-inbox',
            'Browse training',
            new url('/course/')
        );
        $context = $with->export_for_template($this->get_renderer());
        $this->assertTrue($context['hasaction']);
        $this->assertStringContainsString('/course/', $context['actionurl']);
    }

    /**
     * A band exports its heading parts and passes its content through untouched.
     */
    public function test_a_band_passes_its_content_through(): void {
        $this->resetAfterTest();

        $band = new band('Open calls', '<p>Cards</p>', 'Take part', '', '', null, 'muted', 'manaselab-calls');
        $context = $band->export_for_template($this->get_renderer());

        $this->assertSame('Open calls', $context['title']);
        $this->assertSame('<p>Cards</p>', $context['content']);
        $this->assertSame('Take part', $context['eyebrow']);
        $this->assertSame('muted', $context['surface']);
        $this->assertSame('manaselab-calls', $context['id']);
        $this->assertFalse($context['hasaction']);
    }

    /**
     * A surface that is not part of the component is a coding error.
     */
    public function test_an_unknown_band_surface_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        new band('Open calls', '', '', '', '', null, 'neon');
    }

    /**
     * A slider passes each card through and says where it sits.
     */
    public function test_a_slider_announces_the_position_of_each_card(): void {
        $this->resetAfterTest();

        $slider = new card_slider('Learning spaces', ['<p>One</p>', '<p>Two</p>', '<p>Three</p>', '<p>Four</p>'], 3);
        $context = $slider->export_for_template($this->get_renderer());

        $this->assertSame('Learning spaces', $context['label']);
        $this->assertSame(3, $context['columns']);
        $this->assertCount(4, $context['slides']);
        $this->assertSame('<p>Two</p>', $context['slides'][1]['content']);
        $this->assertSame('2 of 4', $context['slides'][1]['position']);
    }

    /**
     * A number of cards per view the styles do not lay out is a coding error.
     */
    public function test_an_unsupported_slider_width_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        new card_slider('Learning spaces', ['<p>One</p>'], 5);
    }
}
