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
 * A row of cards that scrolls sideways, with an arrow on each side.
 *
 * A band of the front page uses it instead of the card grid only when it has more
 * cards than fit in one row. Each view shows as many cards as the grid would put in
 * a row, so the band keeps its look and only gains the arrows. Without JavaScript
 * the row still scrolls by hand, so no card is ever out of reach.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class card_slider implements named_templatable, renderable, templatable {
    /** @var int[] Cards per row the slider knows how to lay out on a wide screen. */
    public const COLUMNS = [3, 4];

    /**
     * Constructor.
     *
     * @param  string   $label   Accessible name of the slider, already translated.
     * @param  string[] $cards   HTML of each card, already rendered, in reading order.
     * @param  int      $columns Cards in one view on a wide screen, one of self::COLUMNS.
     * @throws coding_exception If the number of columns is not one of self::COLUMNS.
     */
    public function __construct(
        /** @var string Accessible name of the slider, already translated. */
        private readonly string $label,
        /** @var string[] HTML of each card, already rendered, in reading order. */
        private readonly array $cards,
        /** @var int Cards in one view on a wide screen, one of self::COLUMNS. */
        private readonly int $columns = 3,
    ) {
        if (!in_array($this->columns, self::COLUMNS, true)) {
            throw new coding_exception("Unsupported number of slider columns: {$this->columns}");
        }
    }

    /**
     * Name of the template that renders the slider.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/card_slider';
    }

    /**
     * Exports the slider for its template.
     *
     * Each card says where it sits ("2 of 7"), since the row no longer shows them all
     * at once and a screen reader cannot tell otherwise.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $total = count($this->cards);
        $slides = [];

        foreach (array_values($this->cards) as $index => $card) {
            $slides[] = [
                'content' => $card,
                'position' => get_string(
                    'slider_position',
                    'theme_manaselab',
                    (object) ['index' => $index + 1, 'total' => $total],
                ),
            ];
        }

        return [
            'label' => $this->label,
            'columns' => $this->columns,
            'slides' => $slides,
        ];
    }
}
