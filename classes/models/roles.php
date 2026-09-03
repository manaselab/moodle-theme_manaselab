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

/**
 * The roles of the site, read once per request.
 *
 * `get_archetype_roles()` and `get_user_roles()` are database reads with no cache
 * of their own, and the dashboard asks for the same answer once per space it
 * paints. Everything here is a memo of those two calls for the current request.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class roles {
    /** @var array<string, int[]> Role identifiers by archetype, for this request. */
    private static array $archetypes = [];

    /** @var array<string, int[]> Role identifiers a user holds in a course, by course and user. */
    private static array $incourse = [];

    /**
     * The identifiers of the roles of one archetype.
     *
     * @param  string $archetype Name of the archetype.
     * @return int[]             Identifiers of the roles, in the order the site sorts them.
     */
    public static function of_archetype(string $archetype): array {
        if (!isset(self::$archetypes[$archetype])) {
            self::$archetypes[$archetype] = array_map(
                static fn(object $role): int => (int) $role->id,
                array_values(get_archetype_roles($archetype) ?: []),
            );
        }

        return self::$archetypes[$archetype];
    }

    /**
     * The identifiers of the roles of a set of archetypes, without repetitions.
     *
     * @param  string[] $archetypes Names of the archetypes.
     * @return int[]                Identifiers of the roles.
     */
    public static function of_archetypes(array $archetypes): array {
        $roleids = [];
        foreach ($archetypes as $archetype) {
            foreach (self::of_archetype($archetype) as $roleid) {
                $roleids[$roleid] = true;
            }
        }

        return array_keys($roleids);
    }

    /**
     * The identifiers of the roles one user holds in one course.
     *
     * @param  int   $courseid Identifier of the course.
     * @param  int   $userid   Identifier of the user.
     * @return int[]           Identifiers of the roles, without repetitions.
     */
    public static function of_user_in_course(int $courseid, int $userid): array {
        $key = "{$courseid}:{$userid}";

        if (!isset(self::$incourse[$key])) {
            $roleids = [];
            foreach (get_user_roles(context_course::instance($courseid), $userid, false) as $role) {
                $roleids[(int) $role->roleid] = true;
            }
            self::$incourse[$key] = array_keys($roleids);
        }

        return self::$incourse[$key];
    }

    /**
     * Whether one user holds a role of any of the given archetypes in one course.
     *
     * @param  int      $courseid   Identifier of the course.
     * @param  int      $userid     Identifier of the user.
     * @param  string[] $archetypes Names of the archetypes.
     * @return bool                 True when the user holds one of those roles.
     */
    public static function has_archetype_in_course(int $courseid, int $userid, array $archetypes): bool {
        $wanted = self::of_archetypes($archetypes);

        if ($wanted === []) {
            return false;
        }

        return array_intersect($wanted, self::of_user_in_course($courseid, $userid)) !== [];
    }

    /**
     * Forgets the roles read in this request.
     *
     * @return void
     */
    public static function reset_caches(): void {
        self::$archetypes = [];
        self::$incourse = [];
    }
}
