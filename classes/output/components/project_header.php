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
use theme_manaselab\manaselab;
use theme_manaselab\models\mentoring;
use theme_manaselab\models\nextstep;

/**
 * Header of a project space: image, name, stage, sector, team, mentors and the next step.
 *
 * It sits on top of every page of a course the space type field marks as a
 * project, so the team reads where the project is without leaving the course.
 * Everything arrives already read: the stage as a built pill, the sector as a
 * built tag and the people as models, so the header holds no vocabulary and runs
 * no query of its own.
 *
 * Whoever may edit the profile of the project gets a button to the form of
 * local_manaselabproject, which the renderer only passes when that plugin is there.
 *
 * The stage and the mentors always show, with a sentence when there is nothing
 * yet, because their absence is news for the team. Progress and the next step only
 * show to whoever follows the itinerary, and the team only to whoever may list the
 * participants of the course.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class project_header implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param string            $title     Name of the project, ready to print.
     * @param bool              $isheading Whether the name is the main heading of the page.
     * @param string            $imageurl  Address of the image of the project, empty when there is none.
     * @param status_pill|null  $stage     Stage the project is in, null when it has none the theme can name.
     * @param taxonomy_tag|null $sector    Sector of the project, null when it has none the theme can name.
     * @param mentoring[]       $mentors   Mentors of the project, in reading order.
     * @param mentoring[]|null  $team      Members of the team, or null when the reader may not list them.
     * @param url|null          $teamurl   Page with the whole team, when the header does not list everyone.
     * @param bool              $tracked   Whether the reader follows the itinerary of the project.
     * @param int|null          $progress  Whole percentage of the reader, null when the course tracks no completion.
     * @param nextstep|null     $nextstep  First activity still waiting for the reader.
     * @param url|null          $editurl   Form that edits the profile of the project, when the reader may use it.
     */
    public function __construct(
        /** @var string Name of the project, ready to print. */
        private readonly string $title,
        /** @var bool Whether the name is the main heading of the page. */
        private readonly bool $isheading = false,
        /** @var string Address of the image of the project, empty when there is none. */
        private readonly string $imageurl = '',
        /** @var status_pill|null Stage the project is in, null when it has none the theme can name. */
        private readonly ?status_pill $stage = null,
        /** @var taxonomy_tag|null Sector of the project, null when it has none the theme can name. */
        private readonly ?taxonomy_tag $sector = null,
        /** @var mentoring[] Mentors of the project, in reading order. */
        private readonly array $mentors = [],
        /** @var mentoring[]|null Members of the team, or null when the reader may not list them. */
        private readonly ?array $team = null,
        /** @var url|null Page with the whole team, when the header does not list everyone. */
        private readonly ?url $teamurl = null,
        /** @var bool Whether the reader follows the itinerary of the project. */
        private readonly bool $tracked = false,
        /** @var int|null Whole percentage of the reader, null when the course tracks no completion. */
        private readonly ?int $progress = null,
        /** @var nextstep|null First activity still waiting for the reader. */
        private readonly ?nextstep $nextstep = null,
        /** @var url|null Form that edits the profile of the project, when the reader may use it. */
        private readonly ?url $editurl = null,
    ) {
    }

    /**
     * Name of the template that renders the header.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/project_header';
    }

    /**
     * Exports the header for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $component = manaselab::COMPONENT;

        $mentors = '';
        foreach ($this->mentors as $mentor) {
            $mentors .= $output->render(new person_row(
                fullname: $mentor->fullname,
                initials: $mentor->initials,
                role: $mentor->rolename,
                email: $mentor->email,
                actionlabel: get_string('drawer_mentors_action', $component),
            ));
        }

        $team = [];
        foreach ($this->team ?? [] as $member) {
            $team[] = [
                'fullname' => $member->fullname,
                'initials' => $member->initials,
            ];
        }

        $showprogress = $this->tracked && $this->progress !== null;

        return [
            'title' => $this->title,
            'isheading' => $this->isheading,
            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'hasstage' => $this->stage !== null,
            'stage' => $this->stage === null ? '' : $output->render($this->stage),
            'hassector' => $this->sector !== null,
            'sector' => $this->sector === null ? '' : $output->render($this->sector),
            'hasmentors' => $mentors !== '',
            'mentors' => $mentors,
            'showteam' => $this->team !== null,
            'hasteam' => $team !== [],
            'team' => $team,
            'teamurl' => $this->teamurl?->out(false),
            'showprogress' => $showprogress,
            'progress' => $showprogress ? $this->progress : 0,
            'shownextstep' => $showprogress,
            'hasnextstep' => $showprogress && $this->nextstep !== null,
            'nextstepaction' => $this->nextstep === null
                ? ''
                : get_string('dashboard_nextstep_action', $component, $this->nextstep->name),
            'nextstepurl' => $this->nextstep?->url->out(false),
            'editurl' => $this->editurl?->out(false),
        ];
    }
}
