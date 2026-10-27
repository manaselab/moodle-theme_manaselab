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

namespace theme_manaselab;

use coding_exception;
use core\output\theme_config;
use core\url;
use moodle_page;
use theme_manaselab\models\call;
use theme_manaselab\models\project;
use theme_manaselab\models\space;

/**
 * Typed access to the settings of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manaselab {
    /** @var string Frankenstyle name of the theme, used as the settings component. */
    public const COMPONENT = 'theme_manaselab';

    /** @var string[] Areas of the platform the front page footer links to, in display order. */
    public const NAVIGATION_ITEMS = ['community', 'calls', 'training', 'booking'];

    /** @var string Erasmus+ CBHE grant agreement number of the project, shown in the footer. */
    public const EU_GRANT_NUMBER = '101236593';

    /** @var string Setting and file area of the theme that hold the European Union emblem. */
    public const EMBLEM_FILEAREA = 'euemblem';

    /** @var string Setting and file area of the theme that hold the logo of the front page footer. */
    public const FOOTER_LOGO_FILEAREA = 'footerlogo';

    /** @var string[] File areas the theme serves through pluginfile.php. */
    public const FILEAREAS = [self::EMBLEM_FILEAREA, self::FOOTER_LOGO_FILEAREA];

    /** @var string Address the institutional footer offers when the setting is left alone. */
    public const DEFAULT_CONTACT_EMAIL = 'elab@manas.edu.kg';

    /** @var int How many items one section of the dashboard shows at most. */
    public const DASHBOARD_LIMIT = 6;

    /** @var int How many rows a list of work of the dashboard shows at most. */
    public const DASHBOARD_ROWS = 10;

    /** @var string[] Social networks the front page footer can link to, in display order. */
    public const SOCIAL_NETWORKS = ['facebook', 'instagram', 'linkedin', 'youtube'];

    /** @var string[] Legal pages the front page footer links to, in display order. */
    public const LEGAL_LINKS = ['privacy', 'accessibility', 'contact'];

    /** @var string Setting that holds which states of a call the front page shows, and in which order. */
    public const SETTING_CALL_STATES = 'frontpage_call_states';

    /** @var string Setting that holds how many calls the front page shows. */
    public const SETTING_CALL_LIMIT = 'frontpage_call_limit';

    /** @var string Setting that holds how many learning spaces the front page shows. */
    public const SETTING_SPACE_LIMIT = 'frontpage_space_limit';

    /** @var string Setting that holds how many projects the showcase of the front page shows. */
    public const SETTING_PROJECT_LIMIT = 'frontpage_project_limit';

    /** @var string Setting that holds the booking activity of the laboratory the dashboard reads. */
    public const SETTING_BOOKING_CMID = 'dashboard_booking_cmid';

    /** @var string Page type of the dashboard, the only page the dashboard layout of the theme paints. */
    public const DASHBOARD_PAGETYPE = 'my-index';

    /**
     * Whether a page is the dashboard, and not just a page on the dashboard layout.
     *
     * The core puts more than one page on the `mydashboard` layout: message/index.php
     * does too. The dashboard of the theme belongs to /my/ only, so the layout alone
     * is not enough to tell.
     *
     * @param  moodle_page $page The page.
     * @return bool              True on the dashboard.
     */
    public static function is_dashboard(moodle_page $page): bool {
        return $page->pagelayout === 'mydashboard' && $page->pagetype === self::DASHBOARD_PAGETYPE;
    }

    /**
     * The configured target of one of the areas of the platform.
     *
     * @param  string $item One of self::NAVIGATION_ITEMS.
     * @return url|null     The target, or null when the item has no URL configured.
     * @throws coding_exception If the item is not a navigation item of the theme.
     */
    public static function get_navigation_url(string $item): ?url {
        if (!in_array($item, self::NAVIGATION_ITEMS, true)) {
            throw new coding_exception("Unknown Manas E-Lab navigation item: $item");
        }

        $value = trim((string) get_config(self::COMPONENT, "nav_{$item}_url"));

        return $value === '' ? null : new url($value);
    }

    /**
     * The address of the European Union emblem uploaded to the settings of the theme.
     *
     * The setting and the file area share the name, which is why it is passed twice.
     *
     * @param  theme_config $theme The theme in use, which is this theme or a child of it.
     * @return string|null         The address of the file, or null when none is uploaded.
     */
    public static function get_eu_emblem_url(theme_config $theme): ?string {
        return $theme->setting_file_url(self::EMBLEM_FILEAREA, self::EMBLEM_FILEAREA);
    }

    /**
     * The address of the logo uploaded for the front page footer.
     *
     * @param  theme_config $theme The theme in use, which is this theme or a child of it.
     * @return string|null         The address of the file, or null when none is uploaded.
     */
    public static function get_footer_logo_url(theme_config $theme): ?string {
        return $theme->setting_file_url(self::FOOTER_LOGO_FILEAREA, self::FOOTER_LOGO_FILEAREA);
    }

    /**
     * The social networks of the project that have an address configured.
     *
     * @return array[] One entry per configured network, with its label and its address.
     */
    public static function get_social_links(): array {
        $links = [];
        foreach (self::SOCIAL_NETWORKS as $network) {
            $value = trim((string) get_config(self::COMPONENT, "social_{$network}_url"));
            if ($value === '') {
                continue;
            }
            $links[] = [
                'label' => get_string("social_{$network}", self::COMPONENT),
                'url' => (new url($value))->out(false),
            ];
        }

        return $links;
    }

    /**
     * The areas of the platform the front page footer links to.
     *
     * The header is built with the custom menu of the site, so these addresses are
     * the only ones the theme keeps. Signing in closes the list, since a member has
     * no use for a link to the sign-in form.
     *
     * @return array[] One entry per configured area, with its label and its address.
     */
    public static function get_platform_links(): array {
        $links = [];
        foreach (self::NAVIGATION_ITEMS as $item) {
            $target = self::get_navigation_url($item);
            if ($target === null) {
                continue;
            }
            $links[] = [
                'label' => get_string("nav_{$item}", self::COMPONENT),
                'url' => $target->out(false),
            ];
        }

        if (!isloggedin() || isguestuser()) {
            $links[] = [
                'label' => get_string('login'),
                'url' => (new url('/login/index.php'))->out(false),
            ];
        }

        return $links;
    }

    /**
     * The legal pages the front page footer links to.
     *
     * Contact falls back to the address of the institutional footer, so a site with no
     * contact page still offers a way to write.
     *
     * @return array[] One entry per configured page, with its label and its address.
     */
    public static function get_legal_links(): array {
        $links = [];
        foreach (self::LEGAL_LINKS as $page) {
            $value = trim((string) get_config(self::COMPONENT, "{$page}_url"));
            if ($value === '') {
                if ($page !== 'contact' || self::get_contact_email() === '') {
                    continue;
                }
                $value = 'mailto:' . self::get_contact_email();
            } else {
                $value = (new url($value))->out(false);
            }
            $links[] = [
                'label' => get_string("footer_{$page}", self::COMPONENT),
                'url' => $value,
            ];
        }

        return $links;
    }

    /**
     * The states of a call the front page shows, in the order it groups them by.
     *
     * A state the vocabulary does not know is dropped rather than trusted, so a
     * typo in the setting narrows the band instead of breaking it.
     *
     * @return string[] The configured states, or the default three when none survives.
     */
    public static function get_frontpage_call_states(): array {
        $states = [];
        foreach (explode(',', (string) get_config(self::COMPONENT, self::SETTING_CALL_STATES)) as $state) {
            $state = trim($state);
            if (in_array($state, call::STATES, true) && !in_array($state, $states, true)) {
                $states[] = $state;
            }
        }

        return $states === [] ? call::PUBLIC_STATES : $states;
    }

    /**
     * How many calls the front page shows before it offers the link to the rest.
     *
     * @return int The configured number, or the default when it is not a positive number.
     */
    public static function get_frontpage_call_limit(): int {
        $limit = (int) get_config(self::COMPONENT, self::SETTING_CALL_LIMIT);

        return $limit > 0 ? $limit : call::DEFAULT_LIMIT;
    }

    /**
     * How many learning spaces the front page shows.
     *
     * @return int The configured number, or the default when it is not a positive number.
     */
    public static function get_frontpage_space_limit(): int {
        $limit = (int) get_config(self::COMPONENT, self::SETTING_SPACE_LIMIT);

        return $limit > 0 ? $limit : space::DEFAULT_LIMIT;
    }

    /**
     * How many projects the showcase of the front page shows.
     *
     * @return int The configured number, or the default when it is not a positive number.
     */
    public static function get_frontpage_project_limit(): int {
        $limit = (int) get_config(self::COMPONENT, self::SETTING_PROJECT_LIMIT);

        return $limit > 0 ? $limit : project::DEFAULT_LIMIT;
    }

    /**
     * The booking activity of the laboratory the dashboard reads its bookings from.
     *
     * @return int|null The course module identifier, or null when the site has not set it.
     */
    public static function get_dashboard_booking_cmid(): ?int {
        $cmid = (int) get_config(self::COMPONENT, self::SETTING_BOOKING_CMID);

        return $cmid > 0 ? $cmid : null;
    }

    /**
     * The address the institutional footer offers to write to.
     *
     * @return string The configured address, or the empty string when it has been cleared.
     */
    public static function get_contact_email(): string {
        $value = get_config(self::COMPONENT, 'contact_email');

        return $value === false ? self::DEFAULT_CONTACT_EMAIL : trim((string) $value);
    }
}
