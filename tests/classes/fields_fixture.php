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

namespace theme_manaselab\tests;

use theme_manaselab\models\call;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\enrolment;
use theme_manaselab\models\project;
use theme_manaselab\models\roles;

/**
 * The course custom fields of the platform, for the tests that read them.
 *
 * The site creates these fields by configuration, not the theme, so every test
 * that exercises a band has to create them first. A select field stores the
 * position of the option within the list of the field, and the list the core
 * builds opens with an empty entry, so the first option of a field is 1.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait fields_fixture {
    /**
     * Creates the eight course custom fields the platform reads.
     *
     * The sectors can be widened to stand for a site that added an option of its
     * own to the field, which the theme has no word for.
     *
     * @param  string[] $sectors Options of the sector field, in order.
     * @return void
     */
    protected function create_manaselab_fields(array $sectors = project::SECTORS): void {
        $generator = $this->getDataGenerator();
        $categoryid = $generator->create_custom_field_category([
            'name' => 'Manas E-Lab',
            'component' => 'core_course',
            'area' => 'course',
            'itemid' => 0,
        ])->get('id');

        $selects = [
            course_fields::SPACE_TYPE => course_fields::TYPES,
            course_fields::CALL_STATUS => call::STATES,
            course_fields::PROJECT_STAGE => project::STAGES,
            course_fields::PROJECT_SECTOR => $sectors,
        ];
        foreach ($selects as $shortname => $options) {
            $generator->create_custom_field([
                'categoryid' => $categoryid,
                'name' => $shortname,
                'shortname' => $shortname,
                'type' => 'select',
                'configdata' => ['options' => implode("\n", $options)],
            ]);
        }

        foreach ([course_fields::CALL_OPENS, course_fields::CALL_CLOSES] as $shortname) {
            $generator->create_custom_field([
                'categoryid' => $categoryid,
                'name' => $shortname,
                'shortname' => $shortname,
                'type' => 'date',
            ]);
        }

        foreach ([course_fields::SPACE_LANGS, course_fields::PROJECT_NEED] as $shortname) {
            $generator->create_custom_field([
                'categoryid' => $categoryid,
                'name' => $shortname,
                'shortname' => $shortname,
                'type' => 'text',
            ]);
        }

        $this->manaselab_reset();
    }

    /**
     * The value a select field stores for one of its options.
     *
     * @param  string[] $options The options of the field, in the order they were created.
     * @param  string   $option  The option to look up.
     * @return int               The position the field stores.
     */
    protected function manaselab_option(array $options, string $option): int {
        return (int) array_search($option, $options, true) + 1;
    }

    /**
     * Reads the rest of the test as somebody with no account.
     *
     * The bands of the front page are public, and PHPUnit does not give the
     * not-logged-in user the role the site gives it, so a test that reads a band
     * as that user gets nothing back and passes for the wrong reason. The guest
     * is the closest reader PHPUnit offers to a visitor of the real site.
     *
     * @return void
     */
    protected function manaselab_read_as_visitor(): void {
        $this->setGuestUser();
        $this->manaselab_reset();
    }

    /**
     * Forgets everything the models keep between requests.
     *
     * @return void
     */
    protected function manaselab_reset(): void {
        course_fields::reset_caches();
        course_fields::purge_cache();
        enrolment::reset_caches();
        roles::reset_caches();
    }
}
