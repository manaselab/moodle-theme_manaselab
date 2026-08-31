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

use core\url;
use theme_boost\output\core_renderer as boost_core_renderer;
use theme_manaselab\manaselab;
use theme_manaselab\output\components\footer_institutional;

/**
 * Core renderer of the Manas E-Lab theme.
 *
 * Extends the Boost renderer so that the five methods Boost overrides keep
 * working in the child theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends boost_core_renderer {
    /**
     * Adds the Create account button of the header to the navbar plugin slot.
     *
     * @return string HTML for the navbar.
     */
    public function navbar_plugin_output() {
        global $CFG;

        $output = parent::navbar_plugin_output();

        if (isloggedin() && !isguestuser()) {
            return $output;
        }

        require_once($CFG->libdir . '/authlib.php');
        if (!signup_is_enabled()) {
            return $output;
        }

        return $output . $this->render_from_template('theme_manaselab/components/navbar_signup', [
            'url' => (new url('/login/signup.php'))->out(false),
        ]);
    }

    /**
     * Adds the institutional footer below the page, where the funding body requires it.
     *
     * Boost prints this slot outside #page in the drawers, columns1 and columns2
     * layouts, which covers every navigation page. The sign-in layout of the
     * theme includes the footer itself; embedded, secure and maintenance pages
     * are not navigation pages and do not print this slot at all.
     *
     * The front page gets the full variant, every other page the compact one.
     *
     * @return string HTML of the standard slot plus the footer.
     */
    public function standard_after_main_region_html() {
        global $SITE;

        $output = parent::standard_after_main_region_html();
        $isfrontpage = $this->page->pagelayout === 'frontpage';

        $footer = new footer_institutional(
            variant: $isfrontpage ? footer_institutional::VARIANT_FULL : footer_institutional::VARIANT_COMPACT,
            emblemurl: manaselab::get_eu_emblem_url($this->page->theme),
            contactemail: manaselab::get_contact_email(),
            logourl: $isfrontpage ? manaselab::get_footer_logo_url($this->page->theme) : null,
            logoalt: $isfrontpage ? format_string($SITE->fullname) : '',
            tagline: $isfrontpage ? get_string('footer_tagline', manaselab::COMPONENT) : '',
            sociallinks: $isfrontpage ? manaselab::get_social_links() : [],
            platformlinks: $isfrontpage ? manaselab::get_platform_links() : [],
            legallinks: $isfrontpage ? manaselab::get_legal_links() : [],
        );

        return $output . $this->render($footer);
    }
}
