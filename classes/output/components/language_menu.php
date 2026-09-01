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

use core\output\language_menu as core_language_menu;
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use moodle_page;

/**
 * Language menu of the theme: a globe, the language being read and the list of the rest.
 *
 * The core renderable answers which languages the visitor may switch to, and
 * whether there is a menu to show at all. What it exports is one label per
 * language, "English ‎(en)‎", which the validated design splits in two: the name
 * of the language in its own language on the left of the row, its code on the
 * right. This class does that split and hands the template a ready row.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class language_menu implements named_templatable, renderable, templatable {
    /**
     * Left to right mark, which the core wraps around the code it appends to each name.
     *
     * `core_string_manager_standard::get_list_of_translations()` builds every name
     * as "<name> \u{200E}(<code>)\u{200E}", so the same string rebuilds the suffix
     * this class takes off again.
     */
    private const LRM = "\u{200E}";

    /**
     * Constructor.
     *
     * @param moodle_page $page Page the menu belongs to, which gives each item its target.
     */
    public function __construct(
        /** @var moodle_page Page the menu belongs to, which gives each item its target. */
        private readonly moodle_page $page,
    ) {
    }

    /**
     * Name of the template that renders the menu.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/language_menu';
    }

    /**
     * Exports the menu for its template.
     *
     * Returns an empty context on a site the core would not offer a menu on: one
     * translation installed, the language menu switched off, or a course with a
     * forced language. The template prints nothing then, and so does the core.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context, empty when there is no menu to show.
     */
    public function export_for_template(renderer_base $output): array {
        $menu = (new core_language_menu($this->page))->export_for_template($output);
        if (empty($menu['items'])) {
            return [];
        }

        $current = current_language();
        $items = [];
        foreach ($menu['items'] as $node) {
            // The active item is the only one the core gives no lang parameter, because its target is "#".
            $code = $node['isactive'] ? $current : $node['url']->get_param('lang');
            $items[] = [
                'native' => self::native_name($code, $node['text']),
                'code' => $code,
                'lang' => get_html_lang_attribute_value($code),
                'url' => $node['url']->out(false),
                'isactive' => $node['isactive'],
            ];
        }

        return [
            'hasmenu' => true,
            'globeclass' => 'manaselab-lang__globe',
            'current' => self::native_name($current, $menu['title']),
            'items' => $items,
        ];
    }

    /**
     * The name of a language without the code the core appends to it.
     *
     * The name is left untouched when it does not end in that suffix, which is
     * how a language renamed by the administrator in *Language settings* keeps
     * the name the administrator gave it.
     *
     * @param  string $code  Code of the language, as installed.
     * @param  string $label Name of the language as the core exports it.
     * @return string        Name of the language on its own.
     */
    private static function native_name(string $code, string $label): string {
        $suffix = ' ' . self::LRM . '(' . $code . ')' . self::LRM;

        return str_ends_with($label, $suffix) ? substr($label, 0, -strlen($suffix)) : $label;
    }
}
