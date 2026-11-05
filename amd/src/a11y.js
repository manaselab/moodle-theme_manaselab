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
 * Accessibility attributes the theme adds to markup it does not own.
 *
 * The sign-up form is a form of the core and the search of the booking catalogue
 * is a template of local_wunderbyte_table. The theme overrides neither: it only
 * adds attributes once the page is there, and it never changes a value, a name or
 * the behaviour of a control. The one exception is the empty choice of the
 * required profile menus of the sign-up form, which the core loses (see
 * {@link addEmptyChoice}).
 *
 * @module     theme_manaselab/a11y
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {string} Search fields of the tables of local_wunderbyte_table. */
const SEARCH_SELECTOR = 'input[name^="search-"]:not([aria-label]):not([aria-labelledby])';

/** @var {Object} Purpose of each field of the sign-up form, by id. */
const SIGNUP_FIELDS = {
    'id_username': {autocomplete: 'username', autocapitalize: 'none'},
    'id_password': {autocomplete: 'new-password'},
    'id_email': {type: 'email', inputmode: 'email', autocomplete: 'email'},
    'id_email2': {type: 'email', inputmode: 'email', autocomplete: 'email'},
    'id_firstname': {autocomplete: 'given-name'},
    'id_lastname': {autocomplete: 'family-name'},
    'id_city': {autocomplete: 'address-level2'},
    'id_country': {autocomplete: 'country'},
};

/**
 * Gives every search field of a booking table an accessible name.
 *
 * The table can draw its search after the page has loaded, so new fields are
 * labelled as they appear.
 *
 * @param {string} label Accessible name of the field, already translated.
 */
export const labelSearch = (label) => {
    const apply = () => {
        document.querySelectorAll(SEARCH_SELECTOR).forEach((field) => {
            field.setAttribute('aria-label', label);
        });
    };

    apply();
    new MutationObserver(apply).observe(document.body, {childList: true, subtree: true});
};

/** @var {string} Required menus of the custom profile fields of the sign-up form. */
const REQUIRED_MENU_SELECTOR = 'select[name^="profile_field_"][aria-required="true"]';

/**
 * Puts back the empty choice of the required profile menus of the sign-up form.
 *
 * The core builds it ("Choose...") but profile_get_signup_fields() drops it again when
 * it reads the settings of the field (profile_field_menu::get_field_config_for_external()),
 * so the menu comes with its first option chosen and whoever does not open it sends that
 * option. With the empty choice back, the required rule of Moodle asks for a real answer.
 * A menu the server drew with a chosen option (the form came back with an error) is left
 * as it is.
 *
 * @param {string} label Text of the empty choice, already translated.
 */
const addEmptyChoice = (label) => {
    document.querySelectorAll(REQUIRED_MENU_SELECTOR).forEach((menu) => {
        const options = Array.from(menu.options);
        if (options.some((option) => option.value === '' || option.defaultSelected)) {
            return;
        }
        menu.insertBefore(new Option(label, '', true, true), menu.firstChild);
    });
};

/**
 * Tells a phone what each field of the sign-up form is for, and ties the password rules to the password.
 *
 * @param {string} chooseLabel Text of the empty choice of the required profile menus, already translated.
 */
export const enhanceSignup = (chooseLabel) => {
    if (chooseLabel) {
        addEmptyChoice(chooseLabel);
    }

    Object.entries(SIGNUP_FIELDS).forEach(([id, attributes]) => {
        const field = document.getElementById(id);
        if (!field) {
            return;
        }
        Object.entries(attributes).forEach(([name, value]) => {
            if (name === 'type' && field.type !== 'text') {
                return;
            }
            field.setAttribute(name, value);
        });
        // An email field would bring the validation of the browser along; the form keeps the one of Moodle.
        if (attributes.type === 'email' && field.form) {
            field.form.noValidate = true;
        }
    });

    const policy = document.querySelector('[data-name="passwordpolicyinfo"]');
    const password = document.getElementById('id_password');
    if (policy && password) {
        policy.id = policy.id || 'manaselab-passwordpolicy';
        const described = (password.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
        if (!described.includes(policy.id)) {
            described.push(policy.id);
            password.setAttribute('aria-describedby', described.join(' '));
        }
    }
};
