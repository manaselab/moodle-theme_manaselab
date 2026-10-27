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

use core\context\course as context_course;
use core\output\html_writer;
use core\url;
use core_completion\progress;
use theme_boost\output\core_renderer as boost_core_renderer;
use theme_manaselab\manaselab;
use theme_manaselab\models\mentoring;
use theme_manaselab\models\nextstep;
use theme_manaselab\models\project;
use theme_manaselab\output\components\footer_institutional;
use theme_manaselab\output\components\language_menu;
use theme_manaselab\output\components\project_header;
use theme_manaselab\output\components\status_pill;
use theme_manaselab\output\components\taxonomy_tag;

/**
 * Core renderer of the Manas E-Lab theme.
 *
 * Extends the Boost renderer so that the five methods Boost overrides keep
 * working in the child theme.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends boost_core_renderer {
    /**
     * @var string[] Layouts of the theme whose template carries the main landmark itself.
     *
     * On these two the theme paints the content of the page in its own layout, so
     * the landmark of the core would enclose only what the core adds at the end and
     * leave the bands and the sections outside every landmark. On mydashboard that is
     * only true of the dashboard itself: the other pages of that layout get the one
     * of Boost (see layout/dashboard.php).
     */
    private const OWN_MAIN_LANDMARK = ['frontpage', 'mydashboard'];

    /** @var string[] Layouts of the pages of a course that carry the header of a project. */
    private const PROJECT_HEADER_LAYOUTS = ['course', 'incourse'];

    /** @var int Members of the team the header of a project lists before linking to the rest. */
    private const PROJECT_HEADER_TEAM = 8;

    /** @var int Mentors the header of a project lists. */
    private const PROJECT_HEADER_MENTORS = 3;

    /** @var string Plugin that edits the profile of a project, when the site has it. */
    private const PROJECT_EDIT_COMPONENT = 'local_manaselabproject';

    /** @var string Capability of that plugin that opens its form. */
    private const PROJECT_EDIT_CAPABILITY = 'local/manaselabproject:editproject';

    /** @var bool Whether the header of the project carries the heading of the page instead of the core. */
    private bool $projectheading = false;

    /**
     * The page header of the core, followed by the header of the project on the pages of a project.
     *
     * The header of the project goes here, below the breadcrumb and above the
     * secondary navigation, so it opens the course page and every activity page
     * alike without overriding a template of the core or of Boost. When the
     * heading of the page is the name of the course, the core heading is dropped
     * (see context_header()) and the header of the project carries the h1, so the
     * name is read once.
     *
     * @return string HTML of the page header.
     */
    public function full_header() {
        $project = $this->project_header();

        return parent::full_header() . $project;
    }

    /**
     * The heading of the core, unless the header of the project carries it.
     *
     * @param  array|null $headerinfo   Heading information.
     * @param  int        $headinglevel What 'h' level to make the heading.
     * @return string                   A rendered context header, or nothing on the pages of a project.
     */
    public function context_header($headerinfo = null, $headinglevel = 1): string {
        if ($headerinfo === null && $this->projectheading) {
            return '';
        }

        return parent::context_header($headerinfo, $headinglevel);
    }

    /**
     * The header of the project the page belongs to.
     *
     * @return string HTML of the header, empty on any page that is not of a project.
     */
    private function project_header(): string {
        global $USER;

        $this->projectheading = false;
        $course = $this->page->course;

        if (!in_array($this->page->pagelayout, self::PROJECT_HEADER_LAYOUTS, true) || empty($course->id)) {
            return '';
        }

        $project = project::for_course((int) $course->id);

        if ($project === null) {
            return '';
        }

        $component = manaselab::COMPONENT;
        $context = context_course::instance($project->courseid);
        $title = $project->get_name();
        $this->projectheading = $this->page->heading === $title;

        $team = null;
        $teamurl = null;
        if (has_capability('moodle/course:viewparticipants', $context)) {
            $team = mentoring::find_team_of($project->courseid, self::PROJECT_HEADER_TEAM + 1);
            if (count($team) > self::PROJECT_HEADER_TEAM) {
                $team = array_slice($team, 0, self::PROJECT_HEADER_TEAM);
                $teamurl = new url('/user/index.php', ['id' => $project->courseid]);
            }
        }

        // Completion is only tracked for whoever the course reports on, which is the team.
        $tracked = isloggedin() && !isguestuser()
            && is_enrolled($context, $USER, 'moodle/course:isincompletionreports', true);
        $progress = null;
        $nextstep = null;
        if ($tracked) {
            $percentage = progress::get_course_progress_percentage($course, (int) $USER->id);
            $progress = $percentage === null ? null : (int) round($percentage);
            $nextstep = $progress === null ? null : nextstep::find((int) $USER->id, $project->courseid);
        }

        return $this->render(new project_header(
            title: $title,
            editurl: self::project_edit_url($context),
            isheading: $this->projectheading,
            imageurl: $project->get_image_url(),
            stage: $project->stage === null ? null : status_pill::for_project_stage($project->stage),
            sector: $project->sector === null
                ? null
                : new taxonomy_tag(get_string("sector_{$project->sector}", $component), 'brand'),
            mentors: mentoring::find_mentors_of($project->courseid, self::PROJECT_HEADER_MENTORS),
            team: $team,
            teamurl: $teamurl,
            tracked: $tracked,
            progress: $progress,
            nextstep: $nextstep,
        ));
    }

    /**
     * The form of local_manaselabproject that edits the profile of the project, for whoever may use it.
     *
     * The plugin is optional: without it, or without its capability, there is no
     * button and the header is the same as ever. The link is built here and not in
     * the course because the copy of the template does not rewrite links to local
     * plugins, and on a phone the course menu is out of sight.
     *
     * @param  context_course $context Context of the project.
     * @return url|null                Address of the form, or null when the reader gets no button.
     */
    private static function project_edit_url(context_course $context): ?url {
        if (
            \core_component::get_component_directory(self::PROJECT_EDIT_COMPONENT) === null
            || !get_capability_info(self::PROJECT_EDIT_CAPABILITY)
            || !has_capability(self::PROJECT_EDIT_CAPABILITY, $context)
        ) {
            return null;
        }

        return new url('/local/manaselabproject/edit.php', ['courseid' => $context->instanceid]);
    }

    /**
     * The placeholder of the content of the page, without the landmark of the core.
     *
     * The two layouts of self::OWN_MAIN_LANDMARK wrap everything they paint, this
     * placeholder included, in a main element of their own; every other layout keeps
     * the div the core prints, which is where the rest of the site declares it.
     *
     * @return string HTML with the placeholder of the main content.
     */
    public function main_content() {
        $ownlandmark = $this->page->pagelayout === 'mydashboard'
            ? manaselab::is_dashboard($this->page)
            : in_array($this->page->pagelayout, self::OWN_MAIN_LANDMARK, true);
        if (!$ownlandmark) {
            return parent::main_content();
        }

        return html_writer::div($this->unique_main_content_token, 'manaselab-main-content');
    }

    /**
     * Adds the language menu and the Create account button to the navbar plugin slot.
     *
     * The language menu is printed for everyone. The core only exports one for
     * visitors and guests (`\core\navigation\output\primary::export_for_template()`)
     * and files it inside the user menu once there is a session, and the project
     * asks for it in the bar in both cases. The copy of the core is emptied in
     * `templates/theme_boost/language_menu.mustache`, so the bar carries one menu
     * and it is always the same one.
     *
     * The Create account button is for whoever has no account yet.
     *
     * The menu opens the slot, ahead of what the subsystems of the core drop into
     * it — the notification bell and the message drawer — so that the order of
     * the bar is the order of the design and not the order in which the callbacks
     * of the core happen to run. It is put ahead of the edit switch, which Boost
     * prints before this slot, by `_navbar.scss`.
     *
     * @return string HTML for the navbar.
     */
    public function navbar_plugin_output() {
        global $CFG;

        $output = $this->render(new language_menu($this->page)) . parent::navbar_plugin_output();

        if (isloggedin() && !isguestuser()) {
            return $output;
        }

        require_once($CFG->libdir . '/authlib.php');
        if (!signup_is_enabled()) {
            return $output;
        }

        return $output . $this->render_from_template('theme_manaselab/components/navbar_signup', [
            'url' => (new url('/login/signup.php'))->out(false),
        ]);
    }

    /**
     * No link to switch to the standard theme.
     *
     * The core offers it on the footer of every page when it detects a mobile
     * device, and on this platform it only leads away from the platform.
     *
     * @return string Nothing.
     */
    public function theme_switch_links() {
        return '';
    }

    /**
     * The sign-up form of the core, without the heading of the core.
     *
     * core/signup_form_layout opens with an h1 «New account», and the sign-in layout
     * of the theme already carries the h1 of the page («Create your account»). The
     * form is the same; only the second heading is left out.
     *
     * @param  \moodleform $form The sign-up form.
     * @return string            HTML of the form.
     */
    public function render_login_signup_form($form) {
        $context = $form->export_for_template($this);

        return html_writer::div($context['formhtml'], 'signupform');
    }

    /**
     * Adds the institutional footer below the page, where the funding body requires it.
     *
     * Boost prints this slot outside #page in the drawers, columns1 and columns2
     * layouts, which covers every navigation page. The sign-in layout of the
     * theme includes the footer itself; embedded, secure and maintenance pages
     * are not navigation pages and do not print this slot at all.
     *
     * The front page gets the full variant, every other page the compact one.
     *
     * @return string HTML of the standard slot plus the footer.
     */
    public function standard_after_main_region_html() {
        global $SITE;

        $output = parent::standard_after_main_region_html();
        $isfrontpage = $this->page->pagelayout === 'frontpage';

        $footer = new footer_institutional(
            variant: $isfrontpage ? footer_institutional::VARIANT_FULL : footer_institutional::VARIANT_COMPACT,
            emblemurl: manaselab::get_eu_emblem_url($this->page->theme),
            contactemail: manaselab::get_contact_email(),
            logourl: $isfrontpage ? manaselab::get_footer_logo_url($this->page->theme) : null,
            logoalt: $isfrontpage
                ? format_string(
                    $SITE->fullname,
                    true,
                    ['context' => context_course::instance(SITEID), 'escape' => false],
                )
                : '',
            tagline: $isfrontpage ? get_string('footer_tagline', manaselab::COMPONENT) : '',
            sociallinks: $isfrontpage ? manaselab::get_social_links() : [],
            platformlinks: $isfrontpage ? manaselab::get_platform_links() : [],
            legallinks: $isfrontpage ? manaselab::get_legal_links() : [],
        );

        return $output . $this->render($footer);
    }
}
