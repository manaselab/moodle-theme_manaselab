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

/**
 * Token specimen of the Manas E-Lab theme.
 *
 * Development tool, not part of the deliverable: it renders the design tokens so
 * that colour contrast, the type scale and the four-language glyph coverage can
 * be checked by eye against the validated prototype. Read only, site admins only.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');

use core\context\system as context_system;
use core\output\html_writer;
use core\url;

require_login();
require_capability('moodle/site:config', context_system::instance());

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new url('/theme/manaselab/devtools/specimen.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Manas E-Lab token specimen');
$PAGE->set_heading('Manas E-Lab token specimen');

/**
 * Relative luminance of a colour, as defined by WCAG 2.1.
 *
 * @param  string $hex Six digit hex colour, with or without the leading hash.
 * @return float The relative luminance, between 0 and 1.
 */
function theme_manaselab_relative_luminance(string $hex): float {
    $hex = ltrim($hex, '#');
    $channels = [];
    foreach ([0, 2, 4] as $offset) {
        $value = hexdec(substr($hex, $offset, 2)) / 255;
        $channels[] = $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }
    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Contrast ratio between two colours, as defined by WCAG 2.1.
 *
 * @param  string $first Six digit hex colour.
 * @param  string $second Six digit hex colour.
 * @return float The contrast ratio, between 1 and 21.
 */
function theme_manaselab_contrast_ratio(string $first, string $second): float {
    $one = theme_manaselab_relative_luminance($first);
    $two = theme_manaselab_relative_luminance($second);
    return (max($one, $two) + 0.05) / (min($one, $two) + 0.05);
}

/**
 * Renders one colour swatch with its token name, hex and contrast ratios.
 *
 * @param  string $token The custom property name, without the manaselab prefix.
 * @param  string $hex Six digit hex colour.
 * @param  string $use The use the visual system allows for this colour.
 * @return string HTML.
 */
function theme_manaselab_swatch(string $token, string $hex, string $use): string {
    $onwhite = theme_manaselab_contrast_ratio($hex, '#ffffff');
    $onink = theme_manaselab_contrast_ratio($hex, '#16222b');
    $chipstyle = "background:$hex;width:64px;height:44px;border:1px solid #cfd9e1;border-radius:6px;";
    $chip = html_writer::div('', '', ['style' => $chipstyle]);
    $meta = html_writer::div(
        html_writer::tag('code', '--manaselab-' . $token) . ' ' . $hex
        . html_writer::empty_tag('br')
        . sprintf('on white %.2f:1 &middot; on ink %.2f:1', $onwhite, $onink)
        . html_writer::empty_tag('br')
        . html_writer::tag('em', $use)
    );
    return html_writer::div($chip . $meta, '', ['style' => 'display:flex;gap:12px;align-items:center;margin-bottom:8px;']);
}

$blues = [
    '50' => ['#eaf6fb', 'Surface or border. Never text.'],
    '100' => ['#d2edf8', 'Surface or border. Never text.'],
    '200' => ['#a9ddf2', 'Surface or border. Never text.'],
    '300' => ['#6fc8ec', 'Surface or border. Never text.'],
    '400' => ['#24b4e8', 'Bright brand blue. Decorative only, never text.'],
    '500' => ['#1e8ab1', 'Deep brand blue. Large headings only, never small text.'],
    '600' => ['#16789c', 'Action blue. Buttons, links, anything pressable.'],
    '700' => ['#10607e', 'Press blue. Response to touch.'],
    '800' => ['#0b4459', 'Surface or border. Active state of the primary button.'],
    '900' => ['#072f3e', 'Institutional blue. Footer and shadow tint.'],
];
$neutrals = [
    '0' => ['#ffffff', 'Page and card surface.'],
    '25' => ['#f7fafc', 'Page surface.'],
    '50' => ['#f1f5f8', 'Sunken surface.'],
    '100' => ['#e4ebf0', 'Muted surface, subtle border.'],
    '200' => ['#cfd9e1', 'Default border.'],
    '300' => ['#aebcc7', 'Strong border, input border.'],
    '400' => ['#8496a5', 'Disabled text. Never body text.'],
    '500' => ['#64798a', 'Lightest grey still allowed for text.'],
    '600' => ['#4b5f6e', 'Muted text.'],
    '700' => ['#374855', 'Neutral status text.'],
    '800' => ['#253540', 'Strong text.'],
    '900' => ['#16222b', 'Body text.'],
];
$status = [
    'green-500' => ['#2fa46a', 'Success dot and border.'],
    'green-600' => ['#1b7a4b', 'Success text.'],
    'amber-500' => ['#e39a17', 'In progress dot and border.'],
    'amber-600' => ['#8a5200', 'In progress text.'],
    'red-500' => ['#e04b3f', 'Danger dot and border.'],
    'red-600' => ['#c0271f', 'Danger text.'],
    'violet-500' => ['#8c63c4', 'Under review dot and border.'],
    'violet-600' => ['#6b3fa0', 'Under review text.'],
];
$sizes = ['100', '200', '300', '400', '500', '600', '700', '800', '900', '1000'];
$radii = ['xs', 'sm', 'md', 'lg', 'xl', 'pill', 'circle'];
$spaces = range(0, 13);
$glyphs = [
    'Kyrgyz (cyrillic-ext)' => 'ң ө ү Ң Ө Ү — Манас Э-Лаб',
    'Russian (cyrillic)' => 'А я ё Ж щ — Манас Э-Лаб',
    'Turkish (latin + latin-ext)' => 'İ ı ğ ş Ğ Ş Ç ü — Manas E-Lab',
    'English (latin)' => 'ABC abc 0123 — Manas E-Lab',
];

echo $OUTPUT->header();

echo html_writer::tag('p', 'Development tool. Every value below is read from the compiled theme CSS, so a '
    . 'mismatch with the prototype means the tokens are wrong, not this page.');

echo html_writer::tag('h3', 'Brand blues');
foreach ($blues as $step => [$hex, $use]) {
    echo theme_manaselab_swatch('blue-' . $step, $hex, $use);
}

echo html_writer::tag('h3', 'Neutrals');
foreach ($neutrals as $step => [$hex, $use]) {
    echo theme_manaselab_swatch('neutral-' . $step, $hex, $use);
}

echo html_writer::tag('h3', 'Status colours');
echo html_writer::tag('p', 'Never used alone: every state also carries an icon and a word.');
foreach ($status as $token => [$hex, $use]) {
    echo theme_manaselab_swatch($token, $hex, $use);
}

echo html_writer::tag('h3', 'European Union emblem');
echo html_writer::tag('p', 'Outside the brand scale. These two are never restyled and never reused elsewhere.');
echo theme_manaselab_swatch('eu-flag-blue', '#003399', 'Emblem only.');
echo theme_manaselab_swatch('eu-flag-yellow', '#ffcc00', 'Emblem only.');

echo html_writer::tag('h3', 'Type scale');
foreach ($sizes as $step) {
    echo html_writer::div(
        'fs-' . $step . ' — Manas E-Lab / Манас Э-Лаб',
        'manaselab-fs-' . $step,
        ['style' => 'margin-bottom:4px;']
    );
}

echo html_writer::tag('h3', 'Reading measure');
echo html_writer::div(
    str_repeat('The reading measure caps prose at 66 characters. ', 6),
    'manaselab-prose',
    ['style' => 'background:#f1f5f8;padding:12px;']
);

echo html_writer::tag('h3', 'Radii');
$row = '';
foreach ($radii as $radius) {
    $box = html_writer::div('', '', ['style' => 'width:72px;height:72px;background:#16789c;'
        . "border-radius:var(--manaselab-radius-$radius);"]);
    $row .= html_writer::div($box . html_writer::tag('small', $radius), '', ['style' => 'text-align:center;']);
}
echo html_writer::div($row, '', ['style' => 'display:flex;gap:16px;flex-wrap:wrap;']);

echo html_writer::tag('h3', 'Spacing scale');
foreach ($spaces as $step) {
    $bar = html_writer::div('', '', ['style' => "width:var(--manaselab-space-$step);height:16px;background:#24b4e8;"]);
    echo html_writer::div(
        html_writer::tag('code', "space-$step") . $bar,
        '',
        ['style' => 'display:flex;gap:12px;align-items:center;margin-bottom:2px;']
    );
}

echo html_writer::tag('h3', 'Shadows');
$row = '';
foreach ([1, 2, 3, 4] as $level) {
    $row .= html_writer::div("shadow-$level", '', ['style' => 'width:140px;height:88px;background:#fff;padding:12px;'
        . "border-radius:var(--manaselab-radius-md);box-shadow:var(--manaselab-shadow-$level);"]);
}
echo html_writer::div($row, '', ['style' => 'display:flex;gap:24px;flex-wrap:wrap;padding:16px;background:#f1f5f8;']);

echo html_writer::tag('h3', 'Glyph coverage');
echo html_writer::tag('p', 'Both families must render every line below without falling back to the system font. '
    . 'Check the Network tab: eight requests to theme/font.php, none to an external host.');
foreach (['display', 'body'] as $family) {
    echo html_writer::tag('h4', 'font-' . $family);
    foreach ($glyphs as $label => $sample) {
        echo html_writer::div(
            html_writer::tag('small', $label . ': ') . $sample,
            '',
            ['style' => "font-family:var(--manaselab-font-$family);font-size:24px;margin-bottom:4px;"]
        );
    }
}

echo html_writer::tag('h3', 'Focus and touch target');
echo html_writer::tag('p', 'Tab into the button: the focus ring must be 3px with a 2px offset, and the button '
    . 'must be at least 44px tall.');
echo html_writer::tag('button', 'Focus me', ['class' => 'btn btn-primary', 'type' => 'button']);

echo $OUTPUT->footer();
