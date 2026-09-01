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

    /** @var string Option of SPACE_TYPE that marks a course as a call. */
    public const TYPE_CALL = 'call';

    /** @var array<string, field_controller>|null Fields of the course handler by short name, for this request. */
    private static ?array $fields = null;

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
     * The identifier of one field, to join its rows of customfield_data.
     *
     * @param  string   $shortname Short name of the field.
     * @return int|null            The identifier, or null when the site has not created the field.
     */
    public static function get_id(string $shortname): ?int {
        $field = self::get($shortname);

        return $field === null ? null : (int) $field->get('id');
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
     * Forgets the fields read in this request.
     *
     * @return void
     */
    public static function reset_caches(): void {
        self::$fields = null;
    }
}
