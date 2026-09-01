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

use core\context\course as context_course;
use core\url;
use core_course\external\course_summary_exporter;

/**
 * One call of the platform: a course classified as a call by its custom fields.
 *
 * A call is read without a session and without enrolments, because the band of
 * the front page is public, so course visibility is the only gate. Moodle clears
 * the visible flag of every course of a category it hides, so this one flag also
 * covers a hidden category.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class call {
    /** @var string The one state that is still taking applications, and the only one that carries an action. */
    public const STATE_OPEN = 'open';

    /** @var string[] Every state a call can take, in the order the site reads them. */
    public const STATES = ['draft', 'soon', self::STATE_OPEN, 'closed', 'resolved', 'archived'];

    /** @var string[] States the front page shows, and the order it groups them by. */
    public const PUBLIC_STATES = [self::STATE_OPEN, 'soon', 'closed'];

    /** @var int Cards the front page shows before it offers the link to the rest. */
    public const DEFAULT_LIMIT = 6;

    /**
     * Constructor.
     *
     * @param int      $courseid Identifier of the course that holds the call.
     * @param string   $name     Full name of the course, unformatted.
     * @param string   $state    One of self::STATES.
     * @param int|null $opens    Day the call opens, or null when it is not set.
     * @param int|null $closes   Day the call closes, or null when it is not set.
     */
    private function __construct(
        /** @var int Identifier of the course that holds the call. */
        public readonly int $courseid,
        /** @var string Full name of the course, unformatted. */
        private readonly string $name,
        /** @var string One of self::STATES. */
        public readonly string $state,
        /** @var int|null Day the call opens, or null when it is not set. */
        public readonly ?int $opens,
        /** @var int|null Day the call closes, or null when it is not set. */
        public readonly ?int $closes,
    ) {
    }

    /**
     * Every call the site publishes in the given states, grouped and ordered for the front page.
     *
     * The whole set is read, not the first few, because the caller needs to know
     * whether there is anything beyond the cards it shows. The filter is narrow
     * enough that the set is a handful of courses.
     *
     * @param  string[] $states Visible states, in the order they are grouped by.
     * @return self[]           The calls, or nothing when the site has not created the fields.
     */
    public static function find_published(array $states): array {
        global $DB;

        $typefield = course_fields::get_id(course_fields::SPACE_TYPE);
        $statefield = course_fields::get_id(course_fields::CALL_STATUS);
        $calltype = course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_CALL);

        if ($typefield === null || $statefield === null || $calltype === null) {
            return [];
        }

        $wanted = [];
        foreach ($states as $state) {
            $value = course_fields::get_option_value(course_fields::CALL_STATUS, $state);
            if ($value !== null) {
                $wanted[$value] = $state;
            }
        }

        if ($wanted === []) {
            return [];
        }

        [$statesql, $params] = $DB->get_in_or_equal(array_keys($wanted), SQL_PARAMS_NAMED, 'state');

        $sql = "SELECT c.id, c.fullname, s.intvalue AS state, o.intvalue AS opens, l.intvalue AS closes
                  FROM {course} c
                  JOIN {customfield_data} t ON t.instanceid = c.id AND t.fieldid = :typefield
                  JOIN {customfield_data} s ON s.instanceid = c.id AND s.fieldid = :statefield
             LEFT JOIN {customfield_data} o ON o.instanceid = c.id AND o.fieldid = :opensfield
             LEFT JOIN {customfield_data} l ON l.instanceid = c.id AND l.fieldid = :closesfield
                 WHERE c.visible = 1
                       AND c.id <> :siteid
                       AND t.intvalue = :calltype
                       AND s.intvalue $statesql";

        $params += [
            'typefield' => $typefield,
            'statefield' => $statefield,
            'opensfield' => course_fields::get_id(course_fields::CALL_OPENS) ?? 0,
            'closesfield' => course_fields::get_id(course_fields::CALL_CLOSES) ?? 0,
            'siteid' => SITEID,
            'calltype' => $calltype,
        ];

        $calls = [];
        foreach ($DB->get_records_sql($sql, $params) as $record) {
            $calls[] = new self(
                courseid: (int) $record->id,
                name: (string) $record->fullname,
                state: $wanted[(int) $record->state],
                opens: empty($record->opens) ? null : (int) $record->opens,
                closes: empty($record->closes) ? null : (int) $record->closes,
            );
        }

        return self::sorted($calls, array_values($wanted));
    }

    /**
     * The name of the call, ready to print.
     *
     * @return string The full name of the course, filtered in its own context.
     */
    public function get_name(): string {
        return format_string($this->name, true, ['context' => context_course::instance($this->courseid)]);
    }

    /**
     * The page of the call.
     *
     * @return url The course that holds the call.
     */
    public function get_url(): url {
        return new url('/course/view.php', ['id' => $this->courseid]);
    }

    /**
     * The image of the call.
     *
     * @return string Address of the course summary image, empty when the course has none.
     */
    public function get_image_url(): string {
        $image = course_summary_exporter::get_course_image((object) ['id' => $this->courseid]);

        return $image === false ? '' : $image;
    }

    /**
     * Groups the calls by state and orders each group by the day it opens.
     *
     * @param  self[]   $calls  The calls to order.
     * @param  string[] $states Visible states, in the order they are grouped by.
     * @return self[]           The calls in reading order.
     */
    private static function sorted(array $calls, array $states): array {
        $rank = array_flip($states);

        usort($calls, static fn(self $first, self $second): int =>
            [$rank[$first->state], $first->opens ?? PHP_INT_MAX]
            <=> [$rank[$second->state], $second->opens ?? PHP_INT_MAX]);

        return $calls;
    }
}
