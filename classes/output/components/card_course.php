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
 * Card of one course of the listing of a category: image, name, category, fields and summary.
 *
 * The name is the only link of the card, so the image is decorative and every other
 * part of the card is text: the category, the field tags and the course contacts.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class card_course implements named_templatable, renderable, templatable {
    /**
     * Constructor.
     *
     * @param int      $courseid  Identifier of the course.
     * @param string   $title     Name of the course, already formatted.
     * @param url      $url       Page of the course.
     * @param string   $imageurl  Address of the image of the course, or of the generated placeholder.
     * @param string   $category  Name of the category of the course, already formatted.
     * @param string   $summary   Summary of the course, as plain text.
     * @param string[] $tags      HTML of the field tags, already rendered.
     * @param array    $contacts  Course contacts, each with the names of its roles and its name.
     * @param string   $icons     HTML of the enrolment icons, already rendered.
     * @param bool     $dimmed    Whether the course is hidden from students.
     */
    public function __construct(
        /** @var int Identifier of the course. */
        private readonly int $courseid,
        /** @var string Name of the course, already formatted. */
        private readonly string $title,
        /** @var url Page of the course. */
        private readonly url $url,
        /** @var string Address of the image of the course, or of the generated placeholder. */
        private readonly string $imageurl = '',
        /** @var string Name of the category of the course, already formatted. */
        private readonly string $category = '',
        /** @var string Summary of the course, as plain text. */
        private readonly string $summary = '',
        /** @var string[] HTML of the field tags, already rendered. */
        private readonly array $tags = [],
        /** @var array Course contacts, each with the names of its roles and its name. */
        private readonly array $contacts = [],
        /** @var string HTML of the enrolment icons, already rendered. */
        private readonly string $icons = '',
        /** @var bool Whether the course is hidden from students. */
        private readonly bool $dimmed = false,
    ) {
    }

    /**
     * Name of the template that renders the card.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/card_course';
    }

    /**
     * Exports the card for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        return [
            'courseid' => $this->courseid,
            'title' => $this->title,
            'url' => $this->url->out(false),
            'hasimage' => $this->imageurl !== '',
            'imageurl' => $this->imageurl,
            'category' => $this->category,
            'summary' => $this->summary,
            'hastags' => $this->tags !== [],
            'tags' => array_map(static fn(string $html): array => ['html' => $html], $this->tags),
            'hascontacts' => $this->contacts !== [],
            'contacts' => $this->contacts,
            'icons' => $this->icons,
            'dimmed' => $this->dimmed,
        ];
    }
}
