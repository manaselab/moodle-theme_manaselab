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
 * Card of one training space of the front page: kind, name, what it teaches and how to open it.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class card_space implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string            $title       Name of the space, as plain text.
     * @param string            $summary     What the space teaches, as plain text.
     * @param taxonomy_tag|null $kind        How the space is followed, as a taxonomy tag.
     * @param url|null          $url         Page of the space.
     * @param string            $actionlabel Label of the link to the space, already translated.
     * @param string            $imageurl    Address of the image of the space.
     * @param string            $imagealt    Text alternative of the image, empty when decorative.
     * @param array             $meta        Rows of detail, each with an icon and a text key.
     */
    public function __construct(
        /** @var string Name of the space, as plain text. */
        private readonly string $title,
        /** @var string What the space teaches, as plain text. */
        private readonly string $summary = '',
        /** @var taxonomy_tag|null How the space is followed, as a taxonomy tag. */
        private readonly ?taxonomy_tag $kind = null,
        /** @var url|null Page of the space. */
        private readonly ?url $url = null,
        /** @var string Label of the link to the space, already translated. */
        private readonly string $actionlabel = '',
        /** @var string Address of the image of the space. */
        private readonly string $imageurl = '',
        /** @var string Text alternative of the image, empty when decorative. */
        private readonly string $imagealt = '',
        /** @var array Rows of detail, each with an icon and a text key. */
        private readonly array $meta = [],
    ) {
    }

    /**
     * Name of the template that renders the card.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/card_space';
    }

    /**
     * Exports the card for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $target = $this->url?->out(false);

        return [
            'title' => $this->title,
            'summary' => $this->summary,
            'haskind' => $this->kind !== null,
            'kind' => $this->kind === null ? '' : $output->render($this->kind),
            'url' => $target,
            'hasaction' => $target !== null && $this->actionlabel !== '',
            'actionlabel' => $this->actionlabel,
            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'imagealt' => $this->imagealt,
            'hasmeta' => $this->meta !== [],
            'meta' => $this->meta,
        ];
    }
}
