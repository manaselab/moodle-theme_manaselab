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

use cm_info;
use core\url;
use core_courseformat\local\overview\overviewfactory;

/**
 * The activities of a set of spaces that have work waiting to be reviewed.
 *
 * The count of each activity comes from the overview of its own module, which is
 * the only public reading of that number, and it costs one instance of the module
 * per activity: the scan stops at MAX_ACTIVITIES and the caller caps the rows.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class reviewqueue {
    /** @var int How many activities are inspected before the scan gives up. */
    public const MAX_ACTIVITIES = 20;

    /**
     * Constructor.
     *
     * @param int      $courseid  Identifier of the space that holds it.
     * @param string   $name      Name of the activity, ready to print.
     * @param string   $spacename Name of the space that holds it, ready to print.
     * @param int      $count     How many pieces of work are waiting.
     * @param int|null $duedate   When the activity is due, or null when it has no date.
     * @param url      $url       Page of the activity.
     */
    private function __construct(
        /** @var int Identifier of the space that holds it. */
        public readonly int $courseid,
        /** @var string Name of the activity, ready to print. */
        public readonly string $name,
        /** @var string Name of the space that holds it, ready to print. */
        public readonly string $spacename,
        /** @var int How many pieces of work are waiting. */
        public readonly int $count,
        /** @var int|null When the activity is due, or null when it has no date. */
        public readonly ?int $duedate,
        /** @var url Page of the activity. */
        public readonly url $url,
    ) {
    }

    /**
     * The work waiting for the user in a set of spaces.
     *
     * @param  int[]  $courseids Identifiers of the courses to scan, in reading order.
     * @param  int    $limit     How many rows to return at most. Zero returns none.
     * @return self[]            The rows, in the order the spaces were given.
     */
    public static function find(array $courseids, int $limit): array {
        if ($limit < 1 || $courseids === []) {
            return [];
        }

        $rows = [];
        $inspected = 0;

        foreach ($courseids as $courseid) {
            $modinfo = get_fast_modinfo($courseid);
            $spacename = $modinfo->get_course()->fullname;

            foreach ($modinfo->get_cms() as $cm) {
                if ($inspected >= self::MAX_ACTIVITIES || count($rows) >= $limit) {
                    return $rows;
                }
                if (!self::is_reviewable($cm)) {
                    continue;
                }
                $inspected++;
                $row = self::read($cm, $spacename);
                if ($row !== null) {
                    $rows[] = $row;
                }
            }
        }

        return $rows;
    }

    /**
     * Whether one activity can hold work to review at all.
     *
     * @param  cm_info $cm The activity.
     * @return bool        True when it is visible to the reader and its module reports an overview.
     */
    private static function is_reviewable(cm_info $cm): bool {
        return $cm->uservisible
            && !$cm->deletioninprogress
            && overviewfactory::activity_has_overview_integration($cm->modname);
    }

    /**
     * The row of one activity, when it has work waiting.
     *
     * @param  cm_info   $cm        The activity.
     * @param  string    $spacename Name of the space that holds it.
     * @return self|null            The row, or null when there is nothing to review.
     */
    private static function read(cm_info $cm, string $spacename): ?self {
        $overview = overviewfactory::create($cm);
        $item = $overview->get_extra_overview_items()['submissions'] ?? null;

        if ($item === null) {
            return null;
        }

        $count = (int) $item->get_value();

        if ($count < 1) {
            return null;
        }

        $due = $overview->get_due_date_overview()?->get_value();

        return new self(
            courseid: (int) $cm->course,
            name: $cm->get_formatted_name(),
            spacename: format_string($spacename, true, ['context' => $cm->context]),
            count: $count,
            duedate: is_numeric($due) ? (int) $due : null,
            url: $cm->url ?? new url('/course/view.php', ['id' => $cm->course]),
        );
    }
}
