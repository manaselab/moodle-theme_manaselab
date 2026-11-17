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
 * Card of one project of the public showcase: stage, name, what the team needs and its sector.
 *
 * The stage is taken as a built pill and the sector as a built tag: neither the
 * stage vocabulary (R3.4) nor the list of sectors (R3.5) is confirmed yet, so the
 * card holds no vocabulary of its own.
 *
 * With an action label the link to the project is a button at the foot of the card,
 * the only link of the card, whose accessible name carries the name of the project
 * (as on the space cards). Without one, the link sits on the title.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class card_project implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string            $title    Name of the project, as plain text.
     * @param string            $need     What the team is looking for, as plain text.
     * @param status_pill|null  $stage    Stage the project is in.
     * @param taxonomy_tag|null $sector   Sector of the project.
     * @param url|null          $url      Page of the project.
     * @param string            $imageurl Address of the image of the project.
     * @param string            $imagealt Text alternative of the image, empty when decorative.
     * @param taxonomy_tag|null $role     Relation of the reader to the project, on the dashboard.
     * @param string            $actionlabel Label of the button to the project, already translated.
     * @param string            $actionname  Accessible name of that button, which names the project.
     */
    public function __construct(
        /** @var string Name of the project, as plain text. */
        private readonly string $title,
        /** @var string What the team is looking for, as plain text. */
        private readonly string $need = '',
        /** @var status_pill|null Stage the project is in. */
        private readonly ?status_pill $stage = null,
        /** @var taxonomy_tag|null Sector of the project. */
        private readonly ?taxonomy_tag $sector = null,
        /** @var url|null Page of the project. */
        private readonly ?url $url = null,
        /** @var string Address of the image of the project. */
        private readonly string $imageurl = '',
        /** @var string Text alternative of the image, empty when decorative. */
        private readonly string $imagealt = '',
        /** @var taxonomy_tag|null Relation of the reader to the project, on the dashboard. */
        private readonly ?taxonomy_tag $role = null,
        /** @var string Label of the button to the project, already translated. */
        private readonly string $actionlabel = '',
        /** @var string Accessible name of that button, which names the project. */
        private readonly string $actionname = '',
    ) {
    }

    /**
     * Name of the template that renders the card.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/card_project';
    }

    /**
     * Exports the card for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $target = $this->url?->out(false);
        $hasaction = $target !== null && $this->actionlabel !== '';

        return [
            'title' => $this->title,
            'need' => $this->need,
            'hasstage' => $this->stage !== null,
            'stage' => $this->stage === null ? '' : $output->render($this->stage),
            'hassector' => $this->sector !== null,
            'sector' => $this->sector === null ? '' : $output->render($this->sector),
            'url' => $target,
            'titlelink' => $target !== null && !$hasaction,
            'hasaction' => $hasaction,
            'actionlabel' => $this->actionlabel,
            'actionname' => $this->actionname,            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'imagealt' => $this->imagealt,
            'hasrole' => $this->role !== null,
            'role' => $this->role === null ? '' : $output->render($this->role),
        ];
    }
}
