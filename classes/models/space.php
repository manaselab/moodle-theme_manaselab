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
use core_collator;
use core_course\external\course_summary_exporter;
use core_course_list_element;
use core_text;

/**
 * One space of the platform: a course the space type custom field classifies.
 *
 * The three bands of the front page read the same kind of course and differ only
 * in the option of that field they ask for, so find_by_type() serves all three and
 * returns models, never markup.
 *
 * A space is read without a session and without enrolments, because the bands are
 * public, so course visibility is the only gate. Moodle clears the visible flag of
 * every course of a category it hides, so this one flag also covers a hidden
 * category.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class space {
    /** @var int Cards a band of spaces shows. */
    public const DEFAULT_LIMIT = 6;

    /**
     * @var array<string, string> Every language a space can be taught in, each written in its own language.
     *
     * These names are the same in the four versions of the platform and are never
     * translated, so they are literals here and not language strings.
     */
    public const LANGUAGE_NAMES = [
        'en' => 'English',
        'ru' => 'Русский',
        'ky' => 'Кыргызча',
        'tr' => 'Türkçe',
    ];

    /**
     * Constructor.
     *
     * @param int      $courseid      Identifier of the course that holds the space.
     * @param string   $name          Full name of the course, unformatted.
     * @param string   $summary       Summary of the course, unformatted.
     * @param int      $summaryformat Format of that summary.
     * @param int      $units         Activities of the course a visitor would see listed.
     * @param string[] $languages     Keys of the languages the space is taught in, in the order of LANGUAGE_NAMES.
     */
    private function __construct(
        /** @var int Identifier of the course that holds the space. */
        public readonly int $courseid,
        /** @var string Full name of the course, unformatted. */
        private readonly string $name,
        /** @var string Summary of the course, unformatted. */
        private readonly string $summary,
        /** @var int Format of that summary. */
        private readonly int $summaryformat,
        /** @var int Activities of the course a visitor would see listed. */
        public readonly int $units,
        /** @var string[] Keys of the languages the space is taught in, in the order of LANGUAGE_NAMES. */
        private readonly array $languages,
    ) {
    }

    /**
     * Every space of one kind the site publishes, in alphabetical order.
     *
     * The courses and their custom fields come from the core, which reads them in
     * bulk and once per request, and the filtering happens here: the core has no
     * reader that returns the courses holding a value of a custom field. Only
     * visible courses are kept, whoever is reading, because the bands are public.
     *
     * @param  string $type  Option of the space type field, one of the constants of course_fields.
     * @param  int    $limit How many spaces the band shows.
     * @return self[]        The spaces, or nothing when the site has not created the field.
     */
    public static function find_by_type(string $type, int $limit = self::DEFAULT_LIMIT): array {
        if ($limit < 1) {
            return [];
        }

        return course_fields::cached(
            "spaces_{$type}_{$limit}",
            static fn(): array => self::query($type, $limit),
        );
    }

    /**
     * Reads the spaces of one kind from the courses of the site.
     *
     * The band is ordered before it is cut, and only the cards that survive the cut
     * are built: counting the units of a course reads its activities, which is the
     * most expensive thing this model does and is wasted on a course nobody sees.
     *
     * @param  string $type  Option of the space type field.
     * @param  int    $limit How many spaces the band shows.
     * @return self[]        The spaces, in reading order.
     */
    private static function query(string $type, int $limit): array {
        $wanted = course_fields::get_option_value(course_fields::SPACE_TYPE, $type);

        if ($wanted === null) {
            return [];
        }

        $courses = course_fields::get_courses();
        $names = [];
        $fields = [];

        foreach ($courses as $course) {
            $values = course_fields::get_values($course);

            if (!$course->visible || (int) ($values[course_fields::SPACE_TYPE] ?? 0) !== $wanted) {
                continue;
            }

            $names[$course->id] = self::sort_name($course);
            $fields[$course->id] = $values;
        }

        core_collator::asort($names);

        $spaces = [];
        foreach (array_slice(array_keys($names), 0, $limit) as $courseid) {
            $course = $courses[$courseid];
            $spaces[] = new self(
                courseid: (int) $course->id,
                name: (string) $course->fullname,
                summary: (string) $course->summary,
                summaryformat: (int) $course->summaryformat,
                units: self::count_units($course),
                languages: self::read_languages($fields[$courseid][course_fields::SPACE_LANGS] ?? null),
            );
        }

        return $spaces;
    }

    /**
     * The name a course is ordered by, which is the one the card prints.
     *
     * @param  core_course_list_element $course The course.
     * @return string                           The full name, filtered in its own context.
     */
    private static function sort_name(core_course_list_element $course): string {
        return format_string($course->fullname, true, ['context' => context_course::instance($course->id)]);
    }

    /**
     * The name of the space, ready to print.
     *
     * @return string The full name of the course, filtered in its own context.
     */
    public function get_name(): string {
        return format_string($this->name, true, ['context' => context_course::instance($this->courseid)]);
    }

    /**
     * What the space teaches, ready to print.
     *
     * The card cuts the summary at two lines with CSS, so it arrives whole and as
     * plain text: a summary a teacher wrote can carry headings, lists or images,
     * and none of them belong inside a card of a grid.
     *
     * @return string The summary of the course, filtered and stripped of its markup.
     */
    public function get_summary(): string {
        if (trim($this->summary) === '') {
            return '';
        }

        $text = format_text($this->summary, $this->summaryformat, [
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
     * The languages the space is taught in, each written in its own language.
     *
     * @return string[] The names, in the order of LANGUAGE_NAMES.
     */
    public function get_language_names(): array {
        return array_map(static fn(string $key): string => self::LANGUAGE_NAMES[$key], $this->languages);
    }

    /**
     * Activities of one course a visitor would see listed.
     *
     * The three flags are the stored ones, not the ones resolved for whoever is
     * reading: the band is public and its cards have to say the same thing to
     * everybody. Hiding a section clears the visible flag of the activities it
     * holds, so that case is covered by the first flag.
     *
     * @param  core_course_list_element $course The course, whose cache revision spares modinfo from reading it again.
     * @return int                              How many activities the course lists.
     */
    private static function count_units(core_course_list_element $course): int {
        $units = 0;
        $known = (object) ['id' => $course->id, 'cacherev' => $course->cacherev];

        foreach (get_fast_modinfo($known)->get_cms() as $cm) {
            if ($cm->visible && $cm->visibleoncoursepage && !$cm->deletioninprogress) {
                $units++;
            }
        }

        return $units;
    }

    /**
     * The languages one course has stored, as keys this vocabulary knows.
     *
     * A key the vocabulary does not know is dropped rather than trusted, so a typo
     * in the field narrows the row instead of breaking it.
     *
     * @param  mixed    $stored The keys the site typed, separated by commas, or the position of
     *                          the option when the site made the field a drop-down menu instead.
     * @return string[]         The keys, in the order of LANGUAGE_NAMES.
     */
    private static function read_languages(mixed $stored): array {
        $stored = (string) $stored;

        if (ctype_digit($stored)) {
            $keys = [(string) course_fields::get_option_key(course_fields::SPACE_LANGS, (int) $stored)];
        } else {
            $keys = array_map(
                static fn(string $token): string => core_text::strtolower($token),
                preg_split('/[\s,;]+/', $stored, -1, PREG_SPLIT_NO_EMPTY),
            );
        }

        return array_values(array_intersect(array_keys(self::LANGUAGE_NAMES), $keys));
    }
}
