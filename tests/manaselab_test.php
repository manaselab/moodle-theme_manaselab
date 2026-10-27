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

use advanced_testcase;
use moodle_page;

/**
 * Unit tests for the helpers of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\manaselab::is_dashboard
 */
final class manaselab_test extends advanced_testcase {
    /**
     * A page of the given layout and type.
     *
     * @param  string      $layout   Page layout.
     * @param  string      $pagetype Page type.
     * @return moodle_page           The page.
     */
    private function page(string $layout, string $pagetype): moodle_page {
        $page = new moodle_page();
        $page->set_pagelayout($layout);
        $page->set_pagetype($pagetype);

        return $page;
    }

    /**
     * Only /my/ is the dashboard; Messages share its layout and are not.
     */
    public function test_only_the_dashboard_is_the_dashboard(): void {
        $this->assertTrue(manaselab::is_dashboard($this->page('mydashboard', 'my-index')));
        $this->assertFalse(manaselab::is_dashboard($this->page('mydashboard', 'message-index')));
        $this->assertFalse(manaselab::is_dashboard($this->page('mycourses', 'my-index')));
    }
}
