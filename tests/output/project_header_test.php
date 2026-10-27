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
use core\context\course as context_course;
use core\url;
use moodle_page;
use stdClass;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\project;
use theme_manaselab\output\components\project_header;
use theme_manaselab\output\components\status_pill;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the header of a project space.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\components\project_header
 * @covers     \theme_manaselab\output\core_renderer::full_header
 * @covers     \theme_manaselab\output\core_renderer::context_header
 * @covers     \theme_manaselab\output\core_renderer::project_header
 */
final class project_header_test extends advanced_testcase {
    use fields_fixture;

    /**
     * Starts every test with an empty request and an empty cache.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->manaselab_reset();
    }

    /**
     * Leaves nothing of this test behind for the next one.
     */
    protected function tearDown(): void {
        $this->manaselab_reset();
        parent::tearDown();
    }

    /**
     * Creates one course of the given space type.
     *
     * @param  string   $type   One of the options of the space type field.
     * @param  array    $fields Further custom field values, by short name.
     * @return stdClass         The course.
     */
    private function create_space(string $type, array $fields = []): stdClass {
        $record = [
            'fullname' => 'Cold chain',
            'enablecompletion' => 1,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(course_fields::TYPES, $type),
        ];
        foreach ($fields as $shortname => $value) {
            $record['customfield_' . $shortname] = $value;
        }

        return $this->getDataGenerator()->create_course($record);
    }

    /**
     * The renderer of the theme on the page of one course.
     *
     * A fresh page is built for every call and made the global one, because the
     * navigation the page header builds reads the global page, so each test reads
     * the header of the course it set up.
     *
     * @param  stdClass      $course The course.
     * @param  string        $layout Page layout of the page.
     * @return core_renderer         The renderer under test.
     */
    private function get_renderer(stdClass $course, string $layout = 'course'): core_renderer {
        $page = new moodle_page();
        $page->set_course($course);
        $page->set_context(context_course::instance($course->id));
        $page->set_pagelayout($layout);
        $page->set_url('/course/view.php', ['id' => $course->id]);
        $page->set_heading($course->fullname);
        $GLOBALS['PAGE'] = $page;

        return new core_renderer($page, RENDERER_TARGET_GENERAL);
    }

    /**
     * Without anything read, the header says so instead of leaving holes.
     */
    public function test_an_empty_project_says_what_is_missing(): void {
        global $PAGE;

        $header = new project_header(title: 'Cold chain', team: []);
        $data = $header->export_for_template($PAGE->get_renderer('core'));

        $this->assertFalse($data['hasstage']);
        $this->assertFalse($data['hassector']);
        $this->assertFalse($data['hasmentors']);
        $this->assertTrue($data['showteam']);
        $this->assertFalse($data['hasteam']);
        $this->assertFalse($data['showprogress']);
        $this->assertFalse($data['shownextstep']);
    }

    /**
     * The team stays out for a reader who may not list participants.
     */
    public function test_the_team_is_left_out_when_it_cannot_be_listed(): void {
        global $PAGE;

        $header = new project_header(title: 'Cold chain', team: null);
        $data = $header->export_for_template($PAGE->get_renderer('core'));

        $this->assertFalse($data['showteam']);
    }

    /**
     * Progress only shows to whoever follows the itinerary of a tracked course.
     */
    public function test_progress_needs_a_reader_who_follows_the_itinerary(): void {
        global $PAGE;
        $output = $PAGE->get_renderer('core');

        $untracked = (new project_header(title: 'Cold chain', tracked: false, progress: 40))->export_for_template($output);
        $tracked = (new project_header(title: 'Cold chain', tracked: true, progress: 40))->export_for_template($output);
        $nocompletion = (new project_header(title: 'Cold chain', tracked: true))->export_for_template($output);

        $this->assertFalse($untracked['showprogress']);
        $this->assertTrue($tracked['showprogress']);
        $this->assertSame(40, $tracked['progress']);
        $this->assertTrue($tracked['shownextstep']);
        $this->assertFalse($tracked['hasnextstep']);
        $this->assertFalse($nocompletion['showprogress']);
    }

    /**
     * The stage and the sector arrive rendered.
     */
    public function test_the_stage_is_rendered_as_a_pill(): void {
        global $PAGE;

        $header = new project_header(title: 'Cold chain', stage: status_pill::for_project_stage('stage2_validation'));
        $data = $header->export_for_template($PAGE->get_renderer('core'));

        $this->assertTrue($data['hasstage']);
        $this->assertStringContainsString(
            get_string('state_project_stage2_validation', 'theme_manaselab'),
            $data['stage'],
        );
    }

    /**
     * A project course opens with the header, which carries the only h1 of the page.
     */
    public function test_a_project_course_gets_the_header_and_one_heading(): void {
        $this->create_manaselab_fields();
        $course = $this->create_space(course_fields::TYPE_PROJECT, [
            course_fields::PROJECT_STAGE => $this->manaselab_option(project::STAGES, 'stage3_mvp'),
            course_fields::PROJECT_SECTOR => $this->manaselab_option(project::SECTORS, 'agrifood'),
        ]);
        $member = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($member->id, $course->id, 'student');
        $this->setUser($member);
        $this->manaselab_reset();

        $html = $this->get_renderer($course)->full_header();

        $this->assertStringContainsString('manaselab-projhead', $html);
        $this->assertStringContainsString(get_string('state_project_stage3_mvp', 'theme_manaselab'), $html);
        $this->assertStringContainsString(get_string('sector_agrifood', 'theme_manaselab'), $html);
        $this->assertStringContainsString(get_string('projectheader_mentors_empty', 'theme_manaselab'), $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('manaselab-projhead__title">Cold chain</h1>', $html);
    }

    /**
     * Every activity page of a project carries the header too.
     */
    public function test_an_activity_page_of_a_project_gets_the_header(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $course = $this->create_space(course_fields::TYPE_PROJECT);

        $html = $this->get_renderer($course, 'incourse')->full_header();

        $this->assertStringContainsString('manaselab-projhead', $html);
        $this->assertStringContainsString(get_string('projectheader_stage_empty', 'theme_manaselab'), $html);
    }

    /**
     * Any other kind of course keeps the header of the core and nothing else.
     */
    public function test_other_courses_keep_the_header_of_the_core(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $training = $this->create_space(course_fields::TYPE_TRAINING);
        $plain = $this->getDataGenerator()->create_course(['fullname' => 'Plain']);

        foreach ([$training, $plain] as $course) {
            $html = $this->get_renderer($course)->full_header();

            $this->assertStringNotContainsString('manaselab-projhead', $html);
            $this->assertSame(1, substr_count($html, '<h1'));
        }
    }

    /**
     * A project read on a layout that is not a page of the course gets no header.
     */
    public function test_other_layouts_of_a_project_get_no_header(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $course = $this->create_space(course_fields::TYPE_PROJECT);

        $html = $this->get_renderer($course, 'admin')->full_header();

        $this->assertStringNotContainsString('manaselab-projhead', $html);
    }

    /**
     * The button to edit the project is exported only when there is a form to go to.
     */
    public function test_the_edit_button_needs_an_address(): void {
        global $PAGE;
        $output = $PAGE->get_renderer('core');
        $url = new url('/local/manaselabproject/edit.php', ['courseid' => 2]);

        $without = (new project_header(title: 'Cold chain'))->export_for_template($output);
        $with = (new project_header(title: 'Cold chain', editurl: $url))->export_for_template($output);

        $this->assertNull($without['editurl']);
        $this->assertSame($url->out(false), $with['editurl']);
    }

    /**
     * Only whoever may edit the profile of the project gets the button, and it opens the form of that course.
     */
    public function test_only_the_lead_gets_the_edit_button(): void {
        if (!get_capability_info('local/manaselabproject:editproject')) {
            $this->markTestSkipped('local_manaselabproject is not installed.');
        }

        $this->create_manaselab_fields();
        $course = $this->create_space(course_fields::TYPE_PROJECT);
        $member = $this->getDataGenerator()->create_user();
        $lead = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($member->id, $course->id, 'student');
        $this->getDataGenerator()->enrol_user($lead->id, $course->id, 'student');
        $leadrole = $this->getDataGenerator()->create_role(['shortname' => 'projectlead']);
        $context = context_course::instance($course->id);
        assign_capability('local/manaselabproject:editproject', CAP_ALLOW, $leadrole, $context->id);
        role_assign($leadrole, $lead->id, $context->id);
        $label = get_string('projectheader_edit', 'theme_manaselab');

        $this->setUser($member);
        $this->manaselab_reset();
        $this->assertStringNotContainsString($label, $this->get_renderer($course)->full_header());

        $this->setUser($lead);
        $this->manaselab_reset();
        $html = $this->get_renderer($course)->full_header();
        $this->assertStringContainsString($label, $html);
        $this->assertStringContainsString('/local/manaselabproject/edit.php?courseid=' . $course->id, $html);
    }
}
