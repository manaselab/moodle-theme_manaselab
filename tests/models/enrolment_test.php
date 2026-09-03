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
 * Unit tests for the spaces a user is enrolled in.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\enrolment
 */
final class enrolment_test extends advanced_testcase {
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
     * Creates one course of the given kind of space.
     *
     * @param  string      $type     One of the space types of the platform, or the empty string for none.
     * @param  string      $fullname Name of the course.
     * @param  bool        $visible  Whether the course is visible.
     * @return stdClass              The course.
     */
    private function create_space(string $type, string $fullname = 'Space', bool $visible = true): stdClass {
        $record = ['fullname' => $fullname, 'visible' => $visible ? 1 : 0];
        if ($type !== '') {
            $record['customfield_' . course_fields::SPACE_TYPE] = $this->manaselab_option(
                course_fields::TYPES,
                $type,
            );
        }

        return $this->getDataGenerator()->create_course($record);
    }

    /**
     * The enrolments come back with the kind of space each one is.
     */
    public function test_the_enrolments_carry_the_kind_of_space(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $project = $this->create_space(course_fields::TYPE_PROJECT, 'A project');
        $training = $this->create_space(course_fields::TYPE_TRAINING, 'A training space');
        $this->getDataGenerator()->enrol_user($user->id, $project->id, 'student');
        $this->getDataGenerator()->enrol_user($user->id, $training->id, 'student');
        $this->manaselab_reset();

        $types = [];
        foreach (enrolment::find((int) $user->id) as $item) {
            $types[$item->courseid] = $item->type;
        }

        $this->assertSame(course_fields::TYPE_PROJECT, $types[$project->id]);
        $this->assertSame(course_fields::TYPE_TRAINING, $types[$training->id]);
    }

    /**
     * A course with no kind of space set carries no type.
     */
    public function test_a_course_with_no_type_carries_none(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->create_space('', 'Plain course');
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->manaselab_reset();

        $found = enrolment::find((int) $user->id);

        $this->assertCount(1, $found);
        $this->assertNull($found[0]->type);
    }

    /**
     * A hidden space is not part of the dashboard of the user.
     */
    public function test_a_hidden_space_is_left_out(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $hidden = $this->create_space(course_fields::TYPE_TRAINING, 'Hidden', false);
        $visible = $this->create_space(course_fields::TYPE_TRAINING, 'Visible');
        $this->getDataGenerator()->enrol_user($user->id, $hidden->id, 'student');
        $this->getDataGenerator()->enrol_user($user->id, $visible->id, 'student');
        $this->manaselab_reset();

        $found = enrolment::find((int) $user->id);

        $this->assertCount(1, $found);
        $this->assertSame((int) $visible->id, $found[0]->courseid);
    }

    /**
     * The spaces of one kind come back on their own, and cut at the limit.
     */
    public function test_the_spaces_of_one_kind_are_filtered_and_cut(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        foreach (['Alpha', 'Beta', 'Gamma'] as $name) {
            $course = $this->create_space(course_fields::TYPE_TRAINING, $name);
            $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        }
        $project = $this->create_space(course_fields::TYPE_PROJECT, 'A project');
        $this->getDataGenerator()->enrol_user($user->id, $project->id, 'student');
        $this->manaselab_reset();

        $this->assertCount(2, enrolment::find_by_type((int) $user->id, course_fields::TYPE_TRAINING, 2));
        $this->assertCount(1, enrolment::find_by_type((int) $user->id, course_fields::TYPE_PROJECT, 6));
        $this->assertSame([], enrolment::find_by_type((int) $user->id, course_fields::TYPE_TRAINING, 0));
    }

    /**
     * The kinds of space of a user come back without repetitions.
     */
    public function test_the_kinds_of_space_come_back_once_each(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        foreach (['Alpha', 'Beta'] as $name) {
            $course = $this->create_space(course_fields::TYPE_TRAINING, $name);
            $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        }
        $this->manaselab_reset();

        $this->assertSame([course_fields::TYPE_TRAINING], enrolment::types_of((int) $user->id));
    }

    /**
     * A teaching role reads as mentor and taking part reads as owner.
     */
    public function test_the_relation_of_the_user_to_the_space(): void {
        $this->create_manaselab_fields();
        $mentor = $this->getDataGenerator()->create_user();
        $owner = $this->getDataGenerator()->create_user();
        $course = $this->create_space(course_fields::TYPE_PROJECT, 'A project');
        $this->getDataGenerator()->enrol_user($mentor->id, $course->id, 'editingteacher');
        $this->getDataGenerator()->enrol_user($owner->id, $course->id, 'student');
        $this->manaselab_reset();

        $asmentor = enrolment::find((int) $mentor->id)[0];
        $asowner = enrolment::find((int) $owner->id)[0];

        $this->assertSame(enrolment::ROLE_MENTOR, $asmentor->get_role_key((int) $mentor->id));
        $this->assertSame(enrolment::ROLE_OWNER, $asowner->get_role_key((int) $owner->id));
    }

    /**
     * A role of another archetype reads as neither of the two.
     */
    public function test_a_role_of_another_archetype_reads_as_nothing(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->create_space(course_fields::TYPE_PROJECT, 'A project');
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'manager');
        $this->manaselab_reset();

        $this->assertNull(enrolment::find((int) $user->id)[0]->get_role_key((int) $user->id));
    }

    /**
     * The name of a space reaches the card filtered, and only filtered once.
     */
    public function test_the_name_is_filtered_exactly_once(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->create_space(course_fields::TYPE_TRAINING, 'R&D Manas');
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->manaselab_reset();

        $this->assertSame('R&amp;D Manas', enrolment::find((int) $user->id)[0]->get_name());
    }
}
