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
use core\context\course as context_course;
use core\context\system as context_system;
use stdClass;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the variant of the dashboard each user gets.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\variant
 */
final class variant_test extends advanced_testcase {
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
     * @param  string $type One of the space types of the platform.
     * @return stdClass     The course.
     */
    private function create_space(string $type): stdClass {
        return $this->getDataGenerator()->create_course([
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(course_fields::TYPES, $type),
        ]);
    }

    /**
     * The identifier of the first role of one archetype.
     *
     * @param  string $archetype Name of the archetype.
     * @return int               Identifier of the role.
     */
    private function role_of(string $archetype): int {
        $roleids = roles::of_archetype($archetype);
        $this->assertNotEmpty($roleids, "The site has no role of archetype $archetype");

        return $roleids[0];
    }

    /**
     * An account with no space of its own gets the empty dashboard.
     */
    public function test_an_account_with_nothing_gets_the_empty_variant(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $this->manaselab_reset();

        $this->assertSame(variant::NOTHING, variant::resolve((int) $user->id));
    }

    /**
     * An account enrolled in a learning space only gets the training dashboard.
     */
    public function test_an_account_with_learning_spaces_gets_the_training_variant(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->create_space(course_fields::TYPE_TRAINING);
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->manaselab_reset();

        $this->assertSame(variant::TRAINING, variant::resolve((int) $user->id));
    }

    /**
     * An account with a project of its own gets the project dashboard.
     */
    public function test_an_account_with_a_project_gets_the_project_variant(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $project = $this->create_space(course_fields::TYPE_PROJECT);
        $training = $this->create_space(course_fields::TYPE_TRAINING);
        $this->getDataGenerator()->enrol_user($user->id, $project->id, 'student');
        $this->getDataGenerator()->enrol_user($user->id, $training->id, 'student');
        $this->manaselab_reset();

        $this->assertSame(variant::PROJECT, variant::resolve((int) $user->id));
    }

    /**
     * Teaching in a project makes the account a mentor, ahead of its own spaces.
     */
    public function test_teaching_in_a_project_gives_the_mentor_variant(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $project = $this->create_space(course_fields::TYPE_PROJECT);
        $this->getDataGenerator()->enrol_user($user->id, $project->id, 'editingteacher');
        $this->manaselab_reset();

        $this->assertSame(variant::MENTOR, variant::resolve((int) $user->id));
        $this->assertTrue(variant::is_mentor((int) $user->id));
    }

    /**
     * Teaching in a learning space does not make the account a mentor.
     */
    public function test_teaching_in_a_learning_space_is_not_mentoring(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $training = $this->create_space(course_fields::TYPE_TRAINING);
        $this->getDataGenerator()->enrol_user($user->id, $training->id, 'editingteacher');
        $this->manaselab_reset();

        $this->assertFalse(variant::is_mentor((int) $user->id));
        $this->assertSame(variant::TRAINING, variant::resolve((int) $user->id));
    }

    /**
     * The administrator of the site runs the hub.
     */
    public function test_the_site_administrator_is_a_manager(): void {
        $this->create_manaselab_fields();
        $admin = get_admin();
        $this->manaselab_reset();

        $this->assertTrue(variant::is_manager((int) $admin->id));
        $this->assertSame(variant::MANAGER, variant::resolve((int) $admin->id));
    }

    /**
     * A manager role held at the level of the site runs the hub.
     */
    public function test_a_manager_of_the_site_is_a_manager_of_the_hub(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        role_assign($this->role_of('manager'), $user->id, context_system::instance()->id);
        $this->manaselab_reset();

        $this->assertTrue(variant::is_manager((int) $user->id));
        $this->assertSame(variant::MANAGER, variant::resolve((int) $user->id));
    }

    /**
     * Whoever can manage the bookable spaces at site level runs the hub, whatever the role.
     */
    public function test_whoever_manages_the_spaces_is_a_manager_of_the_hub(): void {
        if (!reservation::is_available()) {
            $this->markTestSkipped('local_tipbooking is not installed on this site.');
        }
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $systemid = context_system::instance()->id;
        $roleid = $this->getDataGenerator()->create_role(['shortname' => 'spacesmanager']);
        assign_capability('local/tipbooking:manage', CAP_ALLOW, $roleid, $systemid);
        role_assign($roleid, $user->id, $systemid);
        $this->manaselab_reset();

        $this->assertTrue(variant::is_manager((int) $user->id));
        $this->assertSame(variant::MANAGER, variant::resolve((int) $user->id));
    }

    /**
     * A manager role held in one course does not run the hub.
     *
     * The manager dashboard shows the bookings of the spaces and the way into their
     * management, so it belongs to whoever manages the spaces and not to whoever holds
     * a manager role anywhere on the site.
     */
    public function test_a_manager_of_one_course_is_not_a_manager_of_the_hub(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        role_assign($this->role_of('manager'), $user->id, context_course::instance($course->id)->id);
        $this->manaselab_reset();

        $this->assertFalse(variant::is_manager((int) $user->id));
        $this->assertSame(variant::NOTHING, variant::resolve((int) $user->id));
    }

    /**
     * A manager role held in one course leaves the account with its own dashboard.
     */
    public function test_a_manager_of_one_course_keeps_its_own_dashboard(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $training = $this->create_space(course_fields::TYPE_TRAINING);
        $this->getDataGenerator()->enrol_user($user->id, $training->id, 'student');
        role_assign($this->role_of('manager'), $user->id, context_course::instance($training->id)->id);
        $this->manaselab_reset();

        $this->assertSame(variant::TRAINING, variant::resolve((int) $user->id));
    }

    /**
     * Every variant the class answers with is one the dashboard knows how to paint.
     */
    public function test_every_variant_is_one_of_the_five(): void {
        $this->create_manaselab_fields();
        $user = $this->getDataGenerator()->create_user();
        $this->manaselab_reset();

        $this->assertContains(variant::resolve((int) $user->id), variant::VARIANTS);
        $this->assertCount(5, variant::VARIANTS);
    }
}
