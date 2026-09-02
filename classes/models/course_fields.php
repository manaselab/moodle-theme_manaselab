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

use core_course\customfield\course_handler;
use core_course_category;
use core_course_list_element;
use core_customfield\field_controller;

/**
 * The course custom fields the bands of the platform read.
 *
 * The site creates these fields by configuration, in the Manas E-Lab category,
 * and the theme only reads them by short name. A field the site has not created
 * yet resolves to null and leaves its band empty instead of raising.
 *
 * A select field stores the position of the option within the list of the field,
 * never the option itself, so every comparison goes through get_option_value().
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_fields {
    /** @var string Short name of the field that says what kind of space a course is. */
    public const SPACE_TYPE = 'spacetype';

    /** @var string Short name of the field that holds the state of a call. */
    public const CALL_STATUS = 'callstatus';

    /** @var string Short name of the field that holds the day a call opens. */
    public const CALL_OPENS = 'callopens';

    /** @var string Short name of the field that holds the day a call closes. */
    public const CALL_CLOSES = 'callcloses';

    /** @var string Short name of the field that holds the languages a space is taught in. */
    public const SPACE_LANGS = 'spacelangs';

    /** @var string Short name of the field that holds the stage a project is in. */
    public const PROJECT_STAGE = 'projectstage';

    /** @var string Short name of the field that holds the sector a project works in. */
    public const PROJECT_SECTOR = 'projectsector';

    /** @var string Short name of the field that holds what the team of a project is looking for. */
    public const PROJECT_NEED = 'projectneed';

    /** @var string Option of SPACE_TYPE that marks a course as a call. */
    public const TYPE_CALL = 'call';

    /** @var string Option of SPACE_TYPE that marks a course as a training space. */
    public const TYPE_TRAINING = 'training';

    /** @var string Option of SPACE_TYPE that marks a course as a project of the showcase. */
    public const TYPE_PROJECT = 'project';

    /** @var string Option of SPACE_TYPE that marks a course as a mentoring space. */
    public const TYPE_MENTORING = 'mentoring';

    /** @var string Option of SPACE_TYPE that marks a course as a community space. */
    public const TYPE_COMMUNITY = 'community';

    /** @var string Option of SPACE_TYPE that marks a course as an event. */
    public const TYPE_EVENT = 'event';

    /** @var string[] The six options of SPACE_TYPE, in the order the site stores them. */
    public const TYPES = [
        self::TYPE_CALL,
        self::TYPE_TRAINING,
        self::TYPE_PROJECT,
        self::TYPE_MENTORING,
        self::TYPE_COMMUNITY,
        self::TYPE_EVENT,
    ];

    /** @var array<string, field_controller>|null Fields of the course handler by short name, for this request. */
    private static ?array $fields = null;

    /** @var core_course_list_element[]|null Courses of the site with their fields already read, for this request. */
    private static ?array $courses = null;

    /** @var array<int, array<string, mixed>> Field values by course identifier, for this request. */
    private static array $values = [];

    /**
     * One field of the course handler.
     *
     * @param  string                $shortname Short name of the field.
     * @return field_controller|null            The field, or null when the site has not created it.
     */
    public static function get(string $shortname): ?field_controller {
        if (self::$fields === null) {
            self::$fields = [];
            foreach (course_handler::create()->get_fields() as $field) {
                self::$fields[$field->get('shortname')] = $field;
            }
        }

        return self::$fields[$shortname] ?? null;
    }

    /**
     * The value one option of a select field takes in the database.
     *
     * @param  string   $shortname Short name of the field.
     * @param  string   $option    Neutral key of the option, as the site typed it.
     * @return int|null            The stored value, or null when the field or the option is missing.
     */
    public static function get_option_value(string $shortname, string $option): ?int {
        $field = self::get($shortname);
        if ($field === null || !method_exists($field, 'get_options')) {
            return null;
        }

        $position = array_search($option, $field->get_options(), true);

        return $position === false ? null : (int) $position;
    }

    /**
     * The neutral key of the option a select field has stored.
     *
     * @param  string      $shortname Short name of the field.
     * @param  int         $value     The value read from the database.
     * @return string|null            The key of that option, or null when the field or the option is missing.
     */
    public static function get_option_key(string $shortname, int $value): ?string {
        $field = self::get($shortname);
        if ($field === null || !method_exists($field, 'get_options')) {
            return null;
        }

        $options = $field->get_options();

        return isset($options[$value]) ? (string) $options[$value] : null;
    }

    /**
     * Every course of the site, with its custom fields already read.
     *
     * The core reads the courses of a category, not the courses that hold a value of
     * a custom field, so the bands filter in memory over this list. It is read once
     * per request and shared by all of them, and the core resolves it in bulk: the
     * identifiers come from the category cache, the contexts are preloaded with the
     * records and the custom fields of the whole set are read in one go.
     *
     * @return core_course_list_element[] The courses, by identifier.
     */
    public static function get_courses(): array {
        if (self::$courses === null) {
            self::$courses = core_course_category::top()->get_courses([
                'recursive' => true,
                'summary' => true,
                'customfields' => true,
            ]);
        }

        return self::$courses;
    }

    /**
     * The value every custom field holds for one course, by short name.
     *
     * A field the course has never been given a value for answers with the default
     * of the field, which for a select is the empty option and for a text is the
     * empty string.
     *
     * @param  core_course_list_element $course The course.
     * @return array                            The stored value of each field, by short name.
     */
    public static function get_values(core_course_list_element $course): array {
        $values = [];
        foreach ($course->get_custom_fields() as $data) {
            $values[$data->get_field()->get('shortname')] = $data->get_value();
        }

        return $values;
    }

    /**
     * The value every custom field holds for a set of courses, by short name.
     *
     * The courses of the dashboard come from the enrolments of the user, not from a
     * category listing, so their fields are read here in one query for the whole set
     * and kept for the rest of the request.
     *
     * @param  int[] $courseids Identifiers of the courses.
     * @return array            The stored value of each field, by course identifier and short name.
     */
    public static function get_values_of(array $courseids): array {
        $missing = array_values(array_diff($courseids, array_keys(self::$values)));

        if ($missing !== []) {
            foreach ($missing as $courseid) {
                self::$values[$courseid] = [];
            }
            foreach (course_handler::create()->get_instances_data($missing, true) as $courseid => $data) {
                foreach ($data as $controller) {
                    self::$values[$courseid][$controller->get_field()->get('shortname')] = $controller->get_value();
                }
            }
        }

        return array_intersect_key(self::$values, array_flip($courseids));
    }

    /**
     * Forgets the fields, the courses and the values read in this request.
     *
     * @return void
     */
    public static function reset_caches(): void {
        self::$fields = null;
        self::$courses = null;
        self::$values = [];
    }
}
