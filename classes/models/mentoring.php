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
use core_text;
use core_user;
use core_user\fields;
use stdClass;

/**
 * Who accompanies whom: the projects a mentor follows, the mentors of a team and the team itself.
 *
 * A mentor is not the owner of a space but somebody with a teaching role in it,
 * and a member of the team somebody with a student role, so every reading starts
 * from the roles of the course and never from a field.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mentoring {
    /** @var int How long a project counts as just created, in seconds. */
    public const NEW_PROJECT_WINDOW = 30 * DAYSECS;

    /** @var string[] Archetypes of the roles that accompany a space. */
    private const MENTOR_ARCHETYPES = ['editingteacher', 'teacher'];

    /** @var string[] Archetypes of the roles that make up the team of a space. */
    private const TEAM_ARCHETYPES = ['student'];

    /**
     * Constructor.
     *
     * @param string $fullname Name of the mentor, ready to print.
     * @param string $initials Initials of that name, for the avatar.
     * @param string $email    Address of the mentor, empty when it is not visible.
     * @param string $rolename Role the mentor holds in the space, ready to print.
     */
    private function __construct(
        /** @var string Name of the mentor, ready to print. */
        public readonly string $fullname,
        /** @var string Initials of that name, for the avatar. */
        public readonly string $initials,
        /** @var string Address of the mentor, empty when it is not visible. */
        public readonly string $email,
        /** @var string Role the mentor holds in the space, ready to print. */
        public readonly string $rolename,
    ) {
    }

    /**
     * The projects the user accompanies.
     *
     * @param  int         $userid Identifier of the user.
     * @param  int         $limit  How many to return at most. Zero returns none.
     * @return enrolment[]         The projects, in reading order.
     */
    public static function find_mentored_projects(int $userid, int $limit): array {
        if ($limit < 1) {
            return [];
        }

        $projects = [];
        foreach (enrolment::find($userid) as $item) {
            if ($item->type !== course_fields::TYPE_PROJECT) {
                continue;
            }
            if ($item->get_role_key($userid) !== enrolment::ROLE_MENTOR) {
                continue;
            }
            $projects[] = $item;
        }

        return array_slice($projects, 0, $limit);
    }

    /**
     * The mentors of one space.
     *
     * The address of a mentor is only carried when the reader is allowed to see it,
     * which the core decides with the preference of the mentor and the capability of
     * the reader. A mentor whose address is hidden still shows their name and role.
     *
     * @param  int    $courseid Identifier of the course.
     * @param  int    $limit    How many to return at most. Zero returns none.
     * @return self[]           The mentors, in the order the core lists them.
     */
    public static function find_mentors_of(int $courseid, int $limit): array {
        return self::find_people_of($courseid, self::MENTOR_ARCHETYPES, $limit);
    }

    /**
     * The team of one space: whoever takes part in it with a student role.
     *
     * The team is read with the same rules as the mentors, so a member carries an
     * address only when the reader is allowed to see it.
     *
     * @param  int    $courseid Identifier of the course.
     * @param  int    $limit    How many to return at most. Zero returns none.
     * @return self[]           The members, in the order the core lists them.
     */
    public static function find_team_of(int $courseid, int $limit): array {
        return self::find_people_of($courseid, self::TEAM_ARCHETYPES, $limit);
    }

    /**
     * The people of one space who hold a role of the given archetypes.
     *
     * @param  int      $courseid   Identifier of the course.
     * @param  string[] $archetypes Archetypes of the roles to read.
     * @param  int      $limit      How many to return at most. Zero returns none.
     * @return self[]               The people, in the order the core lists them.
     */
    private static function find_people_of(int $courseid, array $archetypes, int $limit): array {
        if ($limit < 1) {
            return [];
        }

        $roleids = roles::of_archetypes($archetypes);

        if ($roleids === []) {
            return [];
        }

        $context = context_course::instance($courseid);
        $rolenames = role_get_names($context, ROLENAME_ALIAS);
        $canviewemail = has_capability('moodle/course:useremail', $context);
        $ismember = is_enrolled($context);

        $names = fields::for_name()->get_sql('u', false, '', '', false)->selects;
        $columns = 'ra.id AS raid, u.id, u.email, u.maildisplay, ra.roleid, r.sortorder, ' . $names;

        $mentors = [];
        foreach (get_role_users($roleids, $context, false, $columns, 'r.sortorder ASC, u.lastname ASC') as $user) {
            $rolename = $rolenames[$user->roleid]->localname ?? '';
            $mentors[] = self::from_user($user, $rolename, self::visible_email($user, $canviewemail, $ismember));
            if (count($mentors) >= $limit) {
                break;
            }
        }

        return $mentors;
    }

    /**
     * The address of one mentor, when the reader is allowed to see it.
     *
     * @param  stdClass $user         The mentor, as the core listed them.
     * @param  bool     $canviewemail Whether the reader holds moodle/course:useremail in the space.
     * @param  bool     $ismember     Whether the reader is enrolled in the space.
     * @return string                 The address, or the empty string when it is not visible.
     */
    private static function visible_email(stdClass $user, bool $canviewemail, bool $ismember): string {
        $maildisplay = (int) ($user->maildisplay ?? core_user::MAILDISPLAY_HIDE);
        $visible = $canviewemail
            || $maildisplay === core_user::MAILDISPLAY_EVERYONE
            || ($maildisplay === core_user::MAILDISPLAY_COURSE_MEMBERS_ONLY && $ismember);

        return $visible ? (string) ($user->email ?? '') : '';
    }

    /**
     * How a project the user mentors is doing.
     *
     * A project with work waiting for the mentor asks for a review, a project
     * younger than NEW_PROJECT_WINDOW has just been created, and the rest are on
     * track: there is no field that says it, so it is read from what happened.
     *
     * @param  enrolment $project     The project.
     * @param  bool      $haspending  Whether the project has work waiting to be reviewed.
     * @return string                 waitingreview, justcreated or ontrack.
     */
    public static function health_of(enrolment $project, bool $haspending): string {
        if ($haspending) {
            return 'waitingreview';
        }

        $created = (int) ($project->course->timecreated ?? 0);

        if ($created > 0 && (time() - $created) < self::NEW_PROJECT_WINDOW) {
            return 'justcreated';
        }

        return 'ontrack';
    }

    /**
     * Turns one user of a role into a mentor of the dashboard.
     *
     * @param  stdClass $user     The user, as the core listed them.
     * @param  string   $rolename Role they hold in the space.
     * @param  string   $email    Address of the mentor, empty when the reader may not see it.
     * @return self               The mentor.
     */
    private static function from_user(stdClass $user, string $rolename, string $email): self {
        $fullname = fullname($user);
        $initials = '';

        foreach ([$user->firstname ?? '', $user->lastname ?? ''] as $part) {
            $initials .= $part === '' ? '' : core_text::strtoupper(core_text::substr($part, 0, 1));
        }

        return new self(
            fullname: $fullname,
            initials: $initials === '' ? core_text::strtoupper(core_text::substr($fullname, 0, 1)) : $initials,
            email: $email,
            rolename: $rolename,
        );
    }
}
