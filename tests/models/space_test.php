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

namespace theme_manaselab\models;

use advanced_testcase;
use stdClass;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the learning spaces of the front page.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\space
 */
final class space_test extends advanced_testcase {
    use fields_fixture;

    /**
     * Starts every test with an empty request and an empty cache.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->manaselab_reset();
    }

    /**
     * Leaves nothing of this test behind for the next one.
     */
    protected function tearDown(): void {
        $this->manaselab_reset();
        parent::tearDown();
    }

    /**
     * Creates one course classified as a learning space.
     *
     * @param  string      $fullname  Name of the course.
     * @param  string|null $languages Value of the languages field.
     * @param  bool        $visible   Whether the course is visible.
     * @return stdClass               The course.
     */
    private function create_space(string $fullname, ?string $languages = null, bool $visible = true): stdClass {
        $record = [
            'fullname' => $fullname,
            'visible' => $visible ? 1 : 0,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_TRAINING,
            ),
        ];
        if ($languages !== null) {
            $record['customfield_' . course_fields::SPACE_LANGS] = $languages;
        }

        return $this->getDataGenerator()->create_course($record);
    }

    /**
     * Without the custom fields the band is empty instead of broken.
     */
    public function test_a_site_without_the_fields_publishes_nothing(): void {
        $this->getDataGenerator()->create_course(['fullname' => 'Something']);
        $this->manaselab_read_as_visitor();

        $this->assertSame([], space::find_by_type(course_fields::TYPE_TRAINING));
    }

    /**
     * A band of zero cards reads nothing at all.
     */
    public function test_a_band_of_no_cards_reads_nothing(): void {
        $this->create_manaselab_fields();
        $this->create_space('Prototyping');
        $this->manaselab_read_as_visitor();

        $this->assertSame([], space::find_by_type(course_fields::TYPE_TRAINING, 0));
    }

    /**
     * The spaces come back in alphabetical order.
     */
    public function test_the_spaces_are_ordered_by_name(): void {
        $this->create_manaselab_fields();
        $this->create_space('Zero to one');
        $this->create_space('Adding value');
        $this->create_space('Making things');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame(
            ['Adding value', 'Making things', 'Zero to one'],
            array_map(static fn(space $item): string => $item->get_name(), $spaces),
        );
    }

    /**
     * The band stops at the number of cards it was asked for, keeping the first ones.
     */
    public function test_the_band_is_cut_at_the_limit(): void {
        $this->create_manaselab_fields();
        $this->create_space('Alpha');
        $this->create_space('Beta');
        $this->create_space('Gamma');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING, 2);

        $this->assertCount(2, $spaces);
        $this->assertSame(['Alpha', 'Beta'], array_map(static fn(space $item): string => $item->get_name(), $spaces));
    }

    /**
     * A hidden course is not published, not even to whoever could see it.
     */
    public function test_a_hidden_course_is_not_published(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $this->create_space('Hidden one', null, false);
        $this->create_space('Visible one');
        $this->manaselab_reset();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertCount(1, $spaces);
        $this->assertSame('Visible one', $spaces[0]->get_name());
    }

    /**
     * A course of another type is not part of this band.
     */
    public function test_a_course_of_another_type_is_not_published(): void {
        $this->create_manaselab_fields();
        $this->getDataGenerator()->create_course([
            'fullname' => 'A call',
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_CALL,
            ),
        ]);
        $this->manaselab_read_as_visitor();

        $this->assertSame([], space::find_by_type(course_fields::TYPE_TRAINING));
    }

    /**
     * A unit is an activity a visitor would see listed, and nothing else.
     */
    public function test_the_units_are_the_activities_a_visitor_would_see(): void {
        $this->create_manaselab_fields();
        $course = $this->create_space('Prototyping');
        $generator = $this->getDataGenerator();
        $generator->create_module('page', ['course' => $course->id]);
        $generator->create_module('page', ['course' => $course->id]);
        $generator->create_module('page', ['course' => $course->id], ['visible' => 0]);
        rebuild_course_cache($course->id, true);
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame(2, $spaces[0]->units);
    }

    /**
     * The languages are read as a list of keys and printed in their own language.
     */
    public function test_the_languages_are_read_as_a_list_of_keys(): void {
        $this->create_manaselab_fields();
        $this->create_space('Prototyping', 'ru, en');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame(['English', 'Русский'], $spaces[0]->get_language_names());
    }

    /**
     * A language key the vocabulary does not know is dropped, and the rest stay.
     */
    public function test_an_unknown_language_key_is_dropped(): void {
        $this->create_manaselab_fields();
        $this->create_space('Prototyping', 'en,klingon,tr');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame(['English', 'Türkçe'], $spaces[0]->get_language_names());
    }

    /**
     * A space with no languages set shows none, rather than all of them.
     */
    public function test_a_space_with_no_languages_shows_none(): void {
        $this->create_manaselab_fields();
        $this->create_space('Prototyping');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame([], $spaces[0]->get_language_names());
    }

    /**
     * The name of a space reaches the card filtered, and only filtered once.
     */
    public function test_the_name_is_filtered_exactly_once(): void {
        $this->create_manaselab_fields();
        $this->create_space('R&D Manas');
        $this->manaselab_read_as_visitor();

        $spaces = space::find_by_type(course_fields::TYPE_TRAINING);

        $this->assertSame('R&amp;D Manas', $spaces[0]->get_name());
    }
}
