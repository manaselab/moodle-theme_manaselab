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

use core\output\html_writer;
use core\output\renderer_base;
use core_block\output\block_contents;
use theme_manaselab\manaselab;
use theme_manaselab\models\call;
use theme_manaselab\models\reservation;
use theme_manaselab\output\components\empty_state;
use theme_manaselab\output\components\list_row;
use theme_manaselab\output\components\person_row;
use theme_manaselab\output\components\status_pill;

/**
 * The pieces of the right drawer of the dashboard that the theme paints itself.
 *
 * They are fake blocks: the core wraps them exactly like a real block, so they
 * carry the same frame, the same heading and the same tone, but they are not
 * plugin instances. Nobody has to add or place them when the platform is set up,
 * and in exchange they cannot be moved, hidden or removed by the reader.
 *
 * The pieces the platform already has a block for are not built here: upcoming
 * events is the calendar block of the core and help is a text block, both placed
 * by configuration.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class drawer_blocks {
    /** @var string Region of the dashboard the pieces go to. */
    public const REGION = 'side-pre';

    /**
     * Adds the pieces of the theme to the drawer of the dashboard.
     *
     * @param  renderer_base $output   The renderer.
     * @param  array         $mentors  Mentors of the project of the reader, each a mentoring model.
     * @param  array         $bookings Bookings of the reader, each a reservation model.
     * @param  array         $calls    Open calls, each a call model.
     * @return void
     */
    public static function inject(renderer_base $output, array $mentors, array $bookings, array $calls): void {
        $page = $output->get_page();
        $pieces = [
            'mentors' => self::mentors($output, $mentors),
            'bookings' => self::bookings($output, $bookings),
            'calls' => self::calls($output, $calls),
        ];

        foreach ($pieces as $key => $content) {
            if ($content === null) {
                continue;
            }
            $page->blocks->add_fake_block(self::wrap($key, $content), self::REGION);
        }
    }

    /**
     * Builds the block that holds one of the pieces.
     *
     * @param  string          $key     Name of the piece, which is also the prefix of its strings.
     * @param  string          $content Body of the piece, already rendered.
     * @return block_contents           The block.
     */
    private static function wrap(string $key, string $content): block_contents {
        $block = new block_contents(['class' => 'block block_fake manaselab-drawer-block']);
        $block->title = get_string("drawer_{$key}_title", manaselab::COMPONENT);
        $block->arialabel = $block->title;
        $block->content = $content;

        return $block;
    }

    /**
     * The mentors of the project of the reader.
     *
     * @param  renderer_base $output  The renderer.
     * @param  array         $mentors Mentors of the project, each a mentoring model.
     * @return string                 HTML of the piece.
     */
    private static function mentors(renderer_base $output, array $mentors): string {
        $component = manaselab::COMPONENT;

        if ($mentors === []) {
            return $output->render(new empty_state(
                title: get_string('drawer_mentors_empty_title', $component),
                text: get_string('drawer_mentors_empty_text', $component),
                icon: 'fa-solid fa-user-tie',
                plain: true,
            ));
        }

        $rows = '';
        foreach ($mentors as $mentor) {
            $rows .= $output->render(new person_row(
                fullname: $mentor->fullname,
                initials: $mentor->initials,
                role: $mentor->rolename,
                email: $mentor->email,
                actionlabel: get_string('drawer_mentors_action', $component),
            ));
        }

        return $rows;
    }

    /**
     * The bookings of the reader.
     *
     * @param  renderer_base $output   The renderer.
     * @param  array         $bookings Bookings of the reader, each a reservation model.
     * @return string|null             HTML of the piece, or null when the site has no laboratory activity set.
     */
    private static function bookings(renderer_base $output, array $bookings): ?string {
        $component = manaselab::COMPONENT;
        $url = reservation::get_url(reservation::VIEW_MINE);

        if ($url === null) {
            return null;
        }

        if ($bookings === []) {
            $content = $output->render(new empty_state(
                title: get_string('drawer_bookings_empty_title', $component),
                text: get_string('drawer_bookings_empty_text', $component),
                icon: 'fa-solid fa-calendar-check',
                plain: true,
            ));
        } else {
            $content = '';
            foreach ($bookings as $booking) {
                $content .= $output->render(new list_row(
                    title: $booking->name,
                    lines: [$booking->location],
                    state: status_pill::for_task_state('confirmed'),
                ));
            }
        }

        return $content . html_writer::div(
            html_writer::link($url, get_string('drawer_bookings_action', $component), [
                'class' => 'btn btn-outline-primary btn-sm',
            ]),
            'manaselab-drawer-block__action',
        );
    }

    /**
     * The calls that are open to the reader.
     *
     * @param  renderer_base $output The renderer.
     * @param  array         $calls  Open calls, each a call model.
     * @return string                HTML of the piece.
     */
    private static function calls(renderer_base $output, array $calls): string {
        $component = manaselab::COMPONENT;

        if ($calls === []) {
            return $output->render(new empty_state(
                title: get_string('frontpage_calls_empty_title', $component),
                text: get_string('frontpage_calls_empty_text', $component),
                icon: 'fa-solid fa-bullhorn',
                plain: true,
            ));
        }

        $rows = '';
        foreach ($calls as $item) {
            $rows .= $output->render(new list_row(
                title: $item->get_name(),
                lines: [self::call_dates($item)],
                state: status_pill::for_call_state($item->state),
                actionlabel: get_string('card_call_action', $component),
                actionurl: $item->get_url(),
            ));
        }

        return $rows;
    }

    /**
     * When one call opens and closes, as one line.
     *
     * @param  call   $item The call.
     * @return string       The line, empty when the call carries no dates.
     */
    private static function call_dates(call $item): string {
        $component = manaselab::COMPONENT;
        $format = get_string('strftimedaydate', 'langconfig');
        $parts = [];

        if ($item->opens !== null) {
            $parts[] = get_string('card_call_opens', $component, userdate($item->opens, $format));
        }

        if ($item->closes !== null) {
            $parts[] = get_string('card_call_closes', $component, userdate($item->closes, $format));
        }

        return implode(' · ', $parts);
    }
}
