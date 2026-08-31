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

namespace theme_manaselab\output\components;

use coding_exception;
use core\output\named_templatable;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\url;
use theme_manaselab\manaselab;

/**
 * Context panel of the sign-in and sign-up pages.
 *
 * Whoever follows a link straight into the form has never seen the front page,
 * so the panel says what the platform is and offers the one action the page does
 * not: registering from the sign-in form, signing in from the sign-up form.
 *
 * Its text depends on the page type, which is the only thing that tells the three
 * pages of the sign-in layout apart.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class login_context implements named_templatable, renderable, templatable {
    /** @var string Page type of the sign-in form. */
    public const PAGE_LOGIN = 'login-index';

    /** @var string Page type of the sign-up form. */
    public const PAGE_SIGNUP = 'login-signup';

    /** @var string Page type of the password recovery form. */
    public const PAGE_FORGOT = 'login-forgot_password';

    /**
     * @var array<string, string> Page types the panel has text for, mapped to their string suffix.
     *
     * Any other page of the sign-in layout (multi-factor authentication, age
     * verification, Shibboleth) gets the form on its own, with no panel.
     */
    public const PAGES = [
        self::PAGE_LOGIN => 'index',
        self::PAGE_SIGNUP => 'signup',
        self::PAGE_FORGOT => 'forgot',
    ];

    /**
     * Constructor.
     *
     * @param  string $pagetype  One of the keys of self::PAGES.
     * @param  bool   $cansignup Whether the site accepts self registration right now.
     * @throws coding_exception If the panel has no text for the page type.
     */
    public function __construct(
        /** @var string One of the keys of self::PAGES. */
        private readonly string $pagetype,
        /** @var bool Whether the site accepts self registration right now. */
        private readonly bool $cansignup = false,
    ) {
        if (!self::is_supported($this->pagetype)) {
            throw new coding_exception("Unknown Manas E-Lab sign-in page type: {$this->pagetype}");
        }
    }

    /**
     * Whether the panel has text for a page of the sign-in layout.
     *
     * @param  string $pagetype The page type to look up.
     * @return bool             True when the page type is one of self::PAGES.
     */
    public static function is_supported(string $pagetype): bool {
        return array_key_exists($pagetype, self::PAGES);
    }

    /**
     * Name of the template that renders the panel.
     *
     * @param  renderer_base $output The renderer.
     * @return string                Template name.
     */
    public function get_template_name(renderer_base $output): string {
        return 'theme_manaselab/components/login_context';
    }

    /**
     * Exports the panel for its template.
     *
     * @param  renderer_base $output The renderer.
     * @return array                 Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $page = self::PAGES[$this->pagetype];
        // The sign-in page offers registration, so it loses its action when the
        // site does not accept it; the other two lead back to a page that always exists.
        $hasaction = $this->pagetype !== self::PAGE_LOGIN || $this->cansignup;
        $target = $this->pagetype === self::PAGE_LOGIN ? '/login/signup.php' : '/login/index.php';

        return [
            'pagetype' => $this->pagetype,
            'title' => get_string("login_context_{$page}_title", manaselab::COMPONENT),
            'text' => get_string("login_context_{$page}_text", manaselab::COMPONENT),
            'hasaction' => $hasaction,
            'actionlabel' => get_string("login_context_{$page}_action", manaselab::COMPONENT),
            'actionurl' => (new url($target))->out(false),
        ];
    }
}
