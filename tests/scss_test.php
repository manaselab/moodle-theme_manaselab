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
use core\output\theme_config;

/**
 * Unit tests for the SCSS compilation of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::theme_manaselab_get_main_scss_content
 */
final class scss_test extends advanced_testcase {
    /** @var string|null Compiled CSS, kept across tests because compiling it takes seconds. */
    private static ?string $css = null;

    /**
     * The compiled, post processed CSS of the theme.
     *
     * @return string The CSS.
     */
    private function get_theme_css(): string {
        if (self::$css === null) {
            self::$css = theme_config::load('manaselab')->get_css_content();
        }
        return self::$css;
    }

    /**
     * The theme SCSS compiles and produces CSS.
     */
    public function test_scss_compiles(): void {
        $this->resetAfterTest();

        $this->assertNotEmpty($this->get_theme_css());
    }

    /**
     * The compiled CSS carries the Bootstrap rules inherited from the Boost preset.
     */
    public function test_scss_includes_boost_preset(): void {
        $this->resetAfterTest();

        $this->assertStringContainsString('.btn-primary', $this->get_theme_css());
    }

    /**
     * The ten blues of the visual system reach the compiled CSS as custom properties.
     */
    public function test_scss_publishes_the_blue_scale(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $blues = [
            '50' => '#eaf6fb',
            '100' => '#d2edf8',
            '200' => '#a9ddf2',
            '300' => '#6fc8ec',
            '400' => '#24b4e8',
            '500' => '#1e8ab1',
            '600' => '#16789c',
            '700' => '#10607e',
            '800' => '#0b4459',
            '900' => '#072f3e',
        ];
        foreach ($blues as $step => $hex) {
            $this->assertStringContainsString("--manaselab-blue-$step:$hex", $css);
        }
    }

    /**
     * The tokens are wired onto the Bootstrap variables, so core and the plugins inherit them.
     */
    public function test_scss_maps_tokens_onto_bootstrap(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $this->assertStringContainsString('--bs-primary:#16789c', $css);
        $this->assertStringContainsString('--bs-body-color:#16222b', $css);
        $this->assertStringContainsString('--bs-border-radius:10px', $css);
        $this->assertStringContainsString('--bs-border-radius-pill:999px', $css);
        $this->assertStringContainsString('--bs-focus-ring-width:3px', $css);
        $this->assertStringContainsString('Open Sans', $css);
        $this->assertStringContainsString('Montserrat', $css);
    }

    /**
     * The base components of the visual system reach the compiled CSS.
     */
    public function test_scss_publishes_the_base_components(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $selectors = [
            '.manaselab-pill--success',
            '.manaselab-pill--danger',
            '.manaselab-tag--brand',
            '.manaselab-card__title',
            '.manaselab-empty__title',
            '.manaselab-spinner',
            '.manaselab-band__inner',
            '.manaselab-navbar-signup',
            '.manaselab-lang__btn',
            '.manaselab-lang__menu',
            '.manaselab-lang__code',
        ];
        foreach ($selectors as $selector) {
            $this->assertStringContainsString($selector, $css, "$selector is missing from the compiled CSS");
        }
    }

    /**
     * The institutional footer and the tokens of its dark surface reach the compiled CSS.
     */
    public function test_scss_publishes_the_institutional_footer(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $selectors = [
            '.manaselab-footer__inner',
            '.manaselab-footer__emblem',
            '.manaselab-footer__grant',
            '.manaselab-footer__note',
            '.manaselab-footer__contact',
            '.manaselab-footer__brand',
            '.manaselab-footer__coltitle',
            '.manaselab-footer__legal',
        ];
        foreach ($selectors as $selector) {
            $this->assertStringContainsString($selector, $css, "$selector is missing from the compiled CSS");
        }

        // White is 14.14:1 and the muted tone 9.45:1 against the institutional blue.
        $this->assertStringContainsString('--manaselab-surface-institutional:#072f3e', $css);
        $this->assertStringContainsString('--manaselab-text-on-dark:#fff', $css);
        $this->assertStringContainsString('--manaselab-text-on-dark-muted:#c4d6df', $css);
    }

    /**
     * The frame of the sign-in pages reaches the compiled CSS.
     */
    public function test_scss_publishes_the_login_frame(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $selectors = [
            '.manaselab-login-page',
            '.manaselab-login-header__inner',
            '.manaselab-login-header__brand',
            '.manaselab-login-header__back',
            '.manaselab-login__form',
            '.manaselab-login-context__title',
            '.manaselab-login-context__action',
            '#fitem_id_passwordpolicyinfo',
        ];
        foreach ($selectors as $selector) {
            $this->assertStringContainsString($selector, $css, "$selector is missing from the compiled CSS");
        }
    }

    /**
     * The phase track of the dashboard reads down on a phone and across from the medium breakpoint up.
     */
    public function test_scss_turns_the_phase_track_vertical_on_small_screens(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        $this->assertStringContainsString('.manaselab-phase{position:relative;display:grid;', $css);
        $this->assertStringContainsString('.manaselab-phase:not(:last-child)::before{position:absolute;', $css);
        $this->assertMatchesRegularExpression(
            '/@media \(min-width:768px\)\{[^@]*\.manaselab-phase\{display:flex/',
            $css,
            'The horizontal phase track does not reach the compiled CSS inside the medium media query',
        );
    }

    /**
     * The eight subset faces are declared and point at the theme's own font files.
     */
    public function test_scss_declares_the_self_hosted_faces(): void {
        $this->resetAfterTest();

        $css = $this->get_theme_css();

        foreach (self::get_font_filenames() as $filename) {
            $this->assertStringContainsString($filename, $css, "$filename is not referenced by any @font-face");
        }
        // The Boost preset brings faces of its own, so the count is a floor, not an equality.
        $this->assertGreaterThanOrEqual(8, substr_count($css, '@font-face'));
        // No external host: the faces must resolve through the Moodle font server.
        $this->assertStringNotContainsString('fonts.googleapis.com', $css);
        $this->assertStringNotContainsString('fonts.gstatic.com', $css);
    }

    /**
     * Every shipped font file has a name that theme/font.php will serve.
     *
     * A file named outside that pattern fails silently with a 404 and the browser
     * drops to the system font, so the name is worth a test of its own.
     */
    public function test_font_files_are_named_so_font_php_serves_them(): void {
        global $CFG;

        $files = self::get_font_filenames();

        $this->assertCount(8, $files);
        foreach ($files as $filename) {
            $this->assertMatchesRegularExpression('/^[a-z0-9_-]+\.woff2$/', $filename);
            $this->assertFileExists("$CFG->dirroot/theme/manaselab/fonts/$filename");
        }
    }

    /**
     * The names of the woff2 files shipped with the theme.
     *
     * @return string[] File names, without the directory.
     */
    private static function get_font_filenames(): array {
        global $CFG;

        return array_map('basename', glob("$CFG->dirroot/theme/manaselab/fonts/*.woff2"));
    }
}
