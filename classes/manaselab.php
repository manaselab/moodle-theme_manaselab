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
use core\url;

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

    /** @var string[] Navigation items the theme adds to the primary navigation, in display order. */
    public const NAVIGATION_ITEMS = ['community', 'calls', 'training', 'booking'];

    /**
     * The configured target of one of the navigation items.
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
}
