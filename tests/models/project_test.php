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

namespace theme_manaselab\models;

use advanced_testcase;
use theme_manaselab\tests\fields_fixture;

/**
 * Unit tests for the projects of the public showcase.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\models\project
 */
final class project_test extends advanced_testcase {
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
     * Creates one course classified as a project of the showcase.
     *
     * @param  string      $fullname Name of the course.
     * @param  string|null $stage    Key of the stage, or null to leave it empty.
     * @param  string|null $sector   Key of the sector, or null to leave it empty.
     * @param  string      $need     What the team is looking for.
     * @return int                   Identifier of the course.
     */
    private function create_project(
        string $fullname,
        ?string $stage = null,
        ?string $sector = null,
        string $need = '',
    ): int {
        $record = [
            'fullname' => $fullname,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
        ];
        if ($stage !== null) {
            $record['customfield_' . course_fields::PROJECT_STAGE] = $this->manaselab_option(project::STAGES, $stage);
        }
        if ($sector !== null) {
            $record['customfield_' . course_fields::PROJECT_SECTOR] = $this->manaselab_option(
                project::SECTORS,
                $sector,
            );
        }
        if ($need !== '') {
            $record['customfield_' . course_fields::PROJECT_NEED] = $need;
        }

        return (int) $this->getDataGenerator()->create_course($record)->id;
    }

    /**
     * Without the custom fields the showcase is empty instead of broken.
     */
    public function test_a_site_without_the_fields_publishes_nothing(): void {
        $this->getDataGenerator()->create_course(['fullname' => 'Something']);
        $this->manaselab_read_as_visitor();

        $this->assertSame([], project::find_published());
    }

    /**
     * The projects come back in alphabetical order and cut at the limit.
     */
    public function test_the_projects_are_ordered_and_cut(): void {
        $this->create_manaselab_fields();
        $this->create_project('Cold chain');
        $this->create_project('Analytics for farms');
        $this->create_project('Bee counter');
        $this->manaselab_read_as_visitor();

        $projects = project::find_published(2);

        $this->assertSame(
            ['Analytics for farms', 'Bee counter'],
            array_map(static fn(project $item): string => $item->get_name(), $projects),
        );
    }

    /**
     * A project carries the stage and the sector the site gave it.
     */
    public function test_a_project_carries_its_stage_and_its_sector(): void {
        $this->create_manaselab_fields();
        $this->create_project('Cold chain', 'stage3_mvp', 'agrifood', 'Looking for a technical partner.');
        $this->manaselab_read_as_visitor();

        $projects = project::find_published();

        $this->assertSame('stage3_mvp', $projects[0]->stage);
        $this->assertSame('agrifood', $projects[0]->sector);
        $this->assertSame('Looking for a technical partner.', $projects[0]->get_need());
    }

    /**
     * A project with nothing filled in is still shown, without those parts.
     */
    public function test_a_project_with_no_stage_and_no_sector_is_still_shown(): void {
        $this->create_manaselab_fields();
        $this->create_project('Cold chain');
        $this->manaselab_read_as_visitor();

        $projects = project::find_published();

        $this->assertCount(1, $projects);
        $this->assertNull($projects[0]->stage);
        $this->assertNull($projects[0]->sector);
        $this->assertSame('', $projects[0]->get_need());
    }

    /**
     * A hidden course never reaches the showcase.
     */
    public function test_a_hidden_course_is_not_published(): void {
        $this->setAdminUser();
        $this->create_manaselab_fields();
        $this->getDataGenerator()->create_course([
            'fullname' => 'Hidden project',
            'visible' => 0,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
        ]);
        $this->create_project('Visible project');
        $this->manaselab_reset();

        $projects = project::find_published();

        $this->assertCount(1, $projects);
        $this->assertSame('Visible project', $projects[0]->get_name());
    }

    /**
     * The name of a project reaches the card filtered, and only filtered once.
     */
    public function test_the_name_is_filtered_exactly_once(): void {
        $this->create_manaselab_fields();
        $this->create_project('R&D Manas');
        $this->manaselab_read_as_visitor();

        $projects = project::find_published();

        $this->assertSame('R&amp;D Manas', $projects[0]->get_name());
    }

    /**
     * A sector the site added to the field on its own is dropped, not trusted.
     */
    public function test_an_unknown_sector_is_dropped(): void {
        $sectors = [...project::SECTORS, 'spacetech'];
        $this->create_manaselab_fields($sectors);
        $courseid = (int) $this->getDataGenerator()->create_course([
            'fullname' => 'Cubesat',
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
            'customfield_' . course_fields::PROJECT_SECTOR => $this->manaselab_option($sectors, 'spacetech'),
        ])->id;
        $this->manaselab_read_as_visitor();

        $this->assertNull(project::sector_of(course_fields::get_values_of([$courseid])[$courseid]));
        $this->assertNull(project::find_published()[0]->sector);
        $this->assertNull(project::for_course($courseid)->sector);
    }

    /**
     * The readers of the vocabulary answer with the key, or with nothing.
     */
    public function test_the_readers_of_the_vocabulary_answer_with_the_key(): void {
        $this->create_manaselab_fields();
        $courseid = $this->create_project('Cold chain', 'stage2_validation', 'agrifood');
        $this->manaselab_reset();

        $values = course_fields::get_values_of([$courseid])[$courseid];

        $this->assertSame('agrifood', project::sector_of($values));
        $this->assertSame('stage2_validation', project::stage_of($values));
        $this->assertNull(project::sector_of([]));
        $this->assertNull(project::stage_of([course_fields::PROJECT_STAGE => 0]));
    }

    /**
     * The project of one course is read whoever is reading, hidden or not.
     */
    public function test_the_project_of_a_course_is_read_even_hidden(): void {
        $this->create_manaselab_fields();
        $courseid = (int) $this->getDataGenerator()->create_course([
            'fullname' => 'Hidden project',
            'visible' => 0,
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_PROJECT,
            ),
            'customfield_' . course_fields::PROJECT_STAGE => $this->manaselab_option(project::STAGES, 'stage3_mvp'),
        ])->id;
        $this->manaselab_reset();

        $project = project::for_course($courseid);

        $this->assertNotNull($project);
        $this->assertSame('Hidden project', $project->get_name());
        $this->assertSame('stage3_mvp', $project->stage);
        $this->assertNull($project->sector);
    }

    /**
     * A course of another type, the front page or a site without the fields hold no project.
     */
    public function test_only_a_project_course_holds_a_project(): void {
        $plain = (int) $this->getDataGenerator()->create_course()->id;
        $this->assertNull(project::for_course($plain));

        $this->create_manaselab_fields();
        $training = (int) $this->getDataGenerator()->create_course([
            'customfield_' . course_fields::SPACE_TYPE => $this->manaselab_option(
                course_fields::TYPES,
                course_fields::TYPE_TRAINING,
            ),
        ])->id;
        $this->manaselab_reset();

        $this->assertNull(project::for_course($training));
        $this->assertNull(project::for_course($plain));
        $this->assertNull(project::for_course(SITEID));
    }
}
