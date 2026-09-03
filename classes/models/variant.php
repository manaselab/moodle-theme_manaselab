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

use core\context\module as context_module;
use core\context\system as context_system;
use theme_manaselab\manaselab;

/**
 * Which of the five dashboards a user gets.
 *
 * The variant is resolved from what the user already has: the roles of the site
 * first, because a manager or a mentor works on the platform instead of taking
 * part in it, and the spaces of the user afterwards.
 *
 * A manager of the hub is whoever can administer the booking activity of the
 * laboratory, which is what the manager dashboard is about, and not whoever
 * happens to hold a manager role somewhere on the site.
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

    /** @var string Archetype of the roles that make a user a manager of the hub, at system level. */
    private const MANAGER_ARCHETYPE = 'manager';

    /** @var string Capability that makes a user a manager of the laboratory. */
    private const MANAGER_CAPABILITY = 'mod/booking:updatebooking';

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
     * A manager role held in one course or in one category does not make anybody a
     * manager of the hub: what does is being able to administer the booking activity
     * of the laboratory, which a role assigned anywhere above it also grants.
     *
     * @param  int  $userid Identifier of the user.
     * @return bool         True when the user administers the site, the laboratory or holds a manager role of the site.
     */
    public static function is_manager(int $userid): bool {
        if (is_siteadmin($userid)) {
            return true;
        }

        $laboratory = self::laboratory_context();
        if ($laboratory !== null && has_capability(self::MANAGER_CAPABILITY, $laboratory, $userid)) {
            return true;
        }

        $systemid = context_system::instance()->id;
        foreach (roles::of_archetype(self::MANAGER_ARCHETYPE) as $roleid) {
            if (user_has_role_assignment($userid, $roleid, $systemid)) {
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
        foreach (enrolment::find($userid) as $item) {
            if ($item->type !== course_fields::TYPE_PROJECT) {
                continue;
            }
            if (roles::has_archetype_in_course($item->courseid, $userid, self::MENTOR_ARCHETYPES)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The context of the booking activity of the laboratory.
     *
     * @return context_module|null The context, or null when the module is not installed,
     *                             the settings do not name the activity or it no longer exists.
     */
    private static function laboratory_context(): ?context_module {
        if (!reservation::is_available()) {
            return null;
        }

        $context = context_module::instance(manaselab::get_dashboard_booking_cmid(), IGNORE_MISSING);

        return $context === false ? null : $context;
    }
}
