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

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs(
        'themesettingmanaselab',
        get_string('configtitle', 'theme_manaselab')
    );

    // Navigation: the target of each item of the platform header. An item
    // without a URL is not shown, so the header can be built up bit by bit.
    $page = new admin_settingpage('theme_manaselab_navigation', get_string('navigationsettings', 'theme_manaselab'));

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

    $settings->add($page);
}
