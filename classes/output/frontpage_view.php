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
use theme_manaselab\models\call;
use theme_manaselab\models\project;
use theme_manaselab\models\space;
use theme_manaselab\output\components\band;
use theme_manaselab\output\components\card_call;
use theme_manaselab\output\components\card_project;
use theme_manaselab\output\components\card_slider;
use theme_manaselab\output\components\card_space;
use theme_manaselab\output\components\empty_state;
use theme_manaselab\output\components\status_pill;
use theme_manaselab\output\components\taxonomy_tag;

/**
 * The public front page of the platform: a stack of full width bands.
 *
 * The bands the consortium edits on its own are block regions of the theme; the
 * bands built from data are rendered here from the three arrays the constructor
 * takes. The three of them arrive as models and are turned into cards here, so
 * that nothing above this class knows what a card is. An empty band renders its
 * validated empty state.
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
     * @param array  $calls          Calls of the open calls band, each a call model, in reading order.
     * @param array  $spaces         Spaces of the learning spaces band, each a space model, in reading order.
     * @param array  $projects       Projects of the showcase band, each a project model, in reading order.
     */
    public function __construct(
        /** @var string Attributes of the body element, already built by the renderer. */
        private readonly string $bodyattributes = '',
        /** @var array Calls of the open calls band, each a call model, in reading order. */
        private readonly array $calls = [],
        /** @var array Spaces of the learning spaces band, each a space model, in reading order. */
        private readonly array $spaces = [],
        /** @var array Projects of the showcase band, each a project model, in reading order. */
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
            // When the hero brings its own visible h1, the hidden one steps aside.
            'herohasheading' => preg_match('/<h1[\s>]/i', $heroblocks) === 1,
            'hasabout' => $aboutblocks !== '',
            'aboutblocks' => $aboutblocks,
            'hasnews' => $newsblocks !== '',
            'newsblocks' => $newsblocks,
            'calls' => $this->render_calls($output),
            'spaces' => $this->render_band(
                $output,
                'spaces',
                array_map(self::build_space_card(...), $this->spaces),
                '3',
            ),
            'projects' => $this->render_band(
                $output,
                'projects',
                array_map(self::build_project_card(...), $this->projects),
                '4',
            ),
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
     * The band of open calls, capped at the configured number of cards.
     *
     * The rest of the calls sit behind the link to the calls area of the platform,
     * which is only offered when that area has an address configured and there is
     * in fact something the band is not showing.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the band.
     */
    private function render_calls(renderer_base $output): string {
        $limit = manaselab::get_frontpage_call_limit();
        $cards = array_map(self::build_call_card(...), array_slice($this->calls, 0, $limit));
        $more = count($this->calls) > $limit ? manaselab::get_navigation_url('calls') : null;

        return $this->render_band(
            $output,
            'calls',
            $cards,
            '3',
            $more === null ? '' : get_string('frontpage_calls_action', manaselab::COMPONENT),
            $more,
        );
    }

    /**
     * The card of one call.
     *
     * The two dates take a row of their own each. Only an open call carries the
     * action, which is then the only link of the card, so its accessible name has
     * to name the call it leads to.
     *
     * @param  call      $item The call.
     * @return card_call       Its card.
     */
    private static function build_call_card(call $item): card_call {
        $component = manaselab::COMPONENT;
        $isopen = $item->state === call::STATE_OPEN;
        $format = get_string('strftimedate');
        $name = $item->get_name();
        $meta = [];

        if ($item->opens !== null) {
            $meta[] = [
                'icon' => 'fa-solid fa-calendar-day',
                'text' => get_string('card_call_opens', $component, userdate($item->opens, $format)),
            ];
        }

        if ($item->closes !== null) {
            $meta[] = [
                'icon' => 'fa-solid fa-calendar-xmark',
                'text' => get_string('card_call_closes', $component, userdate($item->closes, $format)),
            ];
        }

        return new card_call(
            title: $name,
            state: status_pill::for_call_state($item->state),
            url: $item->get_url(),
            actionlabel: $isopen ? get_string('card_call_action', $component) : '',
            actionname: $isopen ? get_string('card_call_action_name', $component, $name) : '',
            imageurl: $item->get_image_url(),
            meta: $meta,
        );
    }

    /**
     * The card of one learning space.
     *
     * The number of units and the languages lead with an icon that says nothing on
     * its own, so each row carries its words: the unit count names what it counts,
     * and the languages take a hidden label, since a list of language names does
     * not say by itself what it is a list of. The languages lead with the globe of
     * the language menu, which is the mark the platform uses for a language.
     *
     * @param  space      $item The space.
     * @return card_space       Its card.
     */
    private static function build_space_card(space $item): card_space {
        $component = manaselab::COMPONENT;
        $name = $item->get_name();
        $meta = [];

        if ($item->units > 0) {
            $meta[] = [
                'icon' => 'fa-solid fa-layer-group',
                'text' => $item->units === 1
                    ? get_string('card_space_unit', $component)
                    : get_string('card_space_units', $component, $item->units),
            ];
        }

        $languages = $item->get_language_names();
        if ($languages !== []) {
            $meta[] = [
                'globe' => true,
                'label' => get_string('card_space_languages', $component),
                'text' => implode(' · ', $languages),
            ];
        }

        return new card_space(
            title: $name,
            summary: $item->get_summary(),
            url: $item->get_url(),
            actionlabel: get_string('card_space_action', $component),
            actionname: get_string('card_space_action_name', $component, $name),
            imageurl: $item->get_image_url(),
            meta: $meta,
        );
    }

    /**
     * The card of one project of the showcase.
     *
     * A button "Open the project" at the foot of the card opens the course that holds
     * the project, as on the space cards. A visitor who cannot enter
     * the course meets the usual login or enrolment page there. Stage and sector are
     * dropped when the site has not filled them in, rather than shown empty.
     *
     * @param  project      $item The project.
     * @return card_project       Its card.
     */
    private static function build_project_card(project $item): card_project {
        $component = manaselab::COMPONENT;

        return new card_project(
            title: $item->get_name(),
            need: $item->get_need(),
            stage: $item->stage === null ? null : status_pill::for_project_stage($item->stage),
            sector: $item->sector === null
                ? null
                : new taxonomy_tag(get_string("sector_{$item->sector}", $component), 'brand'),
            url: $item->get_url(),
            imageurl: $item->get_image_url(),
            actionlabel: get_string('card_project_action', $component),
            actionname: get_string('card_project_action_name', $component, $item->get_name()),
        );
    }

    /**
     * One band built from data, with its cards or with its empty state.
     *
     * @param  renderer_base $output      The renderer.
     * @param  string        $key         calls, spaces or projects.
     * @param  array         $cards       Cards of the band, empty until the data layer exists.
     * @param  string        $columns     Cards in one row, the modifier of the grid; past it the band is a slider.
     * @param  string        $actionlabel Label of the action of the band, already translated.
     * @param  url|null      $actionurl   Target of that action.
     * @return string                     HTML of the band.
     */
    private function render_band(
        renderer_base $output,
        string $key,
        array $cards,
        string $columns,
        string $actionlabel = '',
        ?url $actionurl = null,
    ): string {
        $component = manaselab::COMPONENT;

        if ($cards === []) {
            $content = $output->render(new empty_state(
                title: get_string("frontpage_{$key}_empty_title", $component),
                text: get_string("frontpage_{$key}_empty_text", $component),
                icon: self::EMPTY_ICONS[$key],
            ));
        } else {
            $items = array_map(static fn(renderable $card): string => $output->render($card), $cards);
            // A band that fits in one row keeps the grid; only the overflow earns the arrows.
            $content = count($items) > (int) $columns
                ? $output->render(new card_slider(
                    label: get_string("frontpage_{$key}_title", $component),
                    cards: $items,
                    columns: (int) $columns,
                ))
                : html_writer::div(implode('', $items), "manaselab-card-grid manaselab-card-grid--{$columns}");
        }

        return $output->render(new band(
            title: get_string("frontpage_{$key}_title", $component),
            content: $content,
            description: get_string("frontpage_{$key}_description", $component),
            actionlabel: $actionlabel,
            actionurl: $actionurl,
            id: "manaselab-{$key}",
        ));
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
