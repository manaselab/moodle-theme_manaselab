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
use assign;
use core\context\module as context_module;
use stdClass;

/**
 * Unit tests for the work waiting to be reviewed.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\reviewqueue
 */
final class reviewqueue_test extends advanced_testcase {
    /** @var stdClass The space the activities of these tests live in. */
    private stdClass $course;

    /** @var stdClass Whoever teaches that space. */
    private stdClass $teacher;

    /** @var stdClass Whoever takes part in that space. */
    private stdClass $student;

    /**
     * Prepares one space with a teacher and a student.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course(['fullname' => 'Cold chain']);
        $this->teacher = $generator->create_user();
        $this->student = $generator->create_user();
        $generator->enrol_user($this->teacher->id, $this->course->id, 'editingteacher');
        $generator->enrol_user($this->student->id, $this->course->id, 'student');

        require_once($CFG->dirroot . '/mod/assign/locallib.php');
    }

    /**
     * Adds one assignment to the space of the test.
     *
     * @param  string   $name Name of the activity.
     * @return stdClass       The activity.
     */
    private function create_assignment(string $name = 'First delivery'): stdClass {
        return $this->getDataGenerator()->create_module('assign', [
            'course' => $this->course->id,
            'name' => $name,
            'assignsubmission_onlinetext_enabled' => 1,
            'submissiondrafts' => 0,
        ]);
    }

    /**
     * Hands in one piece of work as the student of the test.
     *
     * @param  stdClass $assignment The activity.
     * @return void
     */
    private function submit(stdClass $assignment): void {
        $this->getDataGenerator()->get_plugin_generator('mod_assign')->create_submission([
            'cmid' => $assignment->cmid,
            'userid' => $this->student->id,
            'onlinetext' => 'Here it is.',
        ]);
    }

    /**
     * With no space to scan there is nothing waiting.
     */
    public function test_no_space_gives_no_rows(): void {
        $this->setUser($this->teacher);

        $this->assertSame([], reviewqueue::find([], 6));
    }

    /**
     * A request for no rows reads nothing at all.
     */
    public function test_a_request_for_no_rows_reads_nothing(): void {
        $this->setUser($this->teacher);

        $this->assertSame([], reviewqueue::find([(int) $this->course->id], 0));
    }

    /**
     * An activity nobody has handed in has nothing waiting.
     */
    public function test_an_activity_with_no_work_gives_no_row(): void {
        $this->create_assignment();
        $this->setUser($this->teacher);

        $this->assertSame([], reviewqueue::find([(int) $this->course->id], 6));
    }

    /**
     * Work handed in and not yet graded is waiting for whoever can grade it.
     */
    public function test_work_waiting_to_be_graded_gives_a_row(): void {
        $assignment = $this->create_assignment();
        $this->submit($assignment);
        $this->setUser($this->teacher);

        $rows = reviewqueue::find([(int) $this->course->id], 6);

        $this->assertCount(1, $rows);
        $this->assertSame(1, $rows[0]->count);
        $this->assertSame((int) $this->course->id, $rows[0]->courseid);
        $this->assertSame('First delivery', $rows[0]->name);
        $this->assertSame('Cold chain', $rows[0]->spacename);
    }

    /**
     * Whoever cannot grade sees nothing waiting, whatever has been handed in.
     */
    public function test_somebody_who_cannot_grade_sees_nothing(): void {
        $assignment = $this->create_assignment();
        $this->submit($assignment);
        $this->setUser($this->student);

        $this->assertSame([], reviewqueue::find([(int) $this->course->id], 6));
    }

    /**
     * The rows stop at the number the caller asked for.
     */
    public function test_the_rows_stop_at_the_limit(): void {
        foreach (['First delivery', 'Second delivery'] as $name) {
            $this->submit($this->create_assignment($name));
        }
        $this->setUser($this->teacher);

        $this->assertCount(1, reviewqueue::find([(int) $this->course->id], 1));
        $this->assertCount(2, reviewqueue::find([(int) $this->course->id], 6));
    }

    /**
     * Work that has already been graded is not waiting for anybody.
     *
     * The submission is still there and still counts as a submission of the
     * activity; what the dashboard asks for is what is left to do.
     */
    public function test_work_already_graded_stops_being_a_row(): void {
        global $DB;

        $assignment = $this->create_assignment();
        $this->submit($assignment);
        $this->setUser($this->teacher);

        $this->assertCount(1, reviewqueue::find([(int) $this->course->id], 6));

        $instance = new assign(context_module::instance($assignment->cmid), false, false);
        $grade = $instance->get_user_grade($this->student->id, true);
        $grade->grade = 80;
        $grade->grader = $this->teacher->id;
        $grade->timemodified = time() + MINSECS;
        $DB->update_record('assign_grades', $grade);

        $this->assertSame([], reviewqueue::find([(int) $this->course->id], 6));
    }

    /**
     * The scan gives up after a fixed number of activities, whatever the space holds.
     */
    public function test_the_scan_has_a_ceiling(): void {
        $this->assertGreaterThan(0, reviewqueue::MAX_ACTIVITIES);
        $this->assertLessThanOrEqual(20, reviewqueue::MAX_ACTIVITIES);
    }
}
