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
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\url;
use theme_manaselab\manaselab;
use theme_manaselab\output\components\footer_institutional;
use theme_manaselab\output\components\language_menu;
use theme_manaselab\output\components\login_context;

/**
 * The sign-in page of the theme: slim header, form, context panel and footer.
 *
 * The layout file only collects what needs the page ($PAGE) and hands it over;
 * everything the template needs is built here.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class login_view implements named_templatable, renderable, templatable {
    /** @var int Height in pixels the compact logo of the site is asked for. */
    private const LOGO_MAX_HEIGHT = 60;

    /**
     * @var array<string, string> Page types that open the card with a title of the theme.
     *
     * The sign-in page is not one of them: the core already titles it with
     * "Log in to <site>", a string its language packs translate. Sign-up and
     * password recovery are titled by the theme, because the core gives the first
     * a bare "New account" and the second no title at all.
     */
    private const INTROS = [
        login_context::PAGE_SIGNUP => 'signup',
        login_context::PAGE_FORGOT => 'forgot',
    ];

    /**
     * Constructor.
     *
     * @param string $pagetype       Page type of the page being rendered, which picks the context panel.
     * @param string $bodyattributes Attributes of the body element, already built by the renderer.
     */
    public function __construct(
        /** @var string Page type of the page being rendered, which picks the context panel. */
        private readonly string $pagetype,
        /** @var string Attributes of the body element, already built by the renderer. */
        private readonly string $bodyattributes = '',
    ) {
    }

    /**
     * Name of the template that renders the page.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/login';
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
        $logourl = $output->get_compact_logo_url(null, self::LOGO_MAX_HEIGHT);
        $intro = self::INTROS[$this->pagetype] ?? null;

        return [
            'hasintro' => $intro !== null,
            'introtitle' => $intro === null ? '' : get_string("login_intro_{$intro}_title", manaselab::COMPONENT),
            'introtext' => $intro === null ? '' : get_string("login_intro_{$intro}_text", manaselab::COMPONENT),
            // The renderer itself, so the template can print main_content and the standard slots.
            'output' => $output,
            'bodyattributes' => $this->bodyattributes,
            // The template prints it as the text alternative of the logo and as the brand,
            // so it arrives unescaped and the template escapes it exactly once.
            'sitename' => format_string(
                $SITE->fullname,
                true,
                ['context' => context_course::instance(SITEID), 'escape' => false],
            ),
            'homeurl' => (new url('/'))->out(false),
            'haslogo' => $logourl !== false,
            'logourl' => $logourl === false ? '' : $logourl->out(false),
            'backlabel' => get_string('login_backtosite', manaselab::COMPONENT),
            'langmenu' => $output->render(new language_menu($page)),
            'logincontext' => $this->render_context_panel($output),
            // The sign-in layout is the one Boost layout that does not print
            // standard_after_main_region_html, so the footer is included here.
            'footer' => $output->render(new footer_institutional(
                variant: footer_institutional::VARIANT_COMPACT,
                emblemurl: manaselab::get_eu_emblem_url($page->theme),
                contactemail: manaselab::get_contact_email(),
            )),
        ];
    }

    /**
     * The context panel of this page, or nothing when the page has none.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the panel, empty for a page outside login_context::PAGES.
     */
    private function render_context_panel(renderer_base $output): string {
        if (!login_context::is_supported($this->pagetype)) {
            return '';
        }

        return $output->render(new login_context($this->pagetype, self::signup_is_available()));
    }

    /**
     * Whether the site accepts self registration right now.
     *
     * The core helper answers with the authentication plugin itself, or false.
     *
     * @return bool True when a visitor can create an account.
     */
    private static function signup_is_available(): bool {
        global $CFG;

        require_once($CFG->libdir . '/authlib.php');

        return signup_is_enabled() !== false;
    }
}
