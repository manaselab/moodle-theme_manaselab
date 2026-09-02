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

use core\url;
use mod_booking\booking;
use mod_booking\singleton_service;
use stdClass;
use theme_manaselab\manaselab;

/**
 * The bookings of the equipment of the laboratory the dashboard shows.
 *
 * The rows are read with the query builder of the booking module itself, the one
 * its own free tab uses, so the theme reads its API and touches none of its code.
 * Everything here answers with nothing when the module is not installed or when
 * the activity of the laboratory is not set in the settings of the theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class reservation {
    /** @var string View of the booking activity that lists the bookings of the reader. */
    public const VIEW_MINE = 'mybooking';

    /**
     * Constructor.
     *
     * @param string   $name     Name of the equipment, ready to print.
     * @param int|null $start    When the booking starts, or null when it has no date.
     * @param int|null $end      When the booking ends, or null when it has no date.
     * @param string   $location Where the equipment is, ready to print.
     * @param int      $places   How many places the option has.
     */
    private function __construct(
        /** @var string Name of the equipment, ready to print. */
        public readonly string $name,
        /** @var int|null When the booking starts, or null when it has no date. */
        public readonly ?int $start,
        /** @var int|null When the booking ends, or null when it has no date. */
        public readonly ?int $end,
        /** @var string Where the equipment is, ready to print. */
        public readonly string $location,
        /** @var int How many places the option has. */
        public readonly int $places,
    ) {
    }

    /**
     * Whether the dashboard can read bookings at all.
     *
     * @return bool True when the module is installed and the settings name its activity.
     */
    public static function is_available(): bool {
        return class_exists(booking::class) && manaselab::get_dashboard_booking_cmid() !== null;
    }

    /**
     * The bookings of one user, the soonest first.
     *
     * @param  int    $userid Identifier of the user.
     * @param  int    $limit  How many to return at most. Zero returns none.
     * @return self[]         The bookings.
     */
    public static function find_of_user(int $userid, int $limit): array {
        return self::query($limit, $userid);
    }

    /**
     * Every booking of the laboratory on one day, the soonest first.
     *
     * @param  int    $timestamp Any moment of the day to read.
     * @param  int    $limit     How many to return at most. Zero returns none.
     * @return self[]            The bookings.
     */
    public static function find_of_day(int $timestamp, int $limit): array {
        $start = usergetmidnight($timestamp);

        return self::query($limit, null, $start, $start + DAYSECS);
    }

    /**
     * The page of the booking activity of the laboratory.
     *
     * @param  string   $view Optional view of the activity, such as the one of the reader.
     * @return url|null       The page, or null when the settings do not name the activity.
     */
    public static function get_url(string $view = ''): ?url {
        $cmid = manaselab::get_dashboard_booking_cmid();

        if ($cmid === null) {
            return null;
        }

        $params = ['id' => $cmid];
        if ($view !== '') {
            $params['whichview'] = $view;
        }

        return new url('/mod/booking/view.php', $params);
    }

    /**
     * Reads the options of the activity of the laboratory.
     *
     * @param  int      $limit  How many to return at most.
     * @param  int|null $userid Identifier of the user whose bookings are read, null for everybody.
     * @param  int|null $from   Beginning of the window to read, null for no beginning.
     * @param  int|null $to     End of the window to read, null for no end.
     * @return self[]           The bookings.
     */
    private static function query(int $limit, ?int $userid = null, ?int $from = null, ?int $to = null): array {
        global $DB;

        if ($limit < 1 || !self::is_available()) {
            return [];
        }

        $cmid = manaselab::get_dashboard_booking_cmid();
        $instance = singleton_service::get_instance_of_booking_by_cmid($cmid);

        if ($instance === null) {
            return [];
        }

        $additional = '';
        $window = [];
        if ($from !== null && $to !== null) {
            $additional = 'coursestarttime >= :manaselabfrom AND coursestarttime < :manaselabto';
            $window = ['manaselabfrom' => $from, 'manaselabto' => $to];
        }

        [$fields, $sqlfrom, $where, $params] = booking::get_options_filter_sql(
            0,
            0,
            '',
            null,
            $instance->context,
            [],
            ['bookingid' => (int) $instance->id],
            $userid,
            [MOD_BOOKING_STATUSPARAM_BOOKED],
            $additional,
        );

        $records = $DB->get_records_sql(
            "SELECT $fields FROM $sqlfrom WHERE $where ORDER BY coursestarttime ASC",
            $params + $window,
            0,
            $limit,
        );

        return array_map(self::from_record(...), array_values($records));
    }

    /**
     * Turns one option of the booking module into a booking of the dashboard.
     *
     * @param  stdClass $record The option, as the query builder of the module returned it.
     * @return self             The booking.
     */
    private static function from_record(stdClass $record): self {
        return new self(
            name: format_string($record->text ?? ''),
            start: empty($record->coursestarttime) ? null : (int) $record->coursestarttime,
            end: empty($record->courseendtime) ? null : (int) $record->courseendtime,
            location: format_string($record->location ?? ''),
            places: (int) ($record->maxanswers ?? 0),
        );
    }
}
