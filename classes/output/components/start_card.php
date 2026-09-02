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
 * One of the routes an account with nothing yet can take.
 *
 * It is the cover card of the front page with a line of text added, and its
 * button is the only link, so the reader always sees where the card goes.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class start_card implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string   $label       Kind of route, already translated.
     * @param string   $title       Heading of the card, already translated.
     * @param string   $text        What the route offers, already translated.
     * @param string   $actionlabel Label of the button, already translated.
     * @param url|null $actionurl   Target of the button.
     * @param string   $imageurl    Address of the decorative image of the card.
     */
    public function __construct(
        /** @var string Kind of route, already translated. */
        private readonly string $label,
        /** @var string Heading of the card, already translated. */
        private readonly string $title,
        /** @var string What the route offers, already translated. */
        private readonly string $text,
        /** @var string Label of the button, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of the button. */
        private readonly ?url $actionurl = null,
        /** @var string Address of the decorative image of the card. */
        private readonly string $imageurl = '',
    ) {
    }

    /**
     * Name of the template that renders the card.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/start_card';
    }

    /**
     * Exports the card for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->actionlabel !== '' && $this->actionurl !== null;

        return [
            'label' => $this->label,
            'title' => $this->title,
            'text' => $this->text,
            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
