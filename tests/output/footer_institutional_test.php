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
use core\output\renderer_base;
use theme_manaselab\manaselab;
use theme_manaselab\output\components\footer_institutional;

/**
 * Unit tests for the institutional footer of the Manas E-Lab theme.
 *
 * @package    theme_manaselab
 * @category   test
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_manaselab\output\components\footer_institutional
 * @covers     \theme_manaselab\manaselab::get_contact_email
 * @covers     \theme_manaselab\manaselab::get_social_links
 * @covers     \theme_manaselab\manaselab::get_platform_links
 * @covers     \theme_manaselab\manaselab::get_legal_links
 */
final class footer_institutional_test extends advanced_testcase {
    /**
     * The renderer the component is exported against.
     *
     * @return renderer_base The core renderer.
     */
    private function get_renderer(): renderer_base {
        global $PAGE;

        return $PAGE->get_renderer('core');
    }

    /**
     * Both variants state the grant number, the funding statement and the disclaimer.
     *
     * The funding body requires them on every page, so neither variant may drop them.
     */
    public function test_the_funding_requirements_are_exported(): void {
        $this->resetAfterTest();

        foreach (footer_institutional::VARIANTS as $variant) {
            $footer = new footer_institutional($variant, null, manaselab::DEFAULT_CONTACT_EMAIL);
            $context = $footer->export_for_template($this->get_renderer());

            $this->assertStringContainsString(manaselab::EU_GRANT_NUMBER, $context['grant']);
            $this->assertStringContainsString(manaselab::EU_GRANT_NUMBER, $context['funding']);
            $this->assertStringContainsString('EACEA', $context['disclaimer']);
            $this->assertSame(get_string('footer_heading', 'theme_manaselab'), $context['heading']);
        }
    }

    /**
     * A variant outside the two of the visual system is a coding error.
     */
    public function test_an_unknown_variant_is_rejected(): void {
        $this->resetAfterTest();

        $this->expectException(coding_exception::class);
        new footer_institutional('gigantic');
    }

    /**
     * With no emblem uploaded the footer still renders, without an image.
     */
    public function test_the_footer_survives_a_missing_emblem(): void {
        $this->resetAfterTest();

        $context = (new footer_institutional())->export_for_template($this->get_renderer());

        $this->assertFalse($context['hasemblem']);
        $this->assertNull($context['emblemurl']);
        $this->assertNotEmpty($context['emblemalt']);
    }

    /**
     * An uploaded emblem is exported with its text alternative.
     */
    public function test_an_uploaded_emblem_is_exported(): void {
        $this->resetAfterTest();

        $context = (new footer_institutional(emblemurl: '//example.org/emblem.png'))
            ->export_for_template($this->get_renderer());

        $this->assertTrue($context['hasemblem']);
        $this->assertSame('//example.org/emblem.png', $context['emblemurl']);
        $this->assertSame(get_string('footer_emblem_alt', 'theme_manaselab'), $context['emblemalt']);
    }

    /**
     * The contact line only appears in the compact footer, and only with an address.
     */
    public function test_the_contact_line_is_optional(): void {
        $this->resetAfterTest();

        $with = (new footer_institutional(contactemail: 'elab@example.org'))
            ->export_for_template($this->get_renderer());
        $without = (new footer_institutional(contactemail: ''))
            ->export_for_template($this->get_renderer());

        $this->assertTrue($with['hascontact']);
        $this->assertSame('elab@example.org', $with['contactemail']);
        $this->assertFalse($without['hascontact']);
    }

    /**
     * The compact footer drops every extra part of the front page one.
     */
    public function test_the_compact_variant_carries_nothing_extra(): void {
        $this->resetAfterTest();

        $context = (new footer_institutional(
            variant: footer_institutional::VARIANT_COMPACT,
            logourl: '//example.org/logo.png',
            tagline: 'Ignored',
            sociallinks: [['label' => 'Facebook', 'url' => 'https://example.org/f']],
            platformlinks: [['label' => 'Calls', 'url' => 'https://example.org/c']],
            legallinks: [['label' => 'Privacy', 'url' => 'https://example.org/p']],
        ))->export_for_template($this->get_renderer());

        $this->assertFalse($context['isfull']);
        foreach (['haslogo', 'hastagline', 'hassocial', 'hasplatform', 'haslegal'] as $key) {
            $this->assertFalse($context[$key], "$key should be off in the compact footer");
        }
        $this->assertSame([], $context['legallinks']);
    }

    /**
     * The front page footer carries the brand, the columns and the legal row.
     */
    public function test_the_full_variant_carries_the_front_page_parts(): void {
        $this->resetAfterTest();

        $context = (new footer_institutional(
            variant: footer_institutional::VARIANT_FULL,
            contactemail: 'elab@example.org',
            logourl: '//example.org/logo.png',
            logoalt: 'Manas E-Lab',
            tagline: 'A tagline',
            sociallinks: [['label' => 'Facebook', 'url' => 'https://example.org/f']],
            platformlinks: [['label' => 'Calls', 'url' => 'https://example.org/c']],
            legallinks: [['label' => 'Privacy', 'url' => 'https://example.org/p']],
        ))->export_for_template($this->get_renderer());

        $this->assertTrue($context['isfull']);
        foreach (['haslogo', 'hastagline', 'hassocial', 'hasplatform', 'haslegal'] as $key) {
            $this->assertTrue($context[$key], "$key should be on in the front page footer");
        }
        // The contact is a link of the legal row here, not a line of its own.
        $this->assertFalse($context['hascontact']);
        $this->assertNotEmpty($context['legal']);
        $this->assertCount(1, $context['legallinks']);
    }

    /**
     * An empty column of the front page footer is not rendered at all.
     */
    public function test_the_full_variant_hides_the_columns_it_has_no_data_for(): void {
        $this->resetAfterTest();

        $context = (new footer_institutional(variant: footer_institutional::VARIANT_FULL))
            ->export_for_template($this->get_renderer());

        $this->assertTrue($context['isfull']);
        $this->assertFalse($context['haslogo']);
        $this->assertFalse($context['hassocial']);
        $this->assertFalse($context['hasplatform']);
    }

    /**
     * The links of the front page footer come from the settings, and empty ones are skipped.
     */
    public function test_the_links_are_built_from_the_settings(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $this->assertSame([], manaselab::get_social_links());

        set_config('social_facebook_url', 'https://example.org/facebook', 'theme_manaselab');
        set_config('social_youtube_url', 'https://example.org/youtube', 'theme_manaselab');
        $social = manaselab::get_social_links();

        $this->assertCount(2, $social);
        $this->assertSame(get_string('social_facebook', 'theme_manaselab'), $social[0]['label']);
        $this->assertSame(get_string('social_youtube', 'theme_manaselab'), $social[1]['label']);

        // Contact falls back to the address of the institutional footer.
        $legal = manaselab::get_legal_links();
        $this->assertCount(1, $legal);
        $this->assertSame('mailto:' . manaselab::DEFAULT_CONTACT_EMAIL, $legal[0]['url']);

        set_config('privacy_url', 'https://example.org/privacy', 'theme_manaselab');
        $this->assertCount(2, manaselab::get_legal_links());
    }

    /**
     * A member is not offered a link to the sign-in form.
     */
    public function test_the_platform_column_drops_the_sign_in_link_for_a_member(): void {
        $this->resetAfterTest();

        set_config('nav_calls_url', '/course/index.php', 'theme_manaselab');

        $this->setUser(null);
        $this->assertCount(2, manaselab::get_platform_links());

        $this->setUser($this->getDataGenerator()->create_user());
        $links = manaselab::get_platform_links();
        $this->assertCount(1, $links);
        $this->assertSame(get_string('nav_calls', 'theme_manaselab'), $links[0]['label']);
    }

    /**
     * The contact address falls back to the address of the project until it is set.
     */
    public function test_the_contact_address_has_a_default(): void {
        $this->resetAfterTest();

        $this->assertSame(manaselab::DEFAULT_CONTACT_EMAIL, manaselab::get_contact_email());

        set_config('contact_email', 'someone@example.org', 'theme_manaselab');
        $this->assertSame('someone@example.org', manaselab::get_contact_email());

        set_config('contact_email', '', 'theme_manaselab');
        $this->assertSame('', manaselab::get_contact_email());
    }
}
