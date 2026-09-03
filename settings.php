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

/**
 * Settings of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use theme_manaselab\manaselab;
use theme_manaselab\models\call;
use theme_manaselab\models\project;
use theme_manaselab\models\space;

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs(
        'themesettingmanaselab',
        get_string('configtitle', 'theme_manaselab')
    );

    // Public front page: what the bands built from course data show.
    $page = new admin_settingpage('theme_manaselab_frontpage', get_string('frontpagesettings', 'theme_manaselab'));

    $setting = new admin_setting_configtext(
        'theme_manaselab/' . manaselab::SETTING_CALL_STATES,
        get_string(manaselab::SETTING_CALL_STATES, 'theme_manaselab'),
        get_string(manaselab::SETTING_CALL_STATES . '_desc', 'theme_manaselab', implode(', ', call::STATES)),
        implode(',', call::PUBLIC_STATES),
        PARAM_TEXT
    );
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_manaselab/' . manaselab::SETTING_CALL_LIMIT,
        get_string(manaselab::SETTING_CALL_LIMIT, 'theme_manaselab'),
        get_string(manaselab::SETTING_CALL_LIMIT . '_desc', 'theme_manaselab'),
        call::DEFAULT_LIMIT,
        PARAM_INT
    );
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_manaselab/' . manaselab::SETTING_SPACE_LIMIT,
        get_string(manaselab::SETTING_SPACE_LIMIT, 'theme_manaselab'),
        get_string(manaselab::SETTING_SPACE_LIMIT . '_desc', 'theme_manaselab'),
        space::DEFAULT_LIMIT,
        PARAM_INT
    );
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_manaselab/' . manaselab::SETTING_PROJECT_LIMIT,
        get_string(manaselab::SETTING_PROJECT_LIMIT, 'theme_manaselab'),
        get_string(manaselab::SETTING_PROJECT_LIMIT . '_desc', 'theme_manaselab'),
        project::DEFAULT_LIMIT,
        PARAM_INT
    );
    $page->add($setting);

    $settings->add($page);

    // Dashboard: what the personal area reads that the theme cannot derive on its own.
    $page = new admin_settingpage('theme_manaselab_dashboard', get_string('dashboardsettings', 'theme_manaselab'));

    $setting = new admin_setting_configtext(
        'theme_manaselab/' . manaselab::SETTING_BOOKING_CMID,
        get_string('dashboard_booking_cmid', 'theme_manaselab'),
        get_string('dashboard_booking_cmid_desc', 'theme_manaselab'),
        0,
        PARAM_INT
    );
    $page->add($setting);

    $settings->add($page);

    // Institutional footer: what every page of the site shows below the content.
    $page = new admin_settingpage('theme_manaselab_footer', get_string('footersettings', 'theme_manaselab'));

    $setting = new admin_setting_configstoredfile(
        'theme_manaselab/euemblem',
        get_string('euemblem', 'theme_manaselab'),
        get_string('euemblem_desc', 'theme_manaselab'),
        manaselab::EMBLEM_FILEAREA,
        0,
        ['maxfiles' => 1, 'accepted_types' => ['web_image']]
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_manaselab/contact_email',
        get_string('contact_email', 'theme_manaselab'),
        get_string('contact_email_desc', 'theme_manaselab'),
        manaselab::DEFAULT_CONTACT_EMAIL,
        PARAM_EMAIL
    );
    $page->add($setting);

    $settings->add($page);

    // Front page footer: the extra parts the public front page adds to the
    // institutional footer. Every one of them is hidden while it is empty.
    $page = new admin_settingpage(
        'theme_manaselab_frontpagefooter',
        get_string('frontpagefootersettings', 'theme_manaselab')
    );

    $setting = new admin_setting_configstoredfile(
        'theme_manaselab/footerlogo',
        get_string('footerlogo', 'theme_manaselab'),
        get_string('footerlogo_desc', 'theme_manaselab'),
        manaselab::FOOTER_LOGO_FILEAREA,
        0,
        ['maxfiles' => 1, 'accepted_types' => ['web_image']]
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    foreach (manaselab::SOCIAL_NETWORKS as $network) {
        $label = get_string('social_' . $network, 'theme_manaselab');
        $setting = new admin_setting_configtext(
            'theme_manaselab/social_' . $network . '_url',
            $label,
            get_string('social_url_desc', 'theme_manaselab', $label),
            '',
            PARAM_URL
        );
        $page->add($setting);
    }

    // The Platform column of the front page footer. The header itself is built
    // with the custom menu of the site, not by the theme, so these four
    // addresses are only read by the footer.
    foreach (manaselab::NAVIGATION_ITEMS as $item) {
        $setting = new admin_setting_configtext(
            'theme_manaselab/nav_' . $item . '_url',
            get_string('nav_' . $item . '_url', 'theme_manaselab'),
            get_string('nav_' . $item . '_url_desc', 'theme_manaselab'),
            '',
            PARAM_URL
        );
        $page->add($setting);
    }

    foreach (manaselab::LEGAL_LINKS as $legal) {
        $setting = new admin_setting_configtext(
            'theme_manaselab/' . $legal . '_url',
            get_string($legal . '_url', 'theme_manaselab'),
            get_string($legal . '_url_desc', 'theme_manaselab'),
            '',
            PARAM_URL
        );
        $page->add($setting);
    }

    $settings->add($page);
}
