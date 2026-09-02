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

/**
 * The stages of a project, in order, with the one it is in marked.
 *
 * Every stage carries its state as a word as well as an icon and a tone, so the
 * track reads the same in greyscale. It is the phase track of the component
 * library, and it is the only piece of the progress family the milestone of
 * September needs.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class phase_track implements named_templatable, renderable, templatable {
    /** @var string A stage the project has left behind. */
    public const DONE = 'done';

    /** @var string The stage the project is in. */
    public const CURRENT = 'current';

    /** @var string A stage the project has not reached yet. */
    public const TODO = 'todo';

    /** @var array<string, string> Font Awesome icon of each state. */
    private const ICONS = [
        self::DONE => 'fa-solid fa-check',
        self::CURRENT => 'fa-solid fa-clock',
        self::TODO => 'fa-regular fa-circle',
    ];

    /**
     * Constructor.
     *
     * @param  array  $phases Stages of the track, each with its key, label and state.
     * @param  string $label  Accessible name of the track, already translated.
     * @throws coding_exception When a stage carries a state that is not one of the three.
     */
    public function __construct(
        /** @var array Stages of the track, each with its key, label and state. */
        private readonly array $phases,
        /** @var string Accessible name of the track, already translated. */
        private readonly string $label = '',
    ) {
        foreach ($this->phases as $phase) {
            if (!array_key_exists($phase['state'] ?? '', self::ICONS)) {
                throw new coding_exception('Unknown phase state: ' . ($phase['state'] ?? ''));
            }
        }
    }

    /**
     * Name of the template that renders the track.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/phase_track';
    }

    /**
     * Exports the track for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $phases = [];
        foreach ($this->phases as $phase) {
            $state = $phase['state'];
            $phases[] = [
                'label' => $phase['label'],
                'statelabel' => $phase['statelabel'],
                'icon' => self::ICONS[$state],
                'done' => $state === self::DONE,
                'current' => $state === self::CURRENT,
                'todo' => $state === self::TODO,
            ];
        }

        return [
            'phases' => $phases,
            'haslabel' => $this->label !== '',
            'label' => $this->label,
        ];
    }
}
