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

use advanced_testcase;
use coding_exception;
use core\context\system as context_system;
use core\output\renderer_base;
use ReflectionMethod;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\enrolment;
use theme_manaselab\models\project;
use theme_manaselab\models\variant;
use theme_manaselab\output\components\taxonomy_tag;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the dashboard of the platform.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\dashboard_view
 * @covers     \theme_manaselab\output\frontpage_view
 */
final class dashboard_view_test extends advanced_testcase {
    use fields_fixture;

    /**
     * Puts the page in a state where a renderable can be built.
     */
    protected function setUp(): void {
        global $PAGE;

        parent::setUp();
        $this->resetAfterTest();
        $this->manaselab_reset();
        $PAGE->set_context(context_system::instance());
        $PAGE->set_url('/my/');
    }

    /**
     * Leaves nothing of this test behind for the next one.
     */
    protected function tearDown(): void {
        $this->manaselab_reset();
        parent::tearDown();
    }

    /**
     * Every variant the resolver can answer with builds a page.
     */
    public function test_every_variant_builds_a_page(): void {
        global $PAGE;

        foreach (variant::VARIANTS as $name) {
            $view = new dashboard_view(variant: $name);

            $this->assertSame(
                'theme_manaselab/dashboard',
                $view->get_template_name($PAGE->get_renderer('core')),
            );
        }
    }

    /**
     * A variant the dashboard has no sections for is a coding error, not an empty page.
     */
    public function test_an_unknown_variant_is_rejected(): void {
        $this->expectException(coding_exception::class);
        new dashboard_view(variant: 'superuser');
    }

    /**
     * The sector tag of a card names a known sector and drops an unknown one.
     *
     * An option the site added to the field on its own used to reach the card as
     * the placeholder of a string that does not exist, [[sector_spacetech]].
     */
    public function test_the_sector_tag_drops_an_unknown_sector(): void {
        $sectors = [...project::SECTORS, 'spacetech'];
        $this->create_manaselab_fields($sectors);
        $user = $this->getDataGenerator()->create_user();
        foreach (['Cold chain' => 'agrifood', 'Cubesat' => 'spacetech'] as $name => $sector) {
            $course = $this->getDataGenerator()->create_course([
                'fullname' => $name,
                'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                    course_fields::TYPES,
                    course_fields::TYPE_PROJECT,
                ),
                'customfield_' . course_fields::PROJECT_SECTOR => $this->manaselab_option($sectors, $sector),
            ]);
            $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        }
        $this->manaselab_reset();

        [$known, $unknown] = enrolment::find((int) $user->id);
        $method = new ReflectionMethod(dashboard_view::class, 'build_sector_tag');

        $tag = $method->invoke(null, $known);
        $this->assertInstanceOf(taxonomy_tag::class, $tag);
        $this->assertSame(
            get_string('sector_agrifood', 'theme_manaselab'),
            $tag->export_for_template($this->get_output())['label'],
        );
        $this->assertNull($method->invoke(null, $unknown));
    }

    /**
     * The renderer the tests export with.
     *
     * @return renderer_base The core renderer of the page.
     */
    private function get_output(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * The front page names its own template and its three block regions.
     */
    public function test_the_front_page_names_its_template_and_its_regions(): void {
        global $PAGE;

        $view = new frontpage_view();

        $this->assertSame('theme_manaselab/frontpage', $view->get_template_name($PAGE->get_renderer('core')));
        $this->assertSame('manaselab-hero', frontpage_view::REGION_HERO);
        $this->assertSame('manaselab-about', frontpage_view::REGION_ABOUT);
        $this->assertSame('manaselab-news', frontpage_view::REGION_NEWS);
    }

    /**
     * Every region the front page declares has a name in the language files.
     */
    public function test_every_region_of_the_front_page_has_a_name(): void {
        $regions = [frontpage_view::REGION_HERO, frontpage_view::REGION_ABOUT, frontpage_view::REGION_NEWS];

        foreach ($regions as $region) {
            $this->assertTrue(
                get_string_manager()->string_exists("region-$region", 'theme_manaselab'),
                "The region $region has no name in the language files"
            );
        }
    }
}
