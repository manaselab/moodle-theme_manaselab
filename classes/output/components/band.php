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

use coding_exception;
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\url;

/**
 * Band: one full width section of a page, with its content capped at 1200px.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class band implements named_templatable, renderable, templatable {
    /** @var string[] Surfaces a band can sit on. */
    public const SURFACES = ['page', 'muted', 'brand'];

    /**
     * Constructor.
     *
     * @param  string   $title       Heading of the band, already translated.
     * @param  string   $content     HTML of the content of the band, already rendered.
     * @param  string   $eyebrow     Short label above the heading, already translated.
     * @param  string   $description Standfirst under the heading, already translated.
     * @param  string   $actionlabel Label of the action of the band, already translated.
     * @param  url|null $actionurl   Target of the action of the band.
     * @param  string   $surface     One of self::SURFACES.
     * @param  string   $id          Value of the id attribute, for the skip links.
     * @throws coding_exception If the surface is not one of self::SURFACES.
     */
    public function __construct(
        /** @var string Heading of the band, already translated. */
        private readonly string $title,
        /** @var string HTML of the content of the band, already rendered. */
        private readonly string $content,
        /** @var string Short label above the heading, already translated. */
        private readonly string $eyebrow = '',
        /** @var string Standfirst under the heading, already translated. */
        private readonly string $description = '',
        /** @var string Label of the action of the band, already translated. */
        private readonly string $actionlabel = '',
        /** @var url|null Target of the action of the band. */
        private readonly ?url $actionurl = null,
        /** @var string One of self::SURFACES. */
        private readonly string $surface = 'page',
        /** @var string Value of the id attribute, for the skip links. */
        private readonly string $id = '',
    ) {
        if (!in_array($this->surface, self::SURFACES, true)) {
            throw new coding_exception("Unknown band surface: {$this->surface}");
        }
    }

    /**
     * Name of the template that renders the band.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/band';
    }

    /**
     * Exports the band for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $hasaction = $this->actionlabel !== '' && $this->actionurl !== null;

        return [
            'title' => $this->title,
            'content' => $this->content,
            'eyebrow' => $this->eyebrow,
            'description' => $this->description,
            'surface' => $this->surface,
            'id' => $this->id,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionurl' => $hasaction ? $this->actionurl->out(false) : null,
        ];
    }
}
