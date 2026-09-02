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
 * Which of the five dashboards a user gets.
 *
 * The variant is resolved from what the user already has: the roles of the site
 * first, because a manager or a mentor works on the platform instead of taking
 * part in it, and the spaces of the user afterwards.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class variant {
    /** @var string An account with no project and no learning space yet. */
    public const NOTHING = 'empty';

    /** @var string An account enrolled in learning spaces only. */
    public const TRAINING = 'training';

    /** @var string An account with a project of its own. */
    public const PROJECT = 'project';

    /** @var string An account that mentors projects. */
    public const MENTOR = 'mentor';

    /** @var string An account that runs the hub. */
    public const MANAGER = 'manager';

    /** @var string[] The five variants, in the order the design presents them. */
    public const VARIANTS = [
        self::NOTHING,
        self::PROJECT,
        self::TRAINING,
        self::MENTOR,
        self::MANAGER,
    ];

    /** @var string[] Archetypes of the roles that make a user a mentor of a project. */
    private const MENTOR_ARCHETYPES = ['editingteacher', 'teacher'];

    /** @var string Archetype of the roles that make a user a manager of the hub. */
    private const MANAGER_ARCHETYPE = 'manager';

    /**
     * The variant of the dashboard of one user.
     *
     * @param  int    $userid Identifier of the user.
     * @return string         One of the five variants.
     */
    public static function resolve(int $userid): string {
        if (self::is_manager($userid)) {
            return self::MANAGER;
        }

        if (self::is_mentor($userid)) {
            return self::MENTOR;
        }

        $types = enrolment::types_of($userid);

        if (in_array(course_fields::TYPE_PROJECT, $types, true)) {
            return self::PROJECT;
        }

        if (in_array(course_fields::TYPE_TRAINING, $types, true)) {
            return self::TRAINING;
        }

        return self::NOTHING;
    }

    /**
     * Whether the user runs the hub.
     *
     * @param  int  $userid Identifier of the user.
     * @return bool         True when the user administers the site or holds a manager role.
     */
    public static function is_manager(int $userid): bool {
        if (is_siteadmin($userid)) {
            return true;
        }

        foreach (self::roles_of_archetype(self::MANAGER_ARCHETYPE) as $roleid) {
            if (user_has_role_assignment($userid, $roleid)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the user mentors at least one project.
     *
     * @param  int  $userid Identifier of the user.
     * @return bool         True when the user teaches in a space of type project.
     */
    public static function is_mentor(int $userid): bool {
        $roleids = [];
        foreach (self::MENTOR_ARCHETYPES as $archetype) {
            foreach (self::roles_of_archetype($archetype) as $roleid) {
                $roleids[$roleid] = true;
            }
        }

        if ($roleids === []) {
            return false;
        }

        foreach (enrolment::find($userid) as $item) {
            if ($item->type !== course_fields::TYPE_PROJECT) {
                continue;
            }
            $context = context_course::instance($item->courseid);
            foreach (get_user_roles($context, $userid, false) as $role) {
                if (isset($roleids[(int) $role->roleid])) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * The identifiers of the roles of one archetype.
     *
     * @param  string $archetype Name of the archetype.
     * @return int[]             Identifiers of the roles.
     */
    private static function roles_of_archetype(string $archetype): array {
        return array_map(
            fn(object $role): int => (int) $role->id,
            array_values(get_archetype_roles($archetype) ?: []),
        );
    }
}
