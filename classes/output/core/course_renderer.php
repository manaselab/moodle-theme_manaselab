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

namespace theme_manaselab\output\core;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/renderer.php');

use core\output\html_writer;
use core\url;
use core_course_category;
use core_course_list_element;
use core_customfield\data_controller;
use coursecat_helper;
use lang_string;
use stdClass;
use theme_manaselab\manaselab;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\space;
use theme_manaselab\output\components\card_course;
use theme_manaselab\output\components\taxonomy_tag;

/**
 * Course renderer of the theme: the courses of a category page as a grid of cards.
 *
 * Only the listing of the category page (/course/index.php) changes, and only its
 * own courses, not those of a subcategory expanded inside the tree. The search
 * results, the lists of the front page and the courses of the dashboard reach the
 * same methods with the flag of this class down, so they keep the list of Boost.
 *
 * The paging bar, the "view more" link and the enrolment icons are the ones of the
 * core; only the box of each course becomes a card.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /**
     * @var array<string, string> Prefix of the theme strings that name the options of a select field, by short name.
     *
     * A select field stores neutral keys typed by the site, so the card says them
     * with the words the rest of the theme uses for them.
     */
    private const OPTION_STRINGS = [
        course_fields::SPACE_TYPE => 'spacetype_',
        course_fields::CALL_STATUS => 'state_call_',
        course_fields::PROJECT_STAGE => 'state_project_',
        course_fields::PROJECT_SECTOR => 'sector_',
    ];

    /** @var array<string, string> Languages the field of a space may hold beyond those of space::LANGUAGE_NAMES. */
    private const EXTRA_LANGUAGE_NAMES = [
        'es' => 'Español',
    ];

    /** @var string[] Types of custom field whose value a card shows without the name of the field. */
    private const VALUE_ONLY_TYPES = ['select', 'checkbox'];

    /** @var string[] Types of custom field a card leaves out: long prose belongs on the course page. */
    private const SKIPPED_TYPES = ['textarea'];

    /** @var bool Whether the category page of the core is being rendered. */
    private bool $categorypage = false;

    /** @var int|null Depth within the tree of the category whose content is being rendered. */
    private ?int $depth = null;

    /**
     * The category page: courses and subcategories of one category.
     *
     * Raises the flag that turns the courses of the category into cards for the
     * duration of the page, and lowers it again whatever happens.
     *
     * @param  int|stdClass|core_course_category $category The category.
     * @return string                                      HTML of the page content.
     */
    public function course_category($category) {
        $this->categorypage = true;
        try {
            return parent::course_category($category);
        } finally {
            $this->categorypage = false;
        }
    }

    /**
     * Content of one category of the tree: its subcategories and its courses.
     *
     * Remembers the depth, so the listing knows whether the courses are those of the
     * category of the page (depth 0) or those of a subcategory.
     *
     * @param  coursecat_helper     $chelper  Display options.
     * @param  core_course_category $coursecat The category.
     * @param  int                  $depth     Depth of the category in the tree.
     * @return string                          HTML of the content.
     */
    protected function coursecat_category_content(coursecat_helper $chelper, $coursecat, $depth) {
        $previous = $this->depth;
        $this->depth = (int) $depth;
        try {
            return parent::coursecat_category_content($chelper, $coursecat, $depth);
        } finally {
            $this->depth = $previous;
        }
    }

    /**
     * Whether the courses being listed are the courses of the category page.
     *
     * @return bool
     */
    private function is_card_listing(): bool {
        return $this->categorypage && $this->depth === 0;
    }

    /**
     * The list of courses: a grid of cards on the category page, the core list anywhere else.
     *
     * A card always shows the summary, so the automatic mode, which collapses a long
     * list into names only, is resolved to the expanded one. The paging bar and the
     * "view more" link are built as the core builds them.
     *
     * @param  coursecat_helper $chelper    Display options.
     * @param  array            $courses    The courses of this page of the listing.
     * @param  int|null         $totalcount Number of courses of the whole listing.
     * @return string                       HTML of the list.
     */
    protected function coursecat_courses(coursecat_helper $chelper, $courses, $totalcount = null) {
        global $CFG;

        if (!$this->is_card_listing()) {
            return parent::coursecat_courses($chelper, $courses, $totalcount);
        }

        if ($totalcount === null) {
            $totalcount = count($courses);
        }
        if (!$totalcount) {
            return '';
        }

        if ($chelper->get_show_courses() == self::COURSECAT_SHOW_COURSES_AUTO
                || $chelper->get_show_courses() == self::COURSECAT_SHOW_COURSES_COLLAPSED) {
            $chelper->set_show_courses(self::COURSECAT_SHOW_COURSES_EXPANDED);
        }

        $pagingbar = '';
        $morelink = '';
        $paginationurl = $chelper->get_courses_display_option('paginationurl');
        $paginationallowall = $chelper->get_courses_display_option('paginationallowall');
        if ($totalcount > count($courses)) {
            if ($paginationurl) {
                $perpage = $chelper->get_courses_display_option('limit', $CFG->coursesperpage);
                $page = $chelper->get_courses_display_option('offset') / $perpage;
                $pagingbar = $this->paging_bar(
                    $totalcount,
                    $page,
                    $perpage,
                    $paginationurl->out(false, ['perpage' => $perpage])
                );
                if ($paginationallowall) {
                    $pagingbar .= html_writer::div(
                        html_writer::link(
                            $paginationurl->out(false, ['perpage' => 'all']),
                            get_string('showall', '', $totalcount)
                        ),
                        'paging paging-showall'
                    );
                }
            } else if ($viewmoreurl = $chelper->get_courses_display_option('viewmoreurl')) {
                $viewmoretext = $chelper->get_courses_display_option('viewmoretext', new lang_string('viewmore'));
                $morelink = html_writer::div(
                    html_writer::link($viewmoreurl, $viewmoretext, ['class' => 'btn btn-secondary']),
                    'paging paging-morelink'
                );
            }
        } else if (($totalcount > $CFG->coursesperpage) && $paginationurl && $paginationallowall) {
            $pagingbar = html_writer::div(
                html_writer::link(
                    $paginationurl->out(false, ['perpage' => $CFG->coursesperpage]),
                    get_string('showperpage', '', $CFG->coursesperpage)
                ),
                'paging paging-showperpage'
            );
        }

        $items = '';
        foreach ($courses as $course) {
            $items .= html_writer::tag('li', $this->coursecat_coursebox($chelper, $course), [
                'class' => 'manaselab-coursecat__item',
            ]);
        }

        $attributes = $chelper->get_and_erase_attributes('courses manaselab-coursecat');
        $headingid = html_writer::random_id('manaselab-coursecat-title');
        $attributes['aria-labelledby'] = $headingid;

        $content = html_writer::start_tag('section', $attributes);
        $content .= html_writer::tag('h2', get_string('courses'), ['id' => $headingid, 'class' => 'visually-hidden']);
        $content .= $pagingbar;
        $content .= html_writer::tag('ul', $items, ['class' => 'manaselab-coursecat__grid list-unstyled']);
        $content .= $pagingbar;
        $content .= $morelink;
        $content .= html_writer::end_tag('section');

        return $content;
    }

    /**
     * One course of the list: a card on the category page, the box of the core anywhere else.
     *
     * @param  coursecat_helper                  $chelper           Display options.
     * @param  core_course_list_element|stdClass $course            The course.
     * @param  string                            $additionalclasses Classes of the box of the core.
     * @return string                                               HTML of the course.
     */
    protected function coursecat_coursebox(coursecat_helper $chelper, $course, $additionalclasses = '') {
        if (!$this->is_card_listing()) {
            return parent::coursecat_coursebox($chelper, $course, $additionalclasses);
        }

        if ($course instanceof stdClass) {
            $course = new core_course_list_element($course);
        }

        return $this->render(new card_course(
            courseid: (int) $course->id,
            title: $chelper->get_course_formatted_name($course),
            url: new url('/course/view.php', ['id' => $course->id]),
            imageurl: $this->course_card_image($course),
            category: $this->course_card_category($course),
            summary: $this->course_card_summary($chelper, $course),
            tags: $this->course_card_tags($course),
            contacts: $this->course_card_contacts($course),
            icons: $this->course_enrolment_icons($course),
            dimmed: !$course->visible,
        ));
    }

    /**
     * The image of a card: the first image of the overview files, or the generated pattern.
     *
     * The pattern is the one the core draws for a course without an image on the
     * dashboard, so a course looks the same in both places. Overview files that are
     * not images stay on the course page: a card carries no other link than its name.
     *
     * @param  core_course_list_element $course The course.
     * @return string                           Address of the image.
     */
    private function course_card_image(core_course_list_element $course): string {
        foreach ($course->get_course_overviewfiles() as $file) {
            if ($file->is_valid_image()) {
                return url::make_pluginfile_url(
                    $file->get_contextid(),
                    $file->get_component(),
                    $file->get_filearea(),
                    null,
                    $file->get_filepath(),
                    $file->get_filename()
                )->out(false);
            }
        }

        return $this->output->get_generated_image_for_id($course->id);
    }

    /**
     * The name of the category of a card.
     *
     * @param  core_course_list_element $course The course.
     * @return string                           The formatted name, empty when the category cannot be read.
     */
    private function course_card_category(core_course_list_element $course): string {
        $category = core_course_category::get($course->category, IGNORE_MISSING);

        return $category ? $category->get_formatted_name() : '';
    }

    /**
     * The summary of a card, as plain text.
     *
     * The card cuts it at three lines with the clamp of Boost, so the markup a teacher
     * wrote (headings, lists, images) is dropped rather than cut in half.
     *
     * @param  coursecat_helper         $chelper Display options.
     * @param  core_course_list_element $course  The course.
     * @return string                            The summary.
     */
    private function course_card_summary(coursecat_helper $chelper, core_course_list_element $course): string {
        if (!$course->has_summary()) {
            return '';
        }

        $summary = $chelper->get_course_formatted_summary($course, ['para' => false]);

        return trim(content_to_text($summary, FORMAT_HTML));
    }

    /**
     * The tags of the custom fields a card shows.
     *
     * They are the fields the core list shows today, the visible ones with a value,
     * with three exceptions that keep the card short: a checkbox that is not ticked
     * says nothing, a text area is prose that belongs on the course page, and a
     * select field takes the words of the theme for its option when the theme has them.
     *
     * @param  core_course_list_element $course The course.
     * @return string[]                         HTML of each tag.
     */
    private function course_card_tags(core_course_list_element $course): array {
        $tags = [];

        foreach ($course->get_custom_fields() as $data) {
            $field = $data->get_field();
            $type = $field->get('type');

            if (in_array($type, self::SKIPPED_TYPES, true)) {
                continue;
            }
            if ($type === 'checkbox' && empty($data->get_value())) {
                continue;
            }

            $value = $this->field_value_text($data);
            if ($value === '') {
                continue;
            }

            $name = $field->get_formatted_name();
            $isspacetype = $field->get('shortname') === course_fields::SPACE_TYPE;

            if ($type === 'checkbox') {
                $label = $name;
            } else if (in_array($type, self::VALUE_ONLY_TYPES, true)) {
                $label = $value;
            } else {
                $label = get_string('card_course_field', manaselab::COMPONENT, (object) [
                    'name' => $name,
                    'value' => $value,
                ]);
            }

            $tags[] = $this->render(new taxonomy_tag(
                label: $label,
                variant: $isspacetype ? 'brand' : 'default',
            ));
        }

        return $tags;
    }

    /**
     * The value of one custom field, as plain text.
     *
     * @param  data_controller $data The value of the field for the course.
     * @return string                The text, empty when the field has no value.
     */
    private function field_value_text(data_controller $data): string {
        $field = $data->get_field();
        $shortname = $field->get('shortname');

        if (isset(self::OPTION_STRINGS[$shortname]) && $field->get('type') === 'select') {
            $stored = (int) $data->get_value();
            $key = $stored > 0 ? course_fields::get_option_key($shortname, $stored) : null;
            $identifier = $key !== null ? self::OPTION_STRINGS[$shortname] . $key : '';
            if ($identifier !== '' && get_string_manager()->string_exists($identifier, manaselab::COMPONENT)) {
                return get_string($identifier, manaselab::COMPONENT);
            }
        }

        if ($shortname === course_fields::SPACE_LANGS) {
            $names = $this->language_names((string) $data->get_value());
            if ($names !== []) {
                return implode(' · ', $names);
            }
        }

        $value = $data->export_value();
        if ($value === null || $value === '') {
            return '';
        }

        return trim(content_to_text((string) $value, FORMAT_HTML));
    }

    /**
     * The names of the languages a space is taught in, each written in its own language.
     *
     * The names are those of the language cards of the front page, plus Spanish,
     * which the field may hold too. A code neither list knows is left out rather
     * than shown raw.
     *
     * @param  string   $stored The codes, as the site typed them.
     * @return string[]         The names.
     */
    private function language_names(string $stored): array {
        $languages = space::LANGUAGE_NAMES + self::EXTRA_LANGUAGE_NAMES;
        $names = [];

        foreach (preg_split('/[\s,;]+/', strtolower($stored), -1, PREG_SPLIT_NO_EMPTY) as $code) {
            if (isset($languages[$code])) {
                $names[] = $languages[$code];
            }
        }

        return $names;
    }

    /**
     * The course contacts of a card, as text.
     *
     * The core list links each contact to its profile; the card names them only, so
     * the name of the course stays its single link.
     *
     * @param  core_course_list_element $course The course.
     * @return array                            Each contact, with the names of its roles and its name.
     */
    private function course_card_contacts(core_course_list_element $course): array {
        if (!$course->has_course_contacts()) {
            return [];
        }

        $contacts = [];
        foreach ($course->get_course_contacts() as $contact) {
            $contacts[] = [
                'roles' => implode(', ', array_map(static fn($role): string => $role->displayname, $contact['roles'])),
                'name' => $contact['username'],
            ];
        }

        return $contacts;
    }
}
