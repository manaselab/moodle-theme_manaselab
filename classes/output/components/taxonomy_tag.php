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
 * Taxonomy tag: a sector, a skill or a need. Never a state.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class taxonomy_tag implements named_templatable, renderable, templatable {
    /** @var string[] Variants the tag can take. */
    public const VARIANTS = ['default', 'brand', 'needs'];

    /**
     * Constructor.
     *
     * @param  string   $label   The label of the tag, already translated.
     * @param  string   $variant One of self::VARIANTS.
     * @param  url|null $url     Target of the tag, when the tag filters a listing.
     * @param  string   $icon    Font Awesome classes of an optional leading icon.
     * @throws coding_exception If the variant is not one of self::VARIANTS.
     */
    public function __construct(
        /** @var string The label of the tag, already translated. */
        private readonly string $label,
        /** @var string One of self::VARIANTS. */
        private readonly string $variant = 'default',
        /** @var url|null Target of the tag, when the tag filters a listing. */
        private readonly ?url $url = null,
        /** @var string Font Awesome classes of an optional leading icon. */
        private readonly string $icon = '',
    ) {
        if (!in_array($this->variant, self::VARIANTS, true)) {
            throw new coding_exception("Unknown taxonomy tag variant: {$this->variant}");
        }
    }

    /**
     * Name of the template that renders the tag.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/taxonomy_tag';
    }

    /**
     * Exports the tag for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        return [
            'label' => $this->label,
            'variant' => $this->variant,
            'url' => $this->url?->out(false),
            'icon' => $this->icon,
        ];
    }
}
