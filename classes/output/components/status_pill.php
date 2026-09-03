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
 * Status pill: colour, icon and word for one state of one vocabulary.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class status_pill implements named_templatable, renderable, templatable {
    /** @var string[] Tones the pill can take. */
    public const TONES = ['neutral', 'info', 'progress', 'review', 'success', 'danger'];

    /** @var array<string, array{0: string, 1: string}> Equipment states: tone and icon per state. */
    private const EQUIPMENT_STATES = [
        'available' => ['success', 'fa-solid fa-circle-check'],
        'booked' => ['info', 'fa-solid fa-calendar-check'],
        'maintenance' => ['progress', 'fa-solid fa-screwdriver-wrench'],
        'blocked' => ['danger', 'fa-solid fa-ban'],
    ];

    /**
     * @var array<string, array{0: string, 1: string}> Project stages: tone and icon per stage.
     *
     * The five stages are an ordinal progression, not five unrelated states, so they
     * share the one icon the prototype gives them and tell each other apart by the
     * number they carry in their own word and by a tone that walks the scale.
     */
    private const PROJECT_STAGES = [
        'stage1_idea' => ['neutral', 'fa-solid fa-chart-line'],
        'stage2_validation' => ['progress', 'fa-solid fa-chart-line'],
        'stage3_mvp' => ['info', 'fa-solid fa-chart-line'],
        'stage4_traction' => ['review', 'fa-solid fa-chart-line'],
        'stage5_consolidation' => ['success', 'fa-solid fa-chart-line'],
    ];

    /** @var array<string, array{0: string, 1: string}> How a project is doing: tone and icon per state. */
    private const HEALTH_STATES = [
        'justcreated' => ['neutral', 'fa-regular fa-circle'],
        'ontrack' => ['success', 'fa-solid fa-circle-check'],
        'waitingreview' => ['review', 'fa-solid fa-triangle-exclamation'],
    ];

    /** @var array<string, array{0: string, 1: string}> States of a piece of work: tone and icon per state. */
    private const TASK_STATES = [
        'toreview' => ['review', 'fa-solid fa-arrow-up'],
        'scheduled' => ['info', 'fa-solid fa-clock'],
        'confirmed' => ['success', 'fa-solid fa-circle-check'],
    ];

    /** @var array<string, array{0: string, 1: string}> Call states: tone and icon per state. */
    private const CALL_STATES = [
        'draft' => ['neutral', 'fa-solid fa-pen-ruler'],
        'soon' => ['info', 'fa-solid fa-hourglass-start'],
        'open' => ['success', 'fa-solid fa-door-open'],
        'closed' => ['neutral', 'fa-solid fa-door-closed'],
        'resolved' => ['review', 'fa-solid fa-award'],
        'archived' => ['neutral', 'fa-solid fa-box-archive'],
    ];

    /**
     * Constructor.
     *
     * @param  string $label The word of the state, already translated.
     * @param  string $tone  One of self::TONES.
     * @param  string $icon  Font Awesome classes of the icon of the state.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @throws coding_exception If the tone is not one of self::TONES.
     */
    public function __construct(
        /** @var string The word of the state, already translated. */
        private readonly string $label,
        /** @var string One of self::TONES. */
        private readonly string $tone,
        /** @var string Font Awesome classes of the icon of the state. */
        private readonly string $icon,
        /** @var bool Whether the pill takes the full width of its container. */
        private readonly bool $block = false,
    ) {
        if (!in_array($this->tone, self::TONES, true)) {
            throw new coding_exception("Unknown status pill tone: {$this->tone}");
        }
    }

    /**
     * The pill of one state of the equipment vocabulary.
     *
     * @param  string $state available, booked, maintenance or blocked.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the state is not part of the vocabulary.
     */
    public static function for_equipment_state(string $state, bool $block = false): self {
        return self::from_vocabulary(self::EQUIPMENT_STATES, 'equipment', $state, $block);
    }

    /**
     * The pill of one state of the call vocabulary.
     *
     * @param  string $state draft, soon, open, closed, resolved or archived.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the state is not part of the vocabulary.
     */
    public static function for_call_state(string $state, bool $block = false): self {
        return self::from_vocabulary(self::CALL_STATES, 'call', $state, $block);
    }

    /**
     * The pill of one stage of the project itinerary.
     *
     * @param  string $stage One of the five stages, from stage1_idea to stage5_consolidation.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the stage is not part of the vocabulary.
     */
    public static function for_project_stage(string $stage, bool $block = false): self {
        return self::from_vocabulary(self::PROJECT_STAGES, 'project', $stage, $block);
    }

    /**
     * The pill that says how a project the reader mentors is doing.
     *
     * @param  string $state justcreated, ontrack or waitingreview.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the state is not part of the vocabulary.
     */
    public static function for_health_state(string $state, bool $block = false): self {
        return self::from_vocabulary(self::HEALTH_STATES, 'health', $state, $block);
    }

    /**
     * The pill of one state of a piece of work of the dashboard.
     *
     * @param  string $state toreview, scheduled or confirmed.
     * @param  bool   $block Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the state is not part of the vocabulary.
     */
    public static function for_task_state(string $state, bool $block = false): self {
        return self::from_vocabulary(self::TASK_STATES, 'task', $state, $block);
    }

    /**
     * Builds the pill of one state of one vocabulary.
     *
     * @param  array  $vocabulary Map of state to tone and icon.
     * @param  string $name       Name of the vocabulary, used to build the string key.
     * @param  string $state      Key of the state within the vocabulary.
     * @param  bool   $block      Whether the pill takes the full width of its container.
     * @return self
     * @throws coding_exception If the state is not part of the vocabulary.
     */
    private static function from_vocabulary(array $vocabulary, string $name, string $state, bool $block): self {
        if (!array_key_exists($state, $vocabulary)) {
            throw new coding_exception("Unknown $name state: $state");
        }

        [$tone, $icon] = $vocabulary[$state];

        return new self(get_string("state_{$name}_{$state}", 'theme_manaselab'), $tone, $icon, $block);
    }

    /**
     * Name of the template that renders the pill.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/status_pill';
    }

    /**
     * Exports the pill for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        return [
            'label' => $this->label,
            'tone' => $this->tone,
            'icon' => $this->icon,
            'block' => $this->block,
        ];
    }
}
