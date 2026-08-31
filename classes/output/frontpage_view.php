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

namespace theme_manaselab\output;

use core\context\course as context_course;
use core\navigation\output\more_menu;
use core\navigation\output\primary;
use core\output\html_writer;
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\select_menu;
use core\output\templatable;
use core\url;
use theme_manaselab\manaselab;
use theme_manaselab\output\components\band;
use theme_manaselab\output\components\empty_state;

/**
 * The public front page of the platform: a stack of full width bands.
 *
 * The bands the consortium edits on its own are block regions of the theme; the
 * bands built from data are rendered here from the three arrays the constructor
 * takes. Those arrays are empty until the data layer exists, and an empty band
 * renders its validated empty state.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class frontpage_view implements named_templatable, renderable, templatable {
    /** @var string Block region of the theme that holds the hero. */
    public const REGION_HERO = 'manaselab-hero';

    /** @var string Block region of the theme that holds what the platform is. */
    public const REGION_ABOUT = 'manaselab-about';

    /** @var string Block region of the theme that holds this month and the news. */
    public const REGION_NEWS = 'manaselab-news';

    /** @var array<string, string> Font Awesome icon of the empty state of each band built from data. */
    private const EMPTY_ICONS = [
        'calls' => 'fa-solid fa-bullhorn',
        'spaces' => 'fa-solid fa-graduation-cap',
        'projects' => 'fa-solid fa-lightbulb',
    ];

    /**
     * Constructor.
     *
     * @param string $bodyattributes Attributes of the body element, already built by the renderer.
     * @param array  $calls          Cards of the open calls band, each a card_call.
     * @param array  $spaces         Cards of the training spaces band, each a card_space.
     * @param array  $projects       Cards of the project showcase band, each a card_project.
     */
    public function __construct(
        /** @var string Attributes of the body element, already built by the renderer. */
        private readonly string $bodyattributes = '',
        /** @var array Cards of the open calls band, each a card_call. */
        private readonly array $calls = [],
        /** @var array Cards of the training spaces band, each a card_space. */
        private readonly array $spaces = [],
        /** @var array Cards of the project showcase band, each a card_project. */
        private readonly array $projects = [],
    ) {
    }

    /**
     * Name of the template that renders the page.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/frontpage';
    }

    /**
     * Exports the page for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        global $SITE;

        $page = $output->get_page();
        $blockshtml = $output->blocks('side-pre');
        $addblockbutton = $output->addblockbutton();
        $hasblocks = str_contains($blockshtml, 'data-block=') || $addblockbutton !== '';
        $primarymenu = (new primary($page))->export_for_template($output);
        $heroblocks = $this->region_content($output, self::REGION_HERO);
        $aboutblocks = $this->region_content($output, self::REGION_ABOUT);
        $newsblocks = $this->region_content($output, self::REGION_NEWS);

        return [
            'output' => $output,
            'bodyattributes' => $this->bodyattributes,
            'sitename' => format_string(
                $SITE->shortname,
                true,
                ['context' => context_course::instance(SITEID), 'escape' => false],
            ),
            'sidepreblocks' => $blockshtml,
            'hasblocks' => $hasblocks,
            'addblockbutton' => $addblockbutton,
            'blockdraweropen' => $hasblocks && self::block_drawer_is_open(),
            'forceblockdraweropen' => $output->firstview_fakeblocks(),
            'primarymoremenu' => $primarymenu['moremenu'],
            'mobileprimarynav' => $primarymenu['mobileprimarynav'],
            'usermenu' => $primarymenu['user'],
            'langmenu' => $primarymenu['lang'],
            'heading' => get_string('frontpage_heading', manaselab::COMPONENT),
            'hashero' => $heroblocks !== '',
            'heroblocks' => $heroblocks,
            'hasabout' => $aboutblocks !== '',
            'aboutblocks' => $aboutblocks,
            'hasnews' => $newsblocks !== '',
            'newsblocks' => $newsblocks,
            'calls' => $this->render_band($output, 'calls', $this->calls, '3', self::area_url('training')),
            'spaces' => $this->render_band($output, 'spaces', $this->spaces, '3', self::area_url('calls')),
            'projects' => $this->render_band($output, 'projects', $this->projects, '4', self::area_url('calls')),
        ] + $this->export_site_tools($output);
    }

    /**
     * Exports the parts of the Boost front page that only a manager needs.
     *
     * The core page header carries the site name, the welcome message and the
     * settings menu of the front page. The validated design opens the page with
     * the hero instead, so these parts are exported only for whoever can edit the
     * page and would otherwise lose the way into those settings.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 The part of the template context that concerns them.
     */
    private function export_site_tools(renderer_base $output): array {
        $page = $output->get_page();

        if (!$page->user_allowed_editing()) {
            return [
                'showsitetools' => false,
                'secondarymoremenu' => false,
                'overflow' => '',
                'hasregionmainsettingsmenu' => false,
                'regionmainsettingsmenu' => '',
            ];
        }

        $secondarymoremenu = false;
        $overflow = '';
        if ($page->has_secondary_navigation()) {
            $moremenu = new more_menu(
                $page->secondarynav,
                'nav-tabs',
                true,
                $page->has_tablist_secondary_navigation(),
            );
            $secondarymoremenu = $moremenu->export_for_template($output);
            $overflowdata = $page->secondarynav->get_overflow_menu_data();
            if ($overflowdata !== null) {
                $selectmenu = new select_menu('tertiarynavigation', $overflowdata->urls, $overflowdata->selected);
                $selectmenu->set_label($overflowdata->label, $overflowdata->labelattributes);
                $overflow = $selectmenu->export_for_template($output);
            }
        }

        $settingsmenu = '';
        if (!$page->include_region_main_settings_in_header_actions() && !$page->has_secondary_navigation()) {
            $settingsmenu = (string) $output->region_main_settings_menu();
        }

        return [
            'showsitetools' => true,
            'secondarymoremenu' => $secondarymoremenu,
            'overflow' => $overflow,
            'hasregionmainsettingsmenu' => $settingsmenu !== '',
            'regionmainsettingsmenu' => $settingsmenu,
        ];
    }

    /**
     * The blocks of one region of the theme, or nothing when the region is empty.
     *
     * @param  renderer_base $output The renderer.
     * @param  string        $region Name of the block region.
     * @return string                HTML of the region, empty when there is nothing to show.
     */
    private function region_content(renderer_base $output, string $region): string {
        $page = $output->get_page();

        if (!$page->user_is_editing() && !$page->blocks->region_has_content($region, $output)) {
            return '';
        }

        return $output->blocks($region, ['manaselab-frontpage__blocks'], 'div');
    }

    /**
     * One band built from data, with its cards or with its empty state.
     *
     * @param  renderer_base $output      The renderer.
     * @param  string        $key         calls, spaces or projects.
     * @param  array         $cards       Cards of the band, empty until the data layer exists.
     * @param  string        $columns     Modifier of the card grid, which is the number of columns.
     * @param  url           $emptytarget Where the action of the empty state leads.
     * @return string                     HTML of the band.
     */
    private function render_band(
        renderer_base $output,
        string $key,
        array $cards,
        string $columns,
        url $emptytarget,
    ): string {
        $component = manaselab::COMPONENT;

        if ($cards === []) {
            $content = $output->render(new empty_state(
                title: get_string("frontpage_{$key}_empty_title", $component),
                text: get_string("frontpage_{$key}_empty_text", $component),
                icon: self::EMPTY_ICONS[$key],
                actionlabel: get_string("frontpage_{$key}_empty_action", $component),
                actionurl: $emptytarget,
            ));
        } else {
            $items = '';
            foreach ($cards as $card) {
                $items .= $output->render($card);
            }
            $content = html_writer::div($items, "manaselab-card-grid manaselab-card-grid--{$columns}");
        }

        return $output->render(new band(
            title: get_string("frontpage_{$key}_title", $component),
            content: $content,
            description: get_string("frontpage_{$key}_description", $component),
            id: "manaselab-{$key}",
        ));
    }

    /**
     * Where an empty state sends the reader, when the area has no address configured yet.
     *
     * @param  string $item One of manaselab::NAVIGATION_ITEMS.
     * @return url          The configured address of the area, or the list of spaces of the site.
     */
    private static function area_url(string $item): url {
        return manaselab::get_navigation_url($item) ?? new url('/course/');
    }

    /**
     * Whether the block drawer opens with the page.
     *
     * @return bool True when the drawer opens.
     */
    private static function block_drawer_is_open(): bool {
        if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
            return true;
        }

        return isloggedin() && get_user_preferences('drawer-open-block') == true;
    }
}
