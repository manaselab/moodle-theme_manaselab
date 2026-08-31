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
use theme_manaselab\manaselab;

/**
 * Institutional footer: emblem, grant number, funding statement and disclaimer.
 *
 * The funding body requires it on every page, so it is rendered by the theme and
 * not by a block. Its text lives in the language files, never in the template.
 *
 * The front page carries the full variant, which adds the brand, the link columns
 * and the legal line; every other page carries the compact one. Both carry the
 * funding block whole: the disclaimer is required on every page.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class footer_institutional implements named_templatable, renderable, templatable {
    /** @var string Everything the funding body requires, and nothing else. */
    public const VARIANT_COMPACT = 'compact';

    /** @var string The compact footer plus the brand, the link columns and the legal line. */
    public const VARIANT_FULL = 'full';

    /** @var string[] The two shapes the footer takes. */
    public const VARIANTS = [self::VARIANT_COMPACT, self::VARIANT_FULL];

    /**
     * Constructor.
     *
     * @param  string      $variant       One of self::VARIANTS.
     * @param  string|null $emblemurl     Address of the uploaded emblem, null when none is uploaded.
     * @param  string      $contactemail  Address the reader writes to, empty to drop the contact line.
     * @param  string|null $logourl       Address of the uploaded footer logo, full variant only.
     * @param  string      $logoalt       Text alternative of the logo, normally the name of the site.
     * @param  string      $tagline       One line on what the platform is, already translated.
     * @param  array[]     $sociallinks   Label and address of each social network of the project.
     * @param  array[]     $platformlinks Label and address of each area of the platform.
     * @param  array[]     $legallinks    Label and address of each legal page.
     * @throws coding_exception If the variant is not one of self::VARIANTS.
     */
    public function __construct(
        /** @var string One of self::VARIANTS. */
        private readonly string $variant = self::VARIANT_COMPACT,
        /** @var string|null Address of the uploaded emblem, null when none is uploaded. */
        private readonly ?string $emblemurl = null,
        /** @var string Address the reader writes to, empty to drop the contact line. */
        private readonly string $contactemail = '',
        /** @var string|null Address of the uploaded footer logo, full variant only. */
        private readonly ?string $logourl = null,
        /** @var string Text alternative of the logo, normally the name of the site. */
        private readonly string $logoalt = '',
        /** @var string One line on what the platform is, already translated. */
        private readonly string $tagline = '',
        /** @var array[] Label and address of each social network of the project. */
        private readonly array $sociallinks = [],
        /** @var array[] Label and address of each area of the platform. */
        private readonly array $platformlinks = [],
        /** @var array[] Label and address of each legal page. */
        private readonly array $legallinks = [],
    ) {
        if (!in_array($this->variant, self::VARIANTS, true)) {
            throw new coding_exception("Unknown footer variant: {$this->variant}");
        }
    }

    /**
     * Name of the template that renders the footer.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/footer_institutional';
    }

    /**
     * Exports the footer for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $grantnumber = manaselab::EU_GRANT_NUMBER;
        $isfull = $this->variant === self::VARIANT_FULL;

        return [
            'variant' => $this->variant,
            'isfull' => $isfull,
            'heading' => get_string('footer_heading', manaselab::COMPONENT),
            'hasemblem' => $this->emblemurl !== null,
            'emblemurl' => $this->emblemurl,
            'emblemalt' => get_string('footer_emblem_alt', manaselab::COMPONENT),
            'grant' => get_string('footer_grant', manaselab::COMPONENT, $grantnumber),
            'funding' => get_string('footer_funding', manaselab::COMPONENT, $grantnumber),
            'disclaimer' => get_string('footer_disclaimer', manaselab::COMPONENT),
            // The contact line belongs to the compact footer; the full one links to it from the legal row.
            'hascontact' => !$isfull && $this->contactemail !== '',
            'contactlabel' => get_string('footer_contact', manaselab::COMPONENT),
            'contactemail' => $this->contactemail,
            'haslogo' => $isfull && $this->logourl !== null,
            'logourl' => $this->logourl,
            'logoalt' => $this->logoalt,
            'hastagline' => $isfull && $this->tagline !== '',
            'tagline' => $this->tagline,
            'hassocial' => $isfull && $this->sociallinks !== [],
            'sociallabel' => get_string('footer_follow', manaselab::COMPONENT),
            'sociallinks' => $this->sociallinks,
            'hasplatform' => $isfull && $this->platformlinks !== [],
            'platformlabel' => get_string('footer_platform', manaselab::COMPONENT),
            'platformlinks' => $this->platformlinks,
            'haslegal' => $isfull,
            'legal' => get_string('footer_legal', manaselab::COMPONENT),
            'legallabel' => get_string('footer_legal_label', manaselab::COMPONENT),
            'legallinks' => $isfull ? $this->legallinks : [],
        ];
    }
}
