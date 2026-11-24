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
 * Upgrade steps of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrades the theme.
 *
 * @param  int  $oldversion Version installed before the upgrade.
 * @return bool             Always true.
 */
function xmldb_theme_manaselab_upgrade($oldversion) {
    if ($oldversion < 2026112400) {
        // The dashboard reads the bookings from local_tipbooking, which needs no setting.
        unset_config('dashboard_booking_cmid', 'theme_manaselab');

        // The navigation item of the bookings moves from the booking activity to the showcase
        // of spaces. A value that points elsewhere was chosen by the site and is kept.
        $navigation = (string) get_config('theme_manaselab', 'nav_booking_url');
        if (strpos($navigation, '/mod/booking/') !== false) {
            set_config('nav_booking_url', '/local/tipbooking/index.php', 'theme_manaselab');
        }

        upgrade_plugin_savepoint(true, 2026112400, 'theme', 'manaselab');
    }

    return true;
}
