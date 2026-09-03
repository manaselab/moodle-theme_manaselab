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
 * One section of the central column of the dashboard.
 *
 * The band of the front page carries its own full width surface; a section of the
 * dashboard lives inside the column of the page, so it only puts a heading, an
 * optional action next to it and whatever it is given underneath.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class dashboard_section implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string   $title       Heading of the section, already translated.
     * @param string   $content     Body of the section, already rendered.
     * @param string   $actionlabel Label of the action of the section, already translated.
     * @param url|null $actionurl   Target of that action.
     * @param string   $id          Identifier of the section, for links that jump to it.
     */
    public function __construct(
        /** @var string Heading of the section, already translated. */
        private readonly string $title,
        /** @var string Body of the section, already rendered. */
        private readonly string $content,
        /** @var string Label of the action of the section, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of that action. */
        private readonly ?url $actionurl = null,
        /** @var string Identifier of the section, for links that jump to it. */
        private readonly string $id = '',
    ) {
    }

    /**
     * Name of the template that renders the section.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/dashboard_section';
    }

    /**
     * Exports the section for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->actionlabel !== '' && $this->actionurl !== null;

        return [
            'title' => $this->title,
            'content' => $this->content,
            'id' => $this->id,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
