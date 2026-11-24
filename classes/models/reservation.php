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

use context_system;
use core\url;
use core_component;
use core_user\fields;
use local_tipbooking\booking_manager;
use local_tipbooking\models\booking;
use local_tipbooking\models\space;
use stdClass;

/**
 * The bookings of spaces the dashboard shows, read from local_tipbooking.
 *
 * The theme reads the public API and the tables of the plugin and touches none of its
 * code. Everything here answers with nothing when the plugin is not installed, so the
 * theme works on a site without it.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class reservation {
    /** @var string Component that stores the bookings. */
    public const COMPONENT = 'local_tipbooking';

    /** @var string View of the bookings of the reader. */
    public const VIEW_MINE = 'mine';

    /** @var string View of the management of the spaces. */
    public const VIEW_MANAGE = 'manage';

    /** @var string[] Page of each view; the empty view is the showcase. */
    private const VIEW_PAGES = [
        '' => '/local/tipbooking/index.php',
        self::VIEW_MINE => '/local/tipbooking/mybookings.php',
        self::VIEW_MANAGE => '/local/tipbooking/manage.php',
    ];

    /**
     * Constructor.
     *
     * @param string $name   Name of the space, ready to print.
     * @param int    $start  When the booking starts.
     * @param int    $end    When the booking ends.
     * @param string $person Who booked, ready to print; empty in the bookings of the reader.
     */
    private function __construct(
        /** @var string Name of the space, ready to print. */
        public readonly string $name,
        /** @var int When the booking starts. */
        public readonly int $start,
        /** @var int When the booking ends. */
        public readonly int $end,
        /** @var string Who booked, ready to print; empty in the bookings of the reader. */
        public readonly string $person = '',
    ) {
    }

    /**
     * Whether the dashboard can read bookings at all.
     *
     * @return bool True when local_tipbooking is installed.
     */
    public static function is_available(): bool {
        return core_component::get_component_directory(self::COMPONENT) !== null;
    }

    /**
     * The bookings of one user that have not ended, the soonest first.
     *
     * @param  int    $userid Identifier of the user.
     * @param  int    $limit  How many to return at most. Zero returns none.
     * @return self[]         The bookings.
     */
    public static function find_of_user(int $userid, int $limit): array {
        if ($limit < 1 || !self::is_available()) {
            return [];
        }

        $bookings = booking_manager::get_user_bookings($userid, true, $limit);
        $names = self::space_names(array_map(static fn(booking $item): int => $item->spaceid, $bookings));

        return array_map(
            static fn(booking $item): self => new self($names[$item->spaceid] ?? '', $item->timestart, $item->timeend),
            $bookings,
        );
    }

    /**
     * Every active booking of every space that starts on one day, the soonest first.
     *
     * The day is the one of the reader, as the rest of the dashboard.
     *
     * @param  int    $timestamp Any moment of the day to read.
     * @param  int    $limit     How many to return at most. Zero returns none.
     * @return self[]            The bookings.
     */
    public static function find_of_day(int $timestamp, int $limit): array {
        global $DB;

        if ($limit < 1 || !self::is_available()) {
            return [];
        }

        $start = usergetmidnight($timestamp);
        $namefields = fields::for_name()->get_sql('u')->selects;
        $records = $DB->get_records_sql(
            "SELECT b.id, b.spaceid, b.timestart, b.timeend $namefields
               FROM {" . booking::TABLE . "} b
               JOIN {user} u ON u.id = b.userid
              WHERE b.status = :active AND b.timestart >= :from AND b.timestart < :to
           ORDER BY b.timestart ASC, b.id ASC",
            ['active' => booking::STATUS_ACTIVE, 'from' => $start, 'to' => $start + DAYSECS],
            0,
            $limit,
        );
        $names = self::space_names(array_map(static fn(stdClass $row): int => (int) $row->spaceid, $records));

        return array_values(array_map(
            static fn(stdClass $row): self => new self(
                $names[(int) $row->spaceid] ?? '',
                (int) $row->timestart,
                (int) $row->timeend,
                fullname($row),
            ),
            $records,
        ));
    }

    /**
     * A page of the bookings.
     *
     * @param  string   $view Empty for the showcase, VIEW_MINE for the bookings of the reader or
     *                        VIEW_MANAGE for the management of the spaces.
     * @return url|null       The page, or null when the plugin is not installed.
     */
    public static function get_url(string $view = ''): ?url {
        if (!self::is_available()) {
            return null;
        }

        return new url(self::VIEW_PAGES[$view] ?? self::VIEW_PAGES['']);
    }

    /**
     * The day and the hours of the booking, as one line.
     *
     * @return string "Thursday, 3 December 2026 · 10:00-12:00", in the time zone of the reader.
     */
    public function get_window(): string {
        return userdate($this->start, get_string('strftimedaydate', 'langconfig')) . ' · ' . $this->get_time();
    }

    /**
     * The hours of the booking.
     *
     * @return string "10:00-12:00", in the time zone of the reader.
     */
    public function get_time(): string {
        $format = get_string('strftimetime24', 'langconfig');

        return userdate($this->start, $format) . '-' . userdate($this->end, $format);
    }

    /**
     * Names of some spaces, ready to print.
     *
     * @param  int[] $spaceids Identifiers of the spaces.
     * @return array           Name by space identifier.
     */
    private static function space_names(array $spaceids): array {
        global $DB;

        $spaceids = array_unique($spaceids);
        if ($spaceids === []) {
            return [];
        }

        $context = context_system::instance();
        $names = $DB->get_records_list(space::TABLE, 'id', $spaceids, '', 'id, name');

        return array_map(
            static fn(stdClass $row): string => format_string($row->name, true, ['context' => $context]),
            $names,
        );
    }
}
