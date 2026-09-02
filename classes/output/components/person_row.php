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

namespace theme_manaselab\output\components;

use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;

/**
 * One person of the platform, with the way to write to them.
 *
 * The avatar is the initials of the name and not the picture of the user: the
 * block that uses it lists mentors of a project, and a project can be read by
 * somebody who is not allowed to see their profile.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class person_row implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string $fullname    Name of the person, ready to print.
     * @param string $initials    Initials of that name.
     * @param string $role        What the person does, already translated.
     * @param string $email       Address of the person, empty when there is none.
     * @param string $actionlabel Label of the link that writes to them, already translated.
     */
    public function __construct(
        /** @var string Name of the person, ready to print. */
        private readonly string $fullname,
        /** @var string Initials of that name. */
        private readonly string $initials,
        /** @var string What the person does, already translated. */
        private readonly string $role = '',
        /** @var string Address of the person, empty when there is none. */
        private readonly string $email = '',
        /** @var string Label of the link that writes to them, already translated. */
        private readonly string $actionlabel = '',
    ) {
    }

    /**
     * Name of the template that renders the row.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/person_row';
    }

    /**
     * Exports the row for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->email !== '' && $this->actionlabel !== '';

        return [
            'fullname' => $this->fullname,
            'initials' => $this->initials,
            'role' => $this->role,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? 'mailto:' . $this->email : null,
        ];
    }
}
