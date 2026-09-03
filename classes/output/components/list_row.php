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
use core\url;

/**
 * One row of a list of work: a booking, a submission to review, an event.
 *
 * The rows of the dashboard all have the same anatomy, so they all come from
 * here: an optional chip on the left, a title, the lines that qualify it, and on
 * the right the state and at most one action.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class list_row implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string           $title       Heading of the row, already translated or formatted.
     * @param string[]         $lines       Lines under the heading, already translated, in reading order.
     * @param status_pill|null $state       State of what the row is about.
     * @param string           $chip        Short label shown on the left, such as a time range.
     * @param string           $icon        Font Awesome classes of the icon of the row.
     * @param string           $actionlabel Label of the action of the row, already translated.
     * @param url|null         $actionurl   Target of that action.
     */
    public function __construct(
        /** @var string Heading of the row, already translated or formatted. */
        private readonly string $title,
        /** @var string[] Lines under the heading, already translated, in reading order. */
        private readonly array $lines = [],
        /** @var status_pill|null State of what the row is about. */
        private readonly ?status_pill $state = null,
        /** @var string Short label shown on the left, such as a time range. */
        private readonly string $chip = '',
        /** @var string Font Awesome classes of the icon of the row. */
        private readonly string $icon = '',
        /** @var string Label of the action of the row, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of that action. */
        private readonly ?url $actionurl = null,
    ) {
    }

    /**
     * Name of the template that renders the row.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/list_row';
    }

    /**
     * Exports the row for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->actionlabel !== '' && $this->actionurl !== null;

        return [
            'title' => $this->title,
            'lines' => array_values(array_filter($this->lines, static fn(string $line): bool => $line !== '')),
            'hasstate' => $this->state !== null,
            'state' => $this->state === null ? '' : $output->render($this->state),
            'haschip' => $this->chip !== '',
            'chip' => $this->chip,
            'hasicon' => $this->icon !== '',
            'icon' => $this->icon,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
