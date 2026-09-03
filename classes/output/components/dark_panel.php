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
 * The panel that sends the manager of the hub to the tools of the platform.
 *
 * It sits on the institutional surface, so its only link is a light button, and
 * its icon is decorative.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class dark_panel implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string   $title       Heading of the panel, already translated.
     * @param string   $text        What the panel leads to, already translated.
     * @param string   $actionlabel Label of the button, already translated.
     * @param url|null $actionurl   Target of the button.
     * @param string   $icon        Font Awesome classes of the decorative icon.
     */
    public function __construct(
        /** @var string Heading of the panel, already translated. */
        private readonly string $title,
        /** @var string What the panel leads to, already translated. */
        private readonly string $text = '',
        /** @var string Label of the button, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of the button. */
        private readonly ?url $actionurl = null,
        /** @var string Font Awesome classes of the decorative icon. */
        private readonly string $icon = 'fa-solid fa-sliders',
    ) {
    }

    /**
     * Name of the template that renders the panel.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/dark_panel';
    }

    /**
     * Exports the panel for its template.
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
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
