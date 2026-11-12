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

use coding_exception;
use core\context\course as context_course;
use core\navigation\output\more_menu;
use core\navigation\output\primary;
use core\output\html_writer;
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\select_menu;
use core\output\templatable;
use core\url;
use theme_manaselab\manaselab;
use theme_manaselab\models\course_fields;
use theme_manaselab\models\enrolment;
use theme_manaselab\models\mentoring;
use theme_manaselab\models\nextstep;
use theme_manaselab\models\programme;
use theme_manaselab\models\project;
use theme_manaselab\models\reservation;
use theme_manaselab\models\variant;
use theme_manaselab\output\components\card_project;
use theme_manaselab\output\components\card_space;
use theme_manaselab\output\components\dark_panel;
use theme_manaselab\output\components\dashboard_section;
use theme_manaselab\output\components\empty_state;
use theme_manaselab\output\components\list_row;
use theme_manaselab\output\components\phase_track;
use theme_manaselab\output\components\start_card;
use theme_manaselab\output\components\status_pill;
use theme_manaselab\output\components\taxonomy_tag;

/**
 * The dashboard of the platform: one column of sections and the block drawer.
 *
 * The sections of the central column depend on what the user already has, which
 * arrives resolved as a variant. Every section is built before this class and
 * reaches it as rendered HTML, so the template only stacks what it is given and
 * the screen keeps working when a section has nothing to show.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class dashboard_view implements named_templatable, renderable, templatable {
    /** @var array<string, string> The three routes of an account with nothing yet, and the setting that addresses each. */
    private const ROUTES = [
        'calls' => 'calls',
        'learning' => 'training',
        'community' => 'community',
    ];

    /**
     * Constructor.
     *
     * @param  string $bodyattributes Attributes of the body element, already built by the renderer.
     * @param  string        $variant  One of the variants of the dashboard.
     * @param  int           $userid   Identifier of the user the dashboard belongs to.
     * @param  array         $spaces   Learning spaces of the user, each an enrolment model, in reading order.
     * @param  array         $projects Projects of the user, each an enrolment model, in reading order.
     * @param  nextstep|null $nextstep First activity of the project of the user that is still pending.
     * @param  array         $mentored Projects the user accompanies, each an enrolment model, in reading order.
     * @param  array         $reviews  Work waiting to be reviewed, each a reviewqueue model, in reading order.
     * @param  array         $bookings Bookings of the user, each a reservation model, in reading order.
     * @param  array         $today    Bookings of the laboratory today, each a reservation model, in reading order.
     * @param  array         $programmes Programmes the user is allocated to, each a programme model, in reading order.
     * @param  programme|null $featured  Public programme to invite the user to when the user has none.
     * @throws coding_exception When the variant is not one of the five.
     */
    public function __construct(
        /** @var string Attributes of the body element, already built by the renderer. */
        private readonly string $bodyattributes = '',
        /** @var string One of the variants of the dashboard. */
        private readonly string $variant = variant::NOTHING,
        /** @var int Identifier of the user the dashboard belongs to. */
        private readonly int $userid = 0,
        /** @var array Learning spaces of the user, each an enrolment model, in reading order. */
        private readonly array $spaces = [],
        /** @var array Projects of the user, each an enrolment model, in reading order. */
        private readonly array $projects = [],
        /** @var nextstep|null First activity of the project of the user that is still pending. */
        private readonly ?nextstep $nextstep = null,
        /** @var array Projects the user accompanies, each an enrolment model, in reading order. */
        private readonly array $mentored = [],
        /** @var array Work waiting to be reviewed, each a reviewqueue model, in reading order. */
        private readonly array $reviews = [],
        /** @var array Bookings of the user, each a reservation model, in reading order. */
        private readonly array $bookings = [],
        /** @var array Bookings of the laboratory today, each a reservation model, in reading order. */
        private readonly array $today = [],
        /** @var array Programmes the user is allocated to, each a programme model, in reading order. */
        private readonly array $programmes = [],
        /** @var programme|null Public programme to invite the user to when the user has none. */
        private readonly ?programme $featured = null,
    ) {
        if (!in_array($this->variant, variant::VARIANTS, true)) {
            throw new coding_exception("Unknown dashboard variant: {$this->variant}");
        }
    }

    /**
     * Name of the template that renders the page.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/dashboard';
    }

    /**
     * Exports the page for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        global $SITE, $USER;

        $page = $output->get_page();
        $blockshtml = $output->blocks('side-pre');
        $addblockbutton = $output->addblockbutton();
        $hasblocks = str_contains($blockshtml, 'data-block=') || $addblockbutton !== '';
        $primarymenu = (new primary($page))->export_for_template($output);
        $component = manaselab::COMPONENT;

        return [
            'output' => $output,
            'bodyattributes' => $this->bodyattributes,
            'sitename' => format_string(
                $SITE->shortname,
                true,
                ['context' => context_course::instance(SITEID), 'escape' => false],
            ),
            'sidepreblocks' => $blockshtml,
            'hasblocks' => $hasblocks,
            'addblockbutton' => $addblockbutton,
            'blockdraweropen' => $hasblocks && self::block_drawer_is_open(),
            'forceblockdraweropen' => false,
            'primarymoremenu' => $primarymenu['moremenu'],
            'mobileprimarynav' => $primarymenu['mobileprimarynav'],
            'usermenu' => $primarymenu['user'],
            'langmenu' => $primarymenu['lang'],
            'greeting' => get_string('dashboard_greeting', $component, $USER->firstname),
            'subtitle' => get_string("dashboard_subtitle_{$this->variant}", $component),
            'sections' => $this->render_sections($output),
        ] + $this->export_site_tools($output);
    }

    /**
     * The sections of the central column the variant of the user calls for.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the sections, in reading order.
     */
    private function render_sections(renderer_base $output): string {
        return match ($this->variant) {
            variant::NOTHING => $this->render_programmes($output)
                . $this->render_start_here($output)
                . $this->render_spaces($output),
            variant::TRAINING => $this->render_programmes($output) . $this->render_spaces($output),
            variant::PROJECT => $this->render_programmes($output)
                . $this->render_next_step($output)
                . $this->render_projects($output)
                . $this->render_spaces($output),
            variant::MENTOR => $this->render_mentored($output)
                . $this->render_reviews($output, 'mentor')
                . $this->render_bookings($output),
            variant::MANAGER => $this->render_today($output)
                . $this->render_reviews($output, 'manager')
                . $this->render_management($output),
            default => '',
        };
    }

    /**
     * The projects the user accompanies, with how each one is doing.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section.
     */
    private function render_mentored(renderer_base $output): string {
        $component = manaselab::COMPONENT;

        if ($this->mentored === []) {
            return $output->render(new dashboard_section(
                title: get_string('dashboard_mentored_title', $component),
                content: $output->render(new empty_state(
                    title: get_string('dashboard_mentored_empty_title', $component),
                    text: get_string('dashboard_mentored_empty_text', $component),
                    icon: 'fa-solid fa-people-arrows',
                )),
                id: 'manaselab-dashboard-mentored',
            ));
        }

        $pending = [];
        foreach ($this->reviews as $review) {
            $pending[$review->courseid] = true;
        }

        $cards = '';
        foreach ($this->mentored as $project) {
            $cards .= $output->render(new card_project(
                title: $project->get_name(),
                need: (string) ($project->get_field(course_fields::PROJECT_NEED) ?? ''),
                stage: status_pill::for_health_state(
                    mentoring::health_of($project, isset($pending[$project->courseid])),
                ),
                sector: self::build_sector_tag($project),
                url: $project->get_url(),
                imageurl: $project->get_image_url(),
                role: new taxonomy_tag(get_string('dashboard_role_mentor', $component), 'brand'),
            ));
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_mentored_title', $component),
            content: html_writer::div($cards, 'manaselab-card-grid manaselab-card-grid--2'),
            id: 'manaselab-dashboard-mentored',
        ));
    }

    /**
     * The work waiting to be reviewed.
     *
     * @param  renderer_base $output The renderer.
     * @param  string        $key    Which reading of the section is being rendered.
     * @return string                HTML of the section.
     */
    private function render_reviews(renderer_base $output, string $key): string {
        $component = manaselab::COMPONENT;

        if ($this->reviews === []) {
            $content = $output->render(new empty_state(
                title: get_string('dashboard_reviews_empty_title', $component),
                text: get_string("dashboard_reviews_{$key}_empty_text", $component),
                icon: 'fa-solid fa-clipboard-check',
            ));
        } else {
            $rows = '';
            foreach ($this->reviews as $review) {
                $lines = [
                    $review->spacename,
                    get_string('dashboard_reviews_count', $component, $review->count),
                ];
                if ($review->duedate !== null) {
                    $lines[] = get_string(
                        'dashboard_reviews_due',
                        $component,
                        userdate($review->duedate, get_string('strftimedaydate', 'langconfig')),
                    );
                }
                $rows .= $output->render(new list_row(
                    title: $review->name,
                    lines: $lines,
                    state: status_pill::for_task_state('toreview'),
                    icon: 'fa-solid fa-square-check',
                    actionlabel: get_string('dashboard_reviews_action', $component),
                    actionurl: $review->url,
                ));
            }
            $content = html_writer::div($rows, 'manaselab-rows');
        }

        return $output->render(new dashboard_section(
            title: get_string("dashboard_reviews_{$key}_title", $component),
            content: $content,
            id: 'manaselab-dashboard-reviews',
        ));
    }

    /**
     * The bookings of the user.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section, empty when the site has no laboratory activity set.
     */
    private function render_bookings(renderer_base $output): string {
        $component = manaselab::COMPONENT;
        $url = reservation::get_url(reservation::VIEW_MINE);

        if ($url === null) {
            return '';
        }

        if ($this->bookings === []) {
            $content = $output->render(new empty_state(
                title: get_string('dashboard_bookings_empty_title', $component),
                text: get_string('dashboard_bookings_empty_text', $component),
                icon: 'fa-solid fa-calendar-check',
            ));
        } else {
            $rows = '';
            foreach ($this->bookings as $booking) {
                $rows .= $output->render(new list_row(
                    title: $booking->name,
                    lines: [self::format_window($booking), $booking->location],
                    state: status_pill::for_task_state('confirmed'),
                ));
            }
            $content = html_writer::div($rows, 'manaselab-rows');
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_bookings_title', $component),
            content: $content,
            actionlabel: get_string('dashboard_bookings_action', $component),
            actionurl: $url,
            id: 'manaselab-dashboard-bookings',
        ));
    }

    /**
     * The bookings of the laboratory today.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section, empty when the site has no laboratory activity set.
     */
    private function render_today(renderer_base $output): string {
        $component = manaselab::COMPONENT;
        $url = reservation::get_url();

        if ($url === null) {
            return '';
        }

        $lead = html_writer::tag(
            'p',
            get_string(
                'dashboard_today_lead',
                $component,
                userdate(time(), get_string('strftimedaydate', 'langconfig')),
            ),
            ['class' => 'manaselab-dashboard__lead'],
        );

        if ($this->today === []) {
            $content = $lead . $output->render(new empty_state(
                title: get_string('dashboard_today_empty_title', $component),
                text: get_string('dashboard_today_empty_text', $component),
                icon: 'fa-solid fa-calendar-day',
            ));
        } else {
            $rows = '';
            foreach ($this->today as $booking) {
                $rows .= $output->render(new list_row(
                    title: $booking->name,
                    lines: [
                        $booking->location,
                        get_string('dashboard_booking_places', $component, $booking->places),
                    ],
                    state: status_pill::for_task_state('confirmed'),
                    chip: self::format_time($booking),
                ));
            }
            $content = $lead . html_writer::div($rows, 'manaselab-rows');
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_today_title', $component),
            content: $content,
            id: 'manaselab-dashboard-today',
        ));
    }

    /**
     * The panel that leads to the tools of the laboratory.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the panel, empty when there is nowhere to send the reader.
     */
    private function render_management(renderer_base $output): string {
        $component = manaselab::COMPONENT;
        $url = reservation::get_url() ?? manaselab::get_navigation_url('booking');

        if ($url === null) {
            return '';
        }

        return $output->render(new dark_panel(
            title: get_string('dashboard_management_title', $component),
            text: get_string('dashboard_management_text', $component),
            actionlabel: get_string('dashboard_management_action', $component),
            actionurl: $url,
        ));
    }

    /**
     * The day and the hours of one booking, as one line.
     *
     * @param  reservation $booking The booking.
     * @return string               The line, empty when the booking carries no dates.
     */
    private static function format_window(reservation $booking): string {
        if ($booking->start === null) {
            return '';
        }

        $day = userdate($booking->start, get_string('strftimedaydate', 'langconfig'));
        $time = self::format_time($booking);

        return $time === '' ? $day : "{$day} · {$time}";
    }

    /**
     * The hours of one booking.
     *
     * @param  reservation $booking The booking.
     * @return string               The range, or the start alone, or nothing.
     */
    private static function format_time(reservation $booking): string {
        if ($booking->start === null) {
            return '';
        }

        $format = get_string('strftimetime24', 'langconfig');
        $start = userdate($booking->start, $format);

        return $booking->end === null ? $start : $start . '-' . userdate($booking->end, $format);
    }

    /**
     * The sector tag of one space, when it has a sector the theme can name.
     *
     * The key goes through the vocabulary of the project, as on the front page, so
     * an option the site added to the field on its own drops the tag instead of
     * printing the placeholder of a string that does not exist.
     *
     * @param  enrolment         $space The space.
     * @return taxonomy_tag|null        The tag, or null when the space has no sector or an unknown one.
     */
    private static function build_sector_tag(enrolment $space): ?taxonomy_tag {
        $sector = project::sector_of([
            course_fields::PROJECT_SECTOR => $space->get_field(course_fields::PROJECT_SECTOR),
        ]);

        return $sector === null
            ? null
            : new taxonomy_tag(get_string("sector_{$sector}", manaselab::COMPONENT), 'brand');
    }

    /**
     * The stages of the project of the user and the activity waiting for them.
     *
     * The stage comes from the custom field of the course, so a project with no
     * stage set shows no track, and the button only appears when the itinerary has
     * something pending.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section, empty when there is no stage to draw.
     */
    private function render_next_step(renderer_base $output): string {
        $component = manaselab::COMPONENT;
        $project = $this->projects[0] ?? null;

        if ($project === null) {
            return '';
        }

        $current = project::stage_of([
            course_fields::PROJECT_STAGE => $project->get_field(course_fields::PROJECT_STAGE),
        ]);

        if ($current === null) {
            return '';
        }

        $track = $output->render(new phase_track(
            phases: self::build_phases($current),
            label: get_string('dashboard_phases_label', $component),
        ));

        $body = html_writer::tag('p', get_string('dashboard_nextstep_eyebrow', $component), [
            'class' => 'manaselab-dashboard__eyebrow',
        ]) . $track;

        if ($this->nextstep !== null) {
            $body .= html_writer::div(
                html_writer::link(
                    $this->nextstep->url,
                    get_string('dashboard_nextstep_action', $component, $this->nextstep->name),
                    ['class' => 'btn btn-primary'],
                ),
                'manaselab-dashboard__nextstep-action',
            );
        }

        return html_writer::div(
            html_writer::div($body, 'card-body'),
            'card manaselab-card manaselab-card--accent manaselab-dashboard__nextstep',
        );
    }

    /**
     * The projects of the user.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section, empty when the user has no project.
     */
    private function render_projects(renderer_base $output): string {
        if ($this->projects === []) {
            return '';
        }

        $cards = '';
        foreach ($this->projects as $project) {
            $cards .= $output->render($this->build_project_card($project));
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_projects_title', manaselab::COMPONENT),
            content: html_writer::div($cards, 'manaselab-card-grid manaselab-card-grid--2'),
            id: 'manaselab-dashboard-projects',
        ));
    }

    /**
     * The five stages of the itinerary, with the state each one is in.
     *
     * @param  string $current Key of the stage the project is in.
     * @return array           The stages, in order, as the track takes them.
     */
    private static function build_phases(string $current): array {
        $component = manaselab::COMPONENT;
        $position = array_search($current, project::STAGES, true);
        $phases = [];

        foreach (project::STAGES as $index => $stage) {
            $state = match (true) {
                $position === false || $index > $position => phase_track::TODO,
                $index < $position => phase_track::DONE,
                default => phase_track::CURRENT,
            };
            $phases[] = [
                'label' => get_string("dashboard_phase_{$stage}", $component),
                'state' => $state,
                'statelabel' => get_string("dashboard_phase_{$state}", $component),
            ];
        }

        return $phases;
    }

    /**
     * The card of one project of the user.
     *
     * @param  enrolment    $project The project.
     * @return card_project          The card of that project.
     */
    private function build_project_card(enrolment $project): card_project {
        $component = manaselab::COMPONENT;
        $rolekey = $project->get_role_key($this->userid);

        return new card_project(
            title: $project->get_name(),
            need: (string) ($project->get_field(course_fields::PROJECT_NEED) ?? ''),
            sector: self::build_sector_tag($project),
            url: $project->get_url(),
            imageurl: $project->get_image_url(),
            role: $rolekey === null
                ? null
                : new taxonomy_tag(get_string("dashboard_role_{$rolekey}", $component), 'brand'),
        );
    }

    /**
     * The three routes an account with nothing yet can take.
     *
     * A route whose area has no address configured in the settings of the theme is
     * left out, and with none of the three configured the section does not render.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section, empty when no route is configured.
     */
    private function render_start_here(renderer_base $output): string {
        $component = manaselab::COMPONENT;
        $cards = '';

        foreach (self::ROUTES as $route => $item) {
            $url = manaselab::get_navigation_url($item);
            if ($url === null) {
                continue;
            }
            $cards .= $output->render(new start_card(
                label: get_string("dashboard_route_{$route}_label", $component),
                title: get_string("dashboard_route_{$route}_title", $component),
                text: get_string("dashboard_route_{$route}_text", $component),
                actionlabel: get_string("dashboard_route_{$route}_action", $component),
                actionurl: $url,
            ));
        }

        if ($cards === '') {
            return '';
        }

        $body = html_writer::tag('p', get_string('dashboard_start_text', $component), [
            'class' => 'manaselab-dashboard__lead',
        ]) . html_writer::div($cards, 'manaselab-card-grid manaselab-card-grid--3');

        return $output->render(new dashboard_section(
            title: get_string('dashboard_start_title', $component),
            content: html_writer::div(html_writer::div($body, 'card-body'), 'card manaselab-card manaselab-card--accent'),
            id: 'manaselab-dashboard-start',
        ));
    }

    /**
     * The programmes of the user, or the invitation to the featured one.
     *
     * Startup Journey is the main path of the platform, so the section leads the
     * column: the user either sees the programmes already joined or a card that
     * opens the featured programme in the catalogue, where access is requested.
     * Without either, the section is left out.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section.
     */
    private function render_programmes(renderer_base $output): string {
        $component = manaselab::COMPONENT;

        if ($this->programmes !== []) {
            $cards = '';
            foreach ($this->programmes as $programme) {
                $cards .= $output->render($this->build_programme_card($programme));
            }
            $content = html_writer::div($cards, 'manaselab-card-grid manaselab-card-grid--2');
        } else if ($this->featured !== null) {
            $content = html_writer::div(
                $output->render($this->build_programme_card($this->featured)),
                'manaselab-card-grid manaselab-card-grid--2',
            );
        } else {
            return '';
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_programmes_title', $component),
            content: $content,
            id: 'manaselab-dashboard-programmes',
            actionlabel: get_string('dashboard_programmes_all', $component),
            actionurl: new url('/enrol/programs/my/index.php'),
        ));
    }

    /**
     * The card of one programme.
     *
     * @param  programme  $programme The programme.
     * @return card_space            The card of that programme.
     */
    private function build_programme_card(programme $programme): card_space {
        $component = manaselab::COMPONENT;
        $name = $programme->get_name();
        $key = match (true) {
            !$programme->allocated => 'request',
            $programme->completed => 'completed',
            default => 'open',
        };

        return new card_space(
            title: $name,
            summary: $programme->get_summary(),
            url: $programme->get_url(),
            actionlabel: get_string("dashboard_programme_action_{$key}", $component),
            actionname: get_string("dashboard_programme_action_{$key}_name", $component, $name),
            imageurl: $programme->get_image_url()?->out(false) ?? '',
            meta: [[
                'icon' => $programme->completed ? 'fa-solid fa-circle-check' : 'fa-solid fa-route',
                'text' => get_string("dashboard_programme_status_{$key}", $component),
            ]],
        );
    }

    /**
     * The learning spaces of the user, or the empty state of the section.
     *
     * @param  renderer_base $output The renderer.
     * @return string                HTML of the section.
     */
    private function render_spaces(renderer_base $output): string {
        $component = manaselab::COMPONENT;

        if ($this->spaces === []) {
            $content = $output->render(new empty_state(
                title: get_string('dashboard_spaces_empty_title', $component),
                text: get_string('dashboard_spaces_empty_text', $component),
                icon: 'fa-solid fa-graduation-cap',
                actionlabel: get_string('dashboard_spaces_empty_action', $component),
                actionurl: manaselab::get_navigation_url('training') ?? new url('/course/'),
            ));
        } else {
            $cards = '';
            foreach ($this->spaces as $space) {
                $cards .= $output->render($this->build_space_card($space));
            }
            $content = html_writer::div($cards, 'manaselab-card-grid manaselab-card-grid--2');
        }

        return $output->render(new dashboard_section(
            title: get_string('dashboard_spaces_title', $component),
            content: $content,
            id: 'manaselab-dashboard-spaces',
        ));
    }

    /**
     * The card of one learning space of the user.
     *
     * @param  enrolment  $space The space.
     * @return card_space        The card of that space.
     */
    private function build_space_card(enrolment $space): card_space {
        $component = manaselab::COMPONENT;
        $name = $space->get_name();
        $progress = $space->get_progress($this->userid);
        $meta = [];

        if ($progress !== null) {
            $meta[] = [
                'icon' => 'fa-solid fa-chart-line',
                'text' => get_string('dashboard_space_progress', $component, $progress),
            ];
        }

        return new card_space(
            title: $name,
            summary: $space->get_summary(),
            url: $space->get_url(),
            actionlabel: get_string('card_space_action', $component),
            actionname: get_string('card_space_action_name', $component, $name),
            imageurl: $space->get_image_url(),
            meta: $meta,
        );
    }

    /**
     * Exports the page header of the core, which the design only shows while editing.
     *
     * The dashboard opens with the greeting, not with a page header, but the button
     * that resets the page and the settings menu live in that header, so it is
     * exported for whoever has editing turned on and would otherwise lose them.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 The part of the template context that concerns them.
     */
    private function export_site_tools(renderer_base $output): array {
        $page = $output->get_page();

        if (!$page->user_is_editing()) {
            return [
                'showsitetools' => false,
                'secondarymoremenu' => false,
                'overflow' => '',
                'hasregionmainsettingsmenu' => false,
                'regionmainsettingsmenu' => '',
            ];
        }

        $secondarymoremenu = false;
        $overflow = '';
        if ($page->has_secondary_navigation()) {
            $moremenu = new more_menu(
                $page->secondarynav,
                'nav-tabs',
                true,
                $page->has_tablist_secondary_navigation(),
            );
            $secondarymoremenu = $moremenu->export_for_template($output);
            $overflowdata = $page->secondarynav->get_overflow_menu_data();
            if ($overflowdata !== null) {
                $selectmenu = new select_menu('tertiarynavigation', $overflowdata->urls, $overflowdata->selected);
                $selectmenu->set_label($overflowdata->label, $overflowdata->labelattributes);
                $overflow = $selectmenu->export_for_template($output);
            }
        }

        $settingsmenu = '';
        if (!$page->include_region_main_settings_in_header_actions() && !$page->has_secondary_navigation()) {
            $settingsmenu = (string) $output->region_main_settings_menu();
        }

        return [
            'showsitetools' => true,
            'secondarymoremenu' => $secondarymoremenu,
            'overflow' => $overflow,
            'hasregionmainsettingsmenu' => $settingsmenu !== '',
            'regionmainsettingsmenu' => $settingsmenu,
        ];
    }

    /**
     * Whether the block drawer of the dashboard shows open.
     *
     * The drawer holds the pieces the design puts on the right of the screen, so
     * here it opens unless the user has closed it before.
     *
     * @return bool True when the drawer shows open.
     */
    private static function block_drawer_is_open(): bool {
        if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
            return true;
        }

        return get_user_preferences('drawer-open-block', 1) == true;
    }
}
