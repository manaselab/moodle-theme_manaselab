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
use mod_booking\booking;
use theme_manaselab\manaselab;

/**
 * Unit tests for the bookings of the equipment of the laboratory.
 *
 * The booking module is a dependency the site installs, not one the theme ships,
 * so what is asserted here is that the theme answers with nothing whenever the
 * module or its activity is not there, and never with an error.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\reservation
 */
final class reservation_test extends advanced_testcase {
    /**
     * Starts every test with the settings of the theme untouched.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Without an activity named in the settings there is nothing to read.
     */
    public function test_a_site_with_no_activity_set_reads_nothing(): void {
        $user = $this->getDataGenerator()->create_user();

        $this->assertFalse(reservation::is_available());
        $this->assertSame([], reservation::find_of_user((int) $user->id, 6));
        $this->assertSame([], reservation::find_of_day(time(), 6));
        $this->assertNull(reservation::get_url());
        $this->assertNull(reservation::get_url(reservation::VIEW_MINE));
    }

    /**
     * A setting left at zero is the same as no setting at all.
     */
    public function test_an_activity_of_zero_is_no_activity(): void {
        set_config(manaselab::SETTING_BOOKING_CMID, 0, manaselab::COMPONENT);

        $this->assertNull(manaselab::get_dashboard_booking_cmid());
        $this->assertFalse(reservation::is_available());
    }

    /**
     * An activity that no longer exists reads nothing instead of raising.
     */
    public function test_an_activity_that_is_gone_reads_nothing(): void {
        if (!class_exists(booking::class)) {
            $this->markTestSkipped('The booking module is not installed on this site.');
        }

        $user = $this->getDataGenerator()->create_user();
        set_config(manaselab::SETTING_BOOKING_CMID, 999999, manaselab::COMPONENT);

        $this->assertTrue(reservation::is_available());
        $this->assertSame([], reservation::find_of_user((int) $user->id, 6));
        $this->assertSame([], reservation::find_of_day(time(), 6));
    }

    /**
     * A request for no rows reads nothing at all, whatever the settings say.
     */
    public function test_a_request_for_no_rows_reads_nothing(): void {
        $user = $this->getDataGenerator()->create_user();
        set_config(manaselab::SETTING_BOOKING_CMID, 999999, manaselab::COMPONENT);

        $this->assertSame([], reservation::find_of_user((int) $user->id, 0));
        $this->assertSame([], reservation::find_of_day(time(), 0));
    }

    /**
     * The addresses of the activity carry its identifier and the view asked for.
     */
    public function test_the_addresses_of_the_activity(): void {
        set_config(manaselab::SETTING_BOOKING_CMID, 42, manaselab::COMPONENT);

        $this->assertSame(42, manaselab::get_dashboard_booking_cmid());
        $this->assertStringContainsString('id=42', reservation::get_url()->out(false));
        $this->assertStringContainsString(
            'whichview=' . reservation::VIEW_MINE,
            reservation::get_url(reservation::VIEW_MINE)->out(false),
        );
    }
}
