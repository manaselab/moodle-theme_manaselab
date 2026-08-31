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
 * Empty state: what a band or a section shows before it has any data.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class empty_state implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string   $title       Heading of the empty state, already translated.
     * @param string   $text        What the reader can expect, already translated.
     * @param string   $icon        Font Awesome classes of the icon.
     * @param string   $actionlabel Label of the alternative action, already translated.
     * @param url|null $actionurl   Target of the alternative action.
     * @param bool     $plain       Whether the frame is dropped, for use inside a card.
     * @param bool     $error       Whether the state reports a failure rather than no data.
     */
    public function __construct(
        /** @var string Heading of the empty state, already translated. */
        private readonly string $title,
        /** @var string What the reader can expect, already translated. */
        private readonly string $text,
        /** @var string Font Awesome classes of the icon. */
        private readonly string $icon = 'fa-solid fa-inbox',
        /** @var string Label of the alternative action, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of the alternative action. */
        private readonly ?url $actionurl = null,
        /** @var bool Whether the frame is dropped, for use inside a card. */
        private readonly bool $plain = false,
        /** @var bool Whether the state reports a failure rather than no data. */
        private readonly bool $error = false,
    ) {
    }

    /**
     * Name of the template that renders the empty state.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/empty_state';
    }

    /**
     * Exports the empty state for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->actionlabel !== '' && $this->actionurl !== null;

        return [
            'title' => $this->title,
            'text' => $this->text,
            'icon' => $this->icon,
            'plain' => $this->plain,
            'error' => $this->error,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
