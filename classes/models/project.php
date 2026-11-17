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

/**
 * One project of the public showcase: a course the space type field marks as a project.
 *
 * A project carries three things the other two bands do not: the stage of the five
 * stage itinerary it has reached, the sector it works in, and one sentence saying
 * what the team is looking for. All three are course custom fields the site fills
 * in, because none of them can be derived from the course while the project space
 * of phases two and three does not exist.
 *
 * A project is read without a session and without enrolments, because the band is
 * public, so course visibility is the only gate. Moodle clears the visible flag of
 * every course of a category it hides, so this one flag also covers a hidden
 * category.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class project {
    /** @var int Cards the showcase shows. */
    public const DEFAULT_LIMIT = 8;

    /** @var string[] The five stages of the itinerary, in order. */
    public const STAGES = [
        'stage1_idea',
        'stage2_validation',
        'stage3_mvp',
        'stage4_traction',
        'stage5_consolidation',
    ];

    /**
     * @var string[] The thirteen sectors a project can work in.
     *
     * The order is the one the client sent on 20/08/2026, and it is the order of the
     * field, not a display order: a card shows one sector, never the list.
     */
    public const SECTORS = [
        'agrifood',
        'health',
        'education',
        'tourism',
        'energy',
        'industry',
        'ict',
        'retail',
        'logistics',
        'fintech',
        'socialimpact',
        'creative',
        'other',
    ];

    /**
     * Constructor.
     *
     * @param int         $courseid Identifier of the course that holds the project.
     * @param string      $name     Full name of the course, unformatted.
     * @param string      $need     What the team is looking for, unformatted.
     * @param string|null $stage    One of self::STAGES, or null when the site has not set it.
     * @param string|null $sector   One of self::SECTORS, or null when the site has not set it.
     */
    private function __construct(
        /** @var int Identifier of the course that holds the project. */
        public readonly int $courseid,
        /** @var string Full name of the course, unformatted. */
        private readonly string $name,
        /** @var string What the team is looking for, unformatted. */
        private readonly string $need,
        /** @var string|null One of self::STAGES, or null when the site has not set it. */
        public readonly ?string $stage,
        /** @var string|null One of self::SECTORS, or null when the site has not set it. */
        public readonly ?string $sector,
    ) {
    }

    /**
     * Every project the site publishes, in alphabetical order.
     *
     * The courses and their custom fields come from the core, which reads them in
     * bulk and once per request, and the filtering happens here: the core has no
     * reader that returns the courses holding a value of a custom field. Only
     * visible courses are kept, whoever is reading, because the band is public.
     *
     * A project with no stage and no sector is still shown: the showcase is there to
     * say that the project exists, and the card drops the parts the site left empty.
     *
     * @param  int    $limit How many projects the band shows.
     * @return self[]        The projects, or nothing when the site has not created the field.
     */
    public static function find_published(int $limit = self::DEFAULT_LIMIT): array {
        if ($limit < 1) {
            return [];
        }

        return course_fields::cached(
            "projects_{$limit}",
            static fn(): array => self::query($limit),
        );
    }

    /**
     * The project one course holds, whoever is reading.
     *
     * The header of the project space reads the course the page is already in, so
     * the gate is the page itself and not the visibility of the course: a hidden
     * project is still a project for the team and the mentors who can open it.
     *
     * @param  int       $courseid Identifier of the course.
     * @return self|null           The project, or null when the course is not one.
     */
    public static function for_course(int $courseid): ?self {
        $wanted = course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_PROJECT);

        if ($wanted === null || $courseid === (int) SITEID) {
            return null;
        }

        $values = course_fields::get_values_of([$courseid])[$courseid] ?? [];

        if ((int) ($values[course_fields::SPACE_TYPE] ?? 0) !== $wanted) {
            return null;
        }

        $course = get_course($courseid);

        return new self(
            courseid: $courseid,
            name: (string) $course->fullname,
            need: (string) ($values[course_fields::PROJECT_NEED] ?? ''),
            stage: self::stage_of($values),
            sector: self::sector_of($values),
        );
    }

    /**
     * The stage the stored values of a course name, as a key this vocabulary knows.
     *
     * @param  array       $values Stored value of the fields of the course, by short name.
     * @return string|null         One of self::STAGES, or null when it is missing, empty or unknown.
     */
    public static function stage_of(array $values): ?string {
        return self::read_option(course_fields::PROJECT_STAGE, $values, self::STAGES);
    }

    /**
     * The sector the stored values of a course name, as a key this vocabulary knows.
     *
     * Every reader of the sector goes through here, so an option the site added to
     * the field on its own drops the tag instead of printing a string that does not
     * exist.
     *
     * @param  array       $values Stored value of the fields of the course, by short name.
     * @return string|null         One of self::SECTORS, or null when it is missing, empty or unknown.
     */
    public static function sector_of(array $values): ?string {
        return self::read_option(course_fields::PROJECT_SECTOR, $values, self::SECTORS);
    }

    /**
     * Reads the projects of the showcase from the courses of the site.
     *
     * @param  int    $limit How many projects the band shows.
     * @return self[]        The projects, in reading order.
     */
    private static function query(int $limit): array {
        $wanted = course_fields::get_option_value(course_fields::SPACE_TYPE, course_fields::TYPE_PROJECT);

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

            $names[$course->id] = format_string(
                $course->fullname,
                true,
                ['context' => context_course::instance($course->id)],
            );
            $fields[$course->id] = $values;
        }

        core_collator::asort($names);

        $projects = [];
        foreach (array_slice(array_keys($names), 0, $limit) as $courseid) {
            $values = $fields[$courseid];
            $projects[] = new self(
                courseid: (int) $courseid,
                name: (string) $courses[$courseid]->fullname,
                need: (string) ($values[course_fields::PROJECT_NEED] ?? ''),
                stage: self::stage_of($values),
                sector: self::sector_of($values),
            );
        }

        return $projects;
    }

    /**
     * The name of the project, ready to print.
     *
     * @return string The full name of the course, filtered in its own context.
     */
    public function get_name(): string {
        return format_string($this->name, true, ['context' => context_course::instance($this->courseid)]);
    }

    /**
     * What the team is looking for, ready to print.
     *
     * The card cuts it at two lines with CSS, so it arrives whole and as one line of
     * plain text: it is a short text field, which carries no markup of its own.
     *
     * @return string The sentence, filtered in the context of the course.
     */
    public function get_need(): string {
        if (trim($this->need) === '') {
            return '';
        }

        return format_string($this->need, true, ['context' => context_course::instance($this->courseid)]);
    }

    /**
     * The page of the project.
     *
     * @return url The course that holds the project.
     */
    public function get_url(): url {
        return new url('/course/view.php', ['id' => $this->courseid]);
    }

    /**
     * The image of the project.
     *
     * @return string Address of the course summary image, empty when the course has none.
     */
    public function get_image_url(): string {
        $image = course_summary_exporter::get_course_image((object) ['id' => $this->courseid]);

        return $image === false ? '' : $image;
    }

    /**
     * The option one select field has stored for a course, as a key this vocabulary knows.
     *
     * A key the vocabulary does not know is dropped rather than trusted, so an option
     * the site added on its own takes that one part off the card instead of raising on
     * a state the theme has no word for.
     *
     * @param  string      $shortname  Short name of the field.
     * @param  array       $values     Stored value of every field of the course, by short name.
     * @param  string[]    $vocabulary Keys the theme knows for that field.
     * @return string|null             The key, or null when the field is missing, empty or unknown.
     */
    private static function read_option(string $shortname, array $values, array $vocabulary): ?string {
        $stored = (int) ($values[$shortname] ?? 0);

        if ($stored === 0) {
            return null;
        }

        $key = course_fields::get_option_key($shortname, $stored);

        return $key !== null && in_array($key, $vocabulary, true) ? $key : null;
    }
}
