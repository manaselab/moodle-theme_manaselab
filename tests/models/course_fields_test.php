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
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the course custom fields the bands of the platform read.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\course_fields
 */
final class course_fields_test extends advanced_testcase {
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
     * An option of a select field resolves to the position the field stores, and back.
     */
    public function test_an_option_resolves_to_the_position_it_is_stored_as(): void {
        $this->create_manaselab_fields();

        $this->assertSame(1, course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_CALL));
        $this->assertSame(3, course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_PROJECT));
        $this->assertSame(course_fields::TYPE_CALL, course_fields::get_option_key(course_fields::SPACE_TYPE, 1));
        $this->assertSame(course_fields::TYPE_PROJECT, course_fields::get_option_key(course_fields::SPACE_TYPE, 3));
    }

    /**
     * A field the site has not created answers with nothing instead of raising.
     */
    public function test_a_field_the_site_has_not_created_answers_with_null(): void {
        $this->assertNull(course_fields::get(course_fields::SPACE_TYPE));
        $this->assertNull(course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_CALL));
        $this->assertNull(course_fields::get_option_key(course_fields::SPACE_TYPE, 1));
    }

    /**
     * An option the field does not have answers with nothing, in both directions.
     */
    public function test_an_option_the_field_does_not_have_answers_with_null(): void {
        $this->create_manaselab_fields();

        $this->assertNull(course_fields::get_option_value(course_fields::SPACE_TYPE, 'laboratory'));
        $this->assertNull(course_fields::get_option_key(course_fields::SPACE_TYPE, 99));
    }

    /**
     * The values of a set of courses come back by course and by short name.
     */
    public function test_the_values_of_a_set_of_courses_are_read_together(): void {
        $this->create_manaselab_fields();

        $call = $this->getDataGenerator()->create_course([
            'customfield_' . course_fields::SPACE_TYPE => 1,
        ]);
        $training = $this->getDataGenerator()->create_course([
            'customfield_' . course_fields::SPACE_TYPE => 2,
        ]);
        $this->manaselab_reset();

        $values = course_fields::get_values_of([(int) $call->id, (int) $training->id]);

        $this->assertCount(2, $values);
        $this->assertSame('1', (string) $values[$call->id][course_fields::SPACE_TYPE]);
        $this->assertSame('2', (string) $values[$training->id][course_fields::SPACE_TYPE]);
    }

    /**
     * A band is built once and served from the cache afterwards.
     */
    public function test_a_band_is_built_once_and_then_cached(): void {
        $built = 0;
        $build = function () use (&$built): array {
            $built++;
            return ['first', 'second'];
        };

        $this->assertSame(['first', 'second'], course_fields::cached('spaces_training_6', $build));
        $this->assertSame(['first', 'second'], course_fields::cached('spaces_training_6', $build));
        $this->assertSame(1, $built);
    }

    /**
     * Two bands that differ only in their settings do not share an entry.
     */
    public function test_two_bands_with_different_settings_do_not_share_an_entry(): void {
        course_fields::cached('spaces_training_6', static fn(): array => ['six']);
        course_fields::cached('spaces_training_3', static fn(): array => ['three']);

        $this->assertSame(['six'], course_fields::cached('spaces_training_6', static fn(): array => ['other']));
        $this->assertSame(['three'], course_fields::cached('spaces_training_3', static fn(): array => ['other']));
    }

    /**
     * Purging the cache makes the next reading build the band again.
     */
    public function test_purging_the_cache_builds_the_band_again(): void {
        course_fields::cached('calls_open', static fn(): array => ['before']);
        course_fields::purge_cache();

        $this->assertSame(['after'], course_fields::cached('calls_open', static fn(): array => ['after']));
    }
}
