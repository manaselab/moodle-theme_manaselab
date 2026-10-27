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
use core_user;
use stdClass;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for who accompanies whom on the platform.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\mentoring
 */
final class mentoring_test extends advanced_testcase {
    use fields_fixture;

    /** @var stdClass The project the mentors of these tests belong to. */
    private stdClass $project;

    /**
     * Starts every test with an empty request, an empty cache and one project.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->manaselab_reset();
        $this->create_manaselab_fields();
        $this->project = $this->getDataGenerator()->create_course([
            'fullname' => 'Cold chain',
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
        ]);
    }

    /**
     * Leaves nothing of this test behind for the next one.
     */
    protected function tearDown(): void {
        $this->manaselab_reset();
        parent::tearDown();
    }

    /**
     * Adds one teacher to the project of the test.
     *
     * @param  int      $maildisplay One of the maildisplay values of the core.
     * @return stdClass              The teacher.
     */
    private function create_mentor(int $maildisplay): stdClass {
        $mentor = $this->getDataGenerator()->create_user([
            'firstname' => 'Aida',
            'lastname' => 'Nurlan',
            'email' => 'aida@example.com',
            'maildisplay' => $maildisplay,
        ]);
        $this->getDataGenerator()->enrol_user($mentor->id, $this->project->id, 'editingteacher');

        return $mentor;
    }

    /**
     * Adds one member to the project of the test and reads as them.
     *
     * @return stdClass The member.
     */
    private function create_member_and_read_as_them(): stdClass {
        $member = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($member->id, $this->project->id, 'student');
        $this->setUser($member);
        $this->manaselab_reset();

        return $member;
    }

    /**
     * A space with no teacher has no mentors.
     */
    public function test_a_space_with_no_teacher_has_no_mentors(): void {
        $this->create_member_and_read_as_them();

        $this->assertSame([], mentoring::find_mentors_of((int) $this->project->id, 6));
    }

    /**
     * The team is whoever takes part with a student role, never the mentors.
     */
    public function test_the_team_is_the_students_of_the_space(): void {
        $this->create_mentor(core_user::MAILDISPLAY_EVERYONE);
        $member = $this->create_member_and_read_as_them();

        $team = mentoring::find_team_of((int) $this->project->id, 6);

        $this->assertCount(1, $team);
        $this->assertSame(fullname($member), $team[0]->fullname);
        $this->assertSame([], mentoring::find_team_of((int) $this->project->id, 0));
    }

    /**
     * A request for no mentors reads nothing at all.
     */
    public function test_a_request_for_no_mentors_reads_nothing(): void {
        $this->create_mentor(core_user::MAILDISPLAY_EVERYONE);
        $this->create_member_and_read_as_them();

        $this->assertSame([], mentoring::find_mentors_of((int) $this->project->id, 0));
    }

    /**
     * A mentor comes back with the name, the initials and the role.
     */
    public function test_a_mentor_carries_a_name_initials_and_a_role(): void {
        $this->create_mentor(core_user::MAILDISPLAY_EVERYONE);
        $this->create_member_and_read_as_them();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertCount(1, $mentors);
        $this->assertSame('Aida Nurlan', $mentors[0]->fullname);
        $this->assertSame('AN', $mentors[0]->initials);
        $this->assertNotEmpty($mentors[0]->rolename);
    }

    /**
     * A mentor who publishes their address to everybody carries it.
     */
    public function test_an_address_published_to_everybody_is_carried(): void {
        $this->create_mentor(core_user::MAILDISPLAY_EVERYONE);
        $this->create_member_and_read_as_them();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertSame('aida@example.com', $mentors[0]->email);
    }

    /**
     * A mentor who hides their address does not carry it, and still shows up.
     */
    public function test_a_hidden_address_is_not_carried(): void {
        $this->create_mentor(core_user::MAILDISPLAY_HIDE);
        $this->create_member_and_read_as_them();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertCount(1, $mentors);
        $this->assertSame('', $mentors[0]->email);
    }

    /**
     * An address published to the space is carried to somebody inside it.
     */
    public function test_an_address_published_to_the_space_reaches_a_member(): void {
        $this->create_mentor(core_user::MAILDISPLAY_COURSE_MEMBERS_ONLY);
        $this->create_member_and_read_as_them();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertSame('aida@example.com', $mentors[0]->email);
    }

    /**
     * That same address does not reach somebody outside the space.
     */
    public function test_an_address_published_to_the_space_stops_at_its_door(): void {
        $this->create_mentor(core_user::MAILDISPLAY_COURSE_MEMBERS_ONLY);
        $outsider = $this->getDataGenerator()->create_user();
        $this->setUser($outsider);
        $this->manaselab_reset();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertSame('', $mentors[0]->email);
    }

    /**
     * Whoever holds the capability of the core sees the address anyway.
     */
    public function test_the_capability_of_the_core_opens_a_hidden_address(): void {
        $this->create_mentor(core_user::MAILDISPLAY_HIDE);
        $this->setAdminUser();
        $this->manaselab_reset();

        $mentors = mentoring::find_mentors_of((int) $this->project->id, 6);

        $this->assertSame('aida@example.com', $mentors[0]->email);
    }

    /**
     * A project with work waiting is asking for a review.
     */
    public function test_a_project_with_work_waiting_asks_for_a_review(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $this->project->id, 'editingteacher');
        $this->manaselab_reset();
        $item = enrolment::find((int) $user->id)[0];

        $this->assertSame('waitingreview', mentoring::health_of($item, true));
    }

    /**
     * A project just created says so, and an older one is on track.
     */
    public function test_the_health_of_a_project_is_read_from_what_happened(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $this->project->id, 'editingteacher');
        $this->manaselab_reset();
        $item = enrolment::find((int) $user->id)[0];

        $this->assertSame('justcreated', mentoring::health_of($item, false));

        $item->course->timecreated = time() - mentoring::NEW_PROJECT_WINDOW - DAYSECS;

        $this->assertSame('ontrack', mentoring::health_of($item, false));
    }

    /**
     * The projects a user accompanies are the ones they teach in, and no other.
     */
    public function test_the_projects_a_user_accompanies_are_the_ones_they_teach(): void {
        $user = $this->getDataGenerator()->create_user();
        $own = $this->getDataGenerator()->create_course([
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
        ]);
        $this->getDataGenerator()->enrol_user($user->id, $this->project->id, 'editingteacher');
        $this->getDataGenerator()->enrol_user($user->id, $own->id, 'student');
        $this->manaselab_reset();

        $mentored = mentoring::find_mentored_projects((int) $user->id, 6);

        $this->assertCount(1, $mentored);
        $this->assertSame((int) $this->project->id, $mentored[0]->courseid);
        $this->assertSame([], mentoring::find_mentored_projects((int) $user->id, 0));
    }
}
