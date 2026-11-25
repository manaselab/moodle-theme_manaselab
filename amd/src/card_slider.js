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
 * The arrows of a row of cards that scrolls sideways (theme_manaselab/components/card_slider).
 *
 * The row is a plain scroll container with scroll snapping, so the browser does the
 * moving and a hand scroll, a swipe or the focus landing on a hidden card all keep
 * working. The arrows only scroll it by one view and are disabled at each end.
 *
 * @module     theme_manaselab/card_slider
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {number} Pixels of slack when telling whether the row is at one of its ends. */
const EDGE_TOLERANCE = 2;

/**
 * Whether the row sits in a right to left page.
 *
 * In that case scrollLeft runs from zero to negative values and "forward" is to the left.
 *
 * @param {HTMLElement} track The row.
 * @returns {boolean} True in a right to left page.
 */
const isRtl = (track) => getComputedStyle(track).direction === 'rtl';

/**
 * Enables or disables each arrow depending on how far the row has scrolled.
 *
 * @param {HTMLElement} track The row.
 * @param {HTMLButtonElement} prev The arrow back.
 * @param {HTMLButtonElement} next The arrow forward.
 */
const refresh = (track, prev, next) => {
    const scrolled = Math.abs(track.scrollLeft);
    const remaining = track.scrollWidth - track.clientWidth - scrolled;

    prev.disabled = scrolled <= EDGE_TOLERANCE;
    next.disabled = remaining <= EDGE_TOLERANCE;
};

/**
 * Scrolls the row by one view.
 *
 * @param {HTMLElement} track The row.
 * @param {number} direction 1 forward, -1 back, in reading order.
 */
const move = (track, direction) => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sign = isRtl(track) ? -1 : 1;

    track.scrollBy({
        left: direction * sign * track.clientWidth,
        behavior: reduce ? 'auto' : 'smooth',
    });
};

/**
 * Drives one slider.
 *
 * @param {string} id Identifier of the slider element.
 */
export const init = (id) => {
    const root = document.getElementById(id);
    const track = root?.querySelector('[data-region="track"]');
    const prev = root?.querySelector('[data-action="prev"]');
    const next = root?.querySelector('[data-action="next"]');

    if (!track || !prev || !next) {
        return;
    }

    prev.hidden = false;
    next.hidden = false;
    root.classList.add('manaselab-slider--ready');

    prev.addEventListener('click', () => move(track, -1));
    next.addEventListener('click', () => move(track, 1));
    track.addEventListener('scroll', () => refresh(track, prev, next), {passive: true});
    new ResizeObserver(() => refresh(track, prev, next)).observe(track);

    refresh(track, prev, next);
};
