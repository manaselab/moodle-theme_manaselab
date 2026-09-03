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
use completion_info;
use core\url;

/**
 * The first activity of a space the user has not completed yet.
 *
 * It is read with the completion data of the whole course, which the core caches
 * in one go, and it stops at the first match: an itinerary of forty activities
 * costs the same as one of three.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class nextstep {
    /**
     * Constructor.
     *
     * @param string $name Name of the activity, ready to print.
     * @param url    $url  Page of the activity.
     */
    private function __construct(
        /** @var string Name of the activity, ready to print. */
        public readonly string $name,
        /** @var url Page of the activity. */
        public readonly url $url,
    ) {
    }

    /**
     * The next step of one user in one space.
     *
     * @param  int       $userid   Identifier of the user.
     * @param  int       $courseid Identifier of the course.
     * @return self|null           The step, or null when the space tracks no completion or is finished.
     */
    public static function find(int $userid, int $courseid): ?self {
        $modinfo = get_fast_modinfo($courseid, $userid);
        $completion = new completion_info($modinfo->get_course());

        if (!$completion->is_enabled()) {
            return null;
        }

        foreach ($modinfo->get_cms() as $cm) {
            if (!self::is_pending($completion, $cm, $userid)) {
                continue;
            }

            return new self(
                $cm->get_formatted_name(),
                $cm->url ?? new url('/course/view.php', ['id' => $courseid]),
            );
        }

        return null;
    }

    /**
     * Whether one activity is still waiting for the user.
     *
     * @param  completion_info $completion Completion of the course the activity belongs to.
     * @param  cm_info         $cm         The activity.
     * @param  int             $userid     Identifier of the user.
     * @return bool                        True when the activity tracks completion and the user has not completed it.
     */
    private static function is_pending(completion_info $completion, cm_info $cm, int $userid): bool {
        if (!$cm->uservisible || $cm->deletioninprogress || $completion->is_enabled($cm) === COMPLETION_TRACKING_NONE) {
            return false;
        }

        $data = $completion->get_data($cm, true, $userid);

        return (int) $data->completionstate === COMPLETION_INCOMPLETE;
    }
}
