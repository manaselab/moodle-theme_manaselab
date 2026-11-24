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
use local_tipbooking\booking_manager;
use local_tipbooking\slot_calculator;

/**
 * Unit tests for the bookings of spaces the dashboard shows.
 *
 * local_tipbooking is a plugin the site installs, not one the theme ships, so every test
 * that needs it is skipped where it is not installed.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\reservation
 */
final class reservation_test extends advanced_testcase {
    /**
     * Starts every test with a clean site, and skips it where the plugin is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();

        if (!reservation::is_available()) {
            $this->markTestSkipped('local_tipbooking is not installed on this site.');
        }
        $this->setAdminUser();
    }

    /**
     * The generator of local_tipbooking.
     *
     * @return \local_tipbooking_generator The generator.
     */
    private function generator(): \local_tipbooking_generator {
        return $this->getDataGenerator()->get_plugin_generator('local_tipbooking');
    }

    /**
     * The upcoming bookings of a user, the soonest first, with the name of their space.
     */
    public function test_the_bookings_of_a_user(): void {
        $space = $this->generator()->create_space(['name' => 'Laser cutter']);
        $user = $this->getDataGenerator()->create_user();
        $later = (new slot_calculator($space))->day_slots($this->generator()->day_ahead($space, 5));
        $sooner = (new slot_calculator($space))->day_slots($this->generator()->day_ahead($space, 2));
        $this->generator()->create_booking([
            'spaceid' => $space->id, 'userid' => $user->id,
            'timestart' => $later[0]['start'], 'timeend' => $later[1]['end'],
        ]);
        $cancelled = $this->generator()->create_booking([
            'spaceid' => $space->id, 'userid' => $user->id,
            'timestart' => $sooner[0]['start'], 'timeend' => $sooner[0]['end'],
        ]);
        booking_manager::cancel($cancelled->id, (int) $user->id);
        $this->generator()->create_booking([
            'spaceid' => $space->id, 'userid' => $user->id,
            'timestart' => $sooner[2]['start'], 'timeend' => $sooner[2]['end'],
        ]);

        $bookings = reservation::find_of_user((int) $user->id, 6);

        $this->assertCount(2, $bookings);
        $this->assertSame($sooner[2]['start'], $bookings[0]->start);
        $this->assertSame($later[1]['end'], $bookings[1]->end);
        $this->assertSame('Laser cutter', $bookings[0]->name);
        $this->assertSame('', $bookings[0]->person);
        $this->assertCount(1, reservation::find_of_user((int) $user->id, 1));
    }

    /**
     * The bookings of a day are those of every space, active, with who booked them.
     */
    public function test_the_bookings_of_a_day(): void {
        $one = $this->generator()->create_space(['name' => 'Printer']);
        $two = $this->generator()->create_space(['name' => 'Meeting room']);
        $aida = $this->getDataGenerator()->create_user(['firstname' => 'Aida', 'lastname' => 'Usenova']);
        $timur = $this->getDataGenerator()->create_user(['firstname' => 'Timur', 'lastname' => 'Bekov']);
        $date = $this->generator()->day_ahead($one, 3);
        $slots = (new slot_calculator($one))->day_slots($date);
        $otherslots = (new slot_calculator($two))->day_slots($date);

        $this->generator()->create_booking([
            'spaceid' => $two->id, 'userid' => $timur->id,
            'timestart' => $otherslots[4]['start'], 'timeend' => $otherslots[4]['end'],
        ]);
        $this->generator()->create_booking([
            'spaceid' => $one->id, 'userid' => $aida->id,
            'timestart' => $slots[1]['start'], 'timeend' => $slots[2]['end'],
        ]);
        $cancelled = $this->generator()->create_booking([
            'spaceid' => $one->id, 'userid' => $timur->id,
            'timestart' => $slots[6]['start'], 'timeend' => $slots[6]['end'],
        ]);
        booking_manager::cancel($cancelled->id, (int) get_admin()->id);

        // The day of the reader: the admin of the tests reads in the time zone of the spaces.
        $this->setTimezone('Asia/Bishkek');
        $day = reservation::find_of_day($slots[0]['start'], 6);

        $this->assertSame(['Printer', 'Meeting room'], array_map(fn(reservation $item) => $item->name, $day));
        $this->assertSame(['Aida Usenova', 'Timur Bekov'], array_map(fn(reservation $item) => $item->person, $day));
        $this->assertCount(1, reservation::find_of_day($slots[0]['start'], 1));
        $this->assertSame([], reservation::find_of_day($slots[0]['start'] + 2 * DAYSECS, 6));
    }

    /**
     * A request for no rows reads nothing at all.
     */
    public function test_a_request_for_no_rows_reads_nothing(): void {
        $user = $this->getDataGenerator()->create_user();

        $this->assertSame([], reservation::find_of_user((int) $user->id, 0));
        $this->assertSame([], reservation::find_of_day(time(), 0));
    }

    /**
     * The pages: the showcase, the bookings of the reader and the management of the spaces.
     */
    public function test_the_addresses(): void {
        $this->assertStringEndsWith('/local/tipbooking/index.php', reservation::get_url()->out(false));
        $this->assertStringEndsWith(
            '/local/tipbooking/mybookings.php',
            reservation::get_url(reservation::VIEW_MINE)->out(false),
        );
        $this->assertStringEndsWith(
            '/local/tipbooking/manage.php',
            reservation::get_url(reservation::VIEW_MANAGE)->out(false),
        );
    }

    /**
     * The window of a booking names the day and the hours.
     */
    public function test_the_window_of_a_booking(): void {
        $space = $this->generator()->create_space();
        $user = $this->getDataGenerator()->create_user();
        $slots = (new slot_calculator($space))->day_slots($this->generator()->day_ahead($space, 2));
        $this->generator()->create_booking([
            'spaceid' => $space->id, 'userid' => $user->id,
            'timestart' => $slots[0]['start'], 'timeend' => $slots[1]['end'],
        ]);
        $this->setTimezone('Asia/Bishkek');

        $booking = reservation::find_of_user((int) $user->id, 1)[0];

        $this->assertSame('08:30-10:30', $booking->get_time());
        $this->assertStringEndsWith(' · 08:30-10:30', $booking->get_window());
    }
}
