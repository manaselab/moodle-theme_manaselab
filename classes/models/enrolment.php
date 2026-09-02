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
use core_completion\progress;
use core_course\external\course_summary_exporter;
use stdClass;

/**
 * The spaces a user is enrolled in, with the kind of space each one is.
 *
 * The bands of the front page are public and read every visible course of the
 * site; the dashboard is the opposite, so this model starts from the enrolments
 * of the user and reads the custom fields of that set in one go. The whole set is
 * read once per request and shared by every section of the screen.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class enrolment {
    /** @var string The user teaches or accompanies the space. */
    public const ROLE_MENTOR = 'mentor';

    /** @var string The user takes part in the space. */
    public const ROLE_OWNER = 'owner';

    /** @var string Fields of the course this model needs on top of the ones the core always adds. */
    private const COURSE_FIELDS = 'summary, summaryformat, enablecompletion, timecreated';

    /** @var array<string, string[]> Archetypes that resolve each relation, in the order they are checked. */
    private const ROLE_ARCHETYPES = [
        self::ROLE_MENTOR => ['editingteacher', 'teacher'],
        self::ROLE_OWNER => ['student'],
    ];

    /** @var array<int, self[]> Enrolments by user identifier, for this request. */
    private static array $enrolments = [];

    /**
     * Constructor.
     *
     * @param int         $courseid Identifier of the course.
     * @param string|null $type     Key of the space type of the course, or null when it has none.
     * @param stdClass    $course   The course record, as the enrolment API returned it.
     */
    private function __construct(
        /** @var int Identifier of the course. */
        public readonly int $courseid,
        /** @var string|null Key of the space type of the course, or null when it has none. */
        public readonly ?string $type,
        /** @var stdClass The course record, as the enrolment API returned it. */
        public readonly stdClass $course,
    ) {
    }

    /**
     * Every visible space the user is enrolled in, in alphabetical order.
     *
     * @param  int    $userid Identifier of the user.
     * @return self[]         The enrolments, in reading order.
     */
    public static function find(int $userid): array {
        if (isset(self::$enrolments[$userid])) {
            return self::$enrolments[$userid];
        }

        $courses = array_filter(
            enrol_get_all_users_courses($userid, true, self::COURSE_FIELDS, 'fullname ASC'),
            fn(stdClass $course): bool => (bool) $course->visible,
        );

        $values = $courses === [] ? [] : course_fields::get_values_of(array_keys($courses));

        $enrolments = [];
        foreach ($courses as $course) {
            $stored = $values[$course->id][course_fields::SPACE_TYPE] ?? null;
            $type = $stored === null || $stored === '' || (int) $stored === 0
                ? null
                : course_fields::get_option_key(course_fields::SPACE_TYPE, (int) $stored);
            $enrolments[] = new self((int) $course->id, $type, $course);
        }

        self::$enrolments[$userid] = $enrolments;

        return $enrolments;
    }

    /**
     * The spaces of one type the user is enrolled in.
     *
     * @param  int    $userid Identifier of the user.
     * @param  string $type   Key of the space type, one of the options of the field.
     * @param  int    $limit  How many to return at most. Zero returns none.
     * @return self[]         The enrolments of that type, in reading order.
     */
    public static function find_by_type(int $userid, string $type, int $limit): array {
        if ($limit < 1) {
            return [];
        }

        $found = array_filter(self::find($userid), fn(self $item): bool => $item->type === $type);

        return array_slice(array_values($found), 0, $limit);
    }

    /**
     * The space types the user is enrolled in.
     *
     * @param  int      $userid Identifier of the user.
     * @return string[]         Keys of the types, without repetitions.
     */
    public static function types_of(int $userid): array {
        $types = [];
        foreach (self::find($userid) as $item) {
            if ($item->type !== null) {
                $types[$item->type] = true;
            }
        }

        return array_keys($types);
    }

    /**
     * The name of the space, ready to print.
     *
     * @return string The full name of the course, filtered in its own context.
     */
    public function get_name(): string {
        return format_string($this->course->fullname, true, ['context' => context_course::instance($this->courseid)]);
    }

    /**
     * What the space is about, ready to print.
     *
     * The card cuts it at two lines with CSS, so it arrives whole and as plain
     * text, the same way the cards of the front page take it.
     *
     * @return string The summary of the course, filtered and stripped of its markup.
     */
    public function get_summary(): string {
        if (trim((string) $this->course->summary) === '') {
            return '';
        }

        $text = format_text($this->course->summary, $this->course->summaryformat, [
            'context' => context_course::instance($this->courseid),
            'para' => false,
        ]);

        return content_to_text($text, FORMAT_HTML);
    }

    /**
     * The page of the space.
     *
     * @return url The course that holds the space.
     */
    public function get_url(): url {
        return new url('/course/view.php', ['id' => $this->courseid]);
    }

    /**
     * The image of the space.
     *
     * @return string Address of the course summary image, empty when the course has none.
     */
    public function get_image_url(): string {
        $image = course_summary_exporter::get_course_image((object) ['id' => $this->courseid]);

        return $image === false ? '' : $image;
    }

    /**
     * How far the user has got in the space.
     *
     * @param  int      $userid Identifier of the user.
     * @return int|null         Whole percentage, or null when the space does not track completion.
     */
    public function get_progress(int $userid): ?int {
        $percentage = progress::get_course_progress_percentage($this->course, $userid);

        return $percentage === null ? null : (int) round($percentage);
    }

    /**
     * How the user relates to the space.
     *
     * @param  int         $userid Identifier of the user.
     * @return string|null         mentor for a teaching role, owner for one that takes part, null for anything else.
     */
    public function get_role_key(int $userid): ?string {
        $roleids = [];
        foreach (get_user_roles(context_course::instance($this->courseid), $userid, false) as $role) {
            $roleids[(int) $role->roleid] = true;
        }

        if ($roleids === []) {
            return null;
        }

        foreach (self::ROLE_ARCHETYPES as $key => $archetypes) {
            foreach ($archetypes as $archetype) {
                foreach (get_archetype_roles($archetype) ?: [] as $role) {
                    if (isset($roleids[(int) $role->id])) {
                        return $key;
                    }
                }
            }
        }

        return null;
    }

    /**
     * The value one custom field holds for the space.
     *
     * @param  string $shortname Short name of the field.
     * @return mixed             The stored value, or null when the field has none.
     */
    public function get_field(string $shortname): mixed {
        $values = course_fields::get_values_of([$this->courseid]);

        return $values[$this->courseid][$shortname] ?? null;
    }

    /**
     * Forgets the enrolments read in this request.
     *
     * @return void
     */
    public static function reset_caches(): void {
        self::$enrolments = [];
    }
}
