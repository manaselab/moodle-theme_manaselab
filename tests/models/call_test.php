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
 * Unit tests for the calls of the front page.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\call
 */
final class call_test extends advanced_testcase {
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
     * Creates one course classified as a call.
     *
     * @param  string   $fullname Name of the course.
     * @param  string   $state    One of the states of a call.
     * @param  int|null $opens    Day the call opens.
     * @param  bool     $visible  Whether the course is visible.
     * @return int                Identifier of the course.
     */
    private function create_call(string $fullname, string $state, ?int $opens = null, bool $visible = true): int {
        $record = [
            'fullname' => $fullname,
            'visible' => $visible ? 1 : 0,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_CALL,
            ),
            'customfield_' . course_fields::CALL_STATUS => $this->manaselab_option(call::STATES, $state),
        ];
        if ($opens !== null) {
            $record['customfield_' . course_fields::CALL_OPENS] = $opens;
        }

        return (int) $this->getDataGenerator()->create_course($record)->id;
    }

    /**
     * Without the custom fields the band is empty instead of broken.
     */
    public function test_a_site_without_the_fields_publishes_nothing(): void {
        $this->getDataGenerator()->create_course(['fullname' => 'Something']);
        $this->manaselab_read_as_visitor();

        $this->assertSame([], call::find_published(call::PUBLIC_STATES));
    }

    /**
     * The calls come back grouped by state, in the order the states are given.
     */
    public function test_the_calls_are_grouped_in_the_order_of_the_states(): void {
        $this->create_manaselab_fields();
        $this->create_call('Closed one', 'closed');
        $this->create_call('Soon one', 'soon');
        $this->create_call('Open one', call::STATE_OPEN);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published([call::STATE_OPEN, 'soon', 'closed']);

        $this->assertSame([call::STATE_OPEN, 'soon', 'closed'], array_column($calls, 'state'));
    }

    /**
     * Inside a group the calls are ordered by the day they open, earliest first.
     */
    public function test_inside_a_group_the_calls_are_ordered_by_the_day_they_open(): void {
        $this->create_manaselab_fields();
        $late = $this->create_call('Later', call::STATE_OPEN, 1800000000);
        $early = $this->create_call('Earlier', call::STATE_OPEN, 1700000000);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published([call::STATE_OPEN]);

        $this->assertSame([$early, $late], array_column($calls, 'courseid'));
    }

    /**
     * A state the setting does not name never reaches the band.
     */
    public function test_a_state_outside_the_setting_is_left_out(): void {
        $this->create_manaselab_fields();
        $this->create_call('Draft one', 'draft');
        $this->create_call('Open one', call::STATE_OPEN);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published([call::STATE_OPEN]);

        $this->assertCount(1, $calls);
        $this->assertSame(call::STATE_OPEN, $calls[0]->state);
    }

    /**
     * A state the vocabulary does not know narrows the band instead of breaking it.
     */
    public function test_a_state_the_vocabulary_does_not_know_is_dropped(): void {
        $this->create_manaselab_fields();
        $this->create_call('Open one', call::STATE_OPEN);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published(['requireschanges', call::STATE_OPEN]);

        $this->assertCount(1, $calls);
    }

    /**
     * A hidden course is not published, not even to whoever could see it.
     */
    public function test_a_hidden_course_is_not_published(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $this->create_call('Hidden one', call::STATE_OPEN, null, false);
        $this->create_call('Visible one', call::STATE_OPEN);
        $this->manaselab_reset();

        $calls = call::find_published([call::STATE_OPEN]);

        $this->assertCount(1, $calls);
        $this->assertSame('Visible one', $calls[0]->get_name());
    }

    /**
     * A course that is not a call is not published either.
     */
    public function test_a_course_of_another_type_is_not_published(): void {
        $this->create_manaselab_fields();
        $this->getDataGenerator()->create_course([
            'fullname' => 'A training space',
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_TRAINING,
            ),
            'customfield_' . course_fields::CALL_STATUS => $this->manaselab_option(call::STATES, call::STATE_OPEN),
        ]);
        $this->manaselab_read_as_visitor();

        $this->assertSame([], call::find_published([call::STATE_OPEN]));
    }

    /**
     * The name of a call reaches the card filtered, and only filtered once.
     */
    public function test_the_name_is_filtered_exactly_once(): void {
        $this->create_manaselab_fields();
        $this->create_call('R&D Manas', call::STATE_OPEN);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published([call::STATE_OPEN]);

        $this->assertSame('R&amp;D Manas', $calls[0]->get_name());
    }

    /**
     * The page of a call is the course that holds it.
     */
    public function test_the_call_points_at_its_course(): void {
        $this->create_manaselab_fields();
        $courseid = $this->create_call('Open one', call::STATE_OPEN);
        $this->manaselab_read_as_visitor();

        $calls = call::find_published([call::STATE_OPEN]);

        $this->assertStringContainsString("id=$courseid", $calls[0]->get_url()->out(false));
    }
}
