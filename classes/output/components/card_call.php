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
 * Card of one call of the front page: state, name, dates and how to read it.
 *
 * The image of the course fills the card and the text sits on a veil of the
 * institutional blue, so every string of the card is white. The image is
 * therefore decorative and carries no text alternative: the card says the same
 * thing without it.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class card_call implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string           $title       Name of the call, as plain text.
     * @param status_pill|null $state       State of the call, from the call vocabulary.
     * @param url|null         $url         Page of the call.
     * @param string           $actionlabel Label of the link to the call, already translated.
     * @param string           $actionname  Accessible name of that link, which names the call.
     * @param string           $imageurl    Address of the image of the call, which is decorative.
     * @param array            $meta        Rows of detail, each with an icon and a text key.
     */
    public function __construct(
        /** @var string Name of the call, as plain text. */
        private readonly string $title,
        /** @var status_pill|null State of the call, from the call vocabulary. */
        private readonly ?status_pill $state = null,
        /** @var url|null Page of the call. */
        private readonly ?url $url = null,
        /** @var string Label of the link to the call, already translated. */
        private readonly string $actionlabel = '',
        /** @var string Accessible name of that link, which names the call. */
        private readonly string $actionname = '',
        /** @var string Address of the image of the call, which is decorative. */
        private readonly string $imageurl = '',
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
        return 'theme_manaselab/components/card_call';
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
            'hasstate' => $this->state !== null,
            'state' => $this->state === null ? '' : $output->render($this->state),
            'url' => $target,
            'hasaction' => $target !== null && $this->actionlabel !== '',
            'actionlabel' => $this->actionlabel,
            'actionname' => $this->actionname === '' ? $this->actionlabel : $this->actionname,
            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'hasmeta' => $this->meta !== [],
            'meta' => $this->meta,
        ];
    }
}
