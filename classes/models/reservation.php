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

    /** @var int How many times the day reads over its own limit before it drops what nobody booked. */
    private const DAY_OVERSCAN = 3;

    /**
     * Constructor.
     *
     * @param string   $name     Name of the equipment, ready to print.
     * @param int|null $start    When the booking starts, or null when it has no date.
     * @param int|null $end      When the booking ends, or null when it has no date.
     * @param string   $location Where the equipment is, ready to print.
     * @param int      $places   How many places the option has.
     * @param int      $booked   How many people have booked the option.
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
        /** @var int How many people have booked the option. */
        public readonly int $booked = 0,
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
     * The bookings of one user that are still to come, the soonest first.
     *
     * A booking the reader has already used is not what the dashboard is for: it
     * offers the whole list behind its own link. An option with no date at all is
     * kept, because there is nothing that says it has passed.
     *
     * @param  int    $userid Identifier of the user.
     * @param  int    $limit  How many to return at most. Zero returns none.
     * @return self[]         The bookings.
     */
    public static function find_of_user(int $userid, int $limit): array {
        return self::query(
            $limit,
            $userid,
            '(coursestarttime IS NULL OR coursestarttime = 0 OR coursestarttime >= :manaselabfrom)',
            ['manaselabfrom' => time()],
        );
    }

    /**
     * Every booking of the laboratory on one day, the soonest first.
     *
     * The query builder of the module only filters by who booked when it is given a
     * user, so reading the laboratory as a whole returns every option published for
     * the day, booked or not. The ones nobody booked are dropped here, which is why
     * the day reads more rows than it shows.
     *
     * @param  int    $timestamp Any moment of the day to read.
     * @param  int    $limit     How many to return at most. Zero returns none.
     * @return self[]            The bookings.
     */
    public static function find_of_day(int $timestamp, int $limit): array {
        if ($limit < 1) {
            return [];
        }

        $start = usergetmidnight($timestamp);
        $options = self::query(
            $limit * self::DAY_OVERSCAN,
            null,
            '(coursestarttime >= :manaselabfrom AND coursestarttime < :manaselabto)',
            ['manaselabfrom' => $start, 'manaselabto' => $start + DAYSECS],
            true,
        );

        $booked = array_values(array_filter($options, static fn(self $item): bool => $item->booked > 0));

        return array_slice($booked, 0, $limit);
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
     * @param  int      $limit         How many to return at most.
     * @param  int|null $userid        Identifier of the user whose bookings are read, null for everybody.
     * @param  string   $additional    Extra condition of the query, already parenthesised.
     * @param  array    $window        Parameters of that condition.
     * @param  bool     $countbookings Whether each option carries how many people booked it.
     * @return self[]                  The bookings.
     */
    private static function query(
        int $limit,
        ?int $userid = null,
        string $additional = '',
        array $window = [],
        bool $countbookings = false,
    ): array {
        global $DB;

        if ($limit < 1 || !self::is_available()) {
            return [];
        }

        $cmid = manaselab::get_dashboard_booking_cmid();
        $instance = singleton_service::get_instance_of_booking_by_cmid($cmid);

        if ($instance === null) {
            return [];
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
            array_merge($params, $window),
            0,
            $limit,
        );

        $options = array_values($records);
        $booked = $countbookings
            ? self::count_bookings(array_map(static fn(stdClass $option): int => (int) $option->id, $options))
            : [];

        return array_map(
            static fn(stdClass $option): self => self::from_record($option, (int) ($booked[$option->id] ?? 0)),
            $options,
        );
    }

    /**
     * How many people have booked each of a set of options.
     *
     * @param  int[] $optionids Identifiers of the options.
     * @return array            The number of bookings by option identifier.
     */
    private static function count_bookings(array $optionids): array {
        global $DB;

        if ($optionids === []) {
            return [];
        }

        [$insql, $params] = $DB->get_in_or_equal($optionids, SQL_PARAMS_NAMED, 'manaselabopt');
        $params['manaselabbooked'] = MOD_BOOKING_STATUSPARAM_BOOKED;

        return $DB->get_records_sql_menu(
            "SELECT optionid, COUNT(1)
               FROM {booking_answers}
              WHERE optionid $insql AND waitinglist = :manaselabbooked
           GROUP BY optionid",
            $params,
        );
    }

    /**
     * Turns one option of the booking module into a booking of the dashboard.
     *
     * @param  stdClass $record The option, as the query builder of the module returned it.
     * @param  int      $booked How many people have booked it.
     * @return self             The booking.
     */
    private static function from_record(stdClass $record, int $booked = 0): self {
        return new self(
            name: format_string($record->text ?? ''),
            start: empty($record->coursestarttime) ? null : (int) $record->coursestarttime,
            end: empty($record->courseendtime) ? null : (int) $record->courseendtime,
            location: format_string($record->location ?? ''),
            places: (int) ($record->maxanswers ?? 0),
            booked: $booked,
        );
    }
}
