<h1 align="center">Manas E-Lab theme</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-0.1.0-informational" alt="Version">
  <a href="https://moodle.org"><img src="https://img.shields.io/badge/Moodle-5.2-orange?logo=moodle" alt="Moodle"></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/License-GPL--3.0-green" alt="License">
  <a href="https://tresipunt.com"><img src="https://img.shields.io/badge/made%20by-Tresipunt-F84015" alt="Made by Tresipunt"></a>
</p>

<p align="center"><b>The visual system of an entrepreneurship hub, on top of Boost.</b></p>

<p align="center"><b>🇬🇧 English</b> · <a href="README.es.md">🇪🇸 Español</a> · <a href="README.ca.md">Català</a></p>

A child theme of Boost that applies the Manas E-Lab visual system to a Moodle
site and adds its own front page, sign-in and dashboard layouts. It does not
modify the Moodle core, and it does not modify the code or the templates of any
other plugin: the booking catalogue and the tables it uses are restyled with
CSS only.

---

## ✨ What it does

> **Release 0.1.0 is still being built.** The visual system, the typefaces, the
> base components, the header, the institutional footer and the sign-in layout
> are in place; the front page and dashboard layouts and the booking restyle are
> not. Everything listed below is the target; this note disappears when the list
> is true.

- **Mobile-first visual system** — colour, typography, spacing, shape and focus
  tokens declared once as Bootstrap variables and CSS custom properties, so a
  site-wide change is a one-line change.
- **Self-hosted typefaces** — the two families ship inside the theme, split by
  unicode subset, with no request to an external CDN.
- **Own page layouts** — front page, sign-in and dashboard get their own layout
  and template; every other page layout is inherited from Boost.
- **Institutional footer** — grant number, funding statement and disclaimer on
  every navigation page.
- **Accessibility as a gate** — 4.5:1 minimum text contrast, 3 px focus ring on
  every interactive element, 44 px touch targets, and no state signalled by
  colour alone.

## 🧭 Use cases

### A public hub that must look like itself, not like Moodle

A small institution runs a public-facing site whose front page, sign-in screen
and dashboard have been designed outside Moodle. The administrator installs the
theme, selects it, and gets the designed layouts without anybody editing a core
template: the content of the fixed bands is filled in with HTML blocks placed in
the theme's own block regions.

### A site that has to satisfy a funding body's visual requirements

A project funded by a public programme must show an emblem, a grant number and a
legal disclaimer on every page, in every language of the site. The administrator
uploads the emblem in the theme settings and sets the contact address; the theme
renders the footer on every navigation page, taking its text from the language
files, so translating it is a language-pack job and not an HTML edit.

### A multilingual site with no reliable access to public CDNs

A site whose users read Cyrillic, Cyrillic-extended and Latin-extended
alphabets cannot depend on fonts served from a third-party CDN. The theme ships
the font files itself, one per family and unicode subset, so glyph coverage does
not depend on an external network.

## ⚙️ How it works

- It is a **child theme of Boost**: it declares Boost as its parent and inherits
  every page layout it does not redefine, so a Boost update reaches most pages
  with no work.
- The stylesheet is compiled at runtime from three pieces: the theme tokens, the
  Boost default preset, and the theme components.
- The theme adds **no capability, no database table and no scheduled task**. Its
  settings are site settings.
- Removing it is a matter of selecting another theme: nothing else on the site
  depends on it.

## 📋 Requirements

| Requirement | Version |
|---|---|
| Moodle | 5.2 |
| PHP | 8.3+ |
| Other plugins | Boost (bundled with Moodle). The booking restyling only applies if `mod_booking` and `local_wunderbyte_table` are installed; the theme works without them. |

## 🚀 Installation

1. Copy the code into `public/theme/manaselab/`.
2. Complete the installation from **Site administration › Notifications** (or on
   the command line: `php admin/cli/upgrade.php --non-interactive`).
3. Purge the caches (**Site administration › Development › Purge caches** or
   `php admin/cli/purge_caches.php`).
4. Select the theme in **Site administration › Appearance › Theme selector**.

## 🔧 Settings

**Site administration › Appearance › Custom theme settings › Manas E-Lab**

### Institutional footer

What every page of the site shows below the content.

| Setting | What it does |
|---|---|
| European Union emblem | Image shown in the footer. Upload the negative (white text) file: the footer surface is dark. Until a file is uploaded the footer renders the text only. |
| Contact email address | Address the footer invites the reader to write to. Empty removes the contact line, not the footer. |

The grant number, the funding statement and the disclaimer are not settings:
they are language strings, so they follow the language of the reader and cannot
be edited into something the funding body did not approve.

### Front page footer

The front page carries a longer footer, which adds a brand, two columns of links
and a legal row above the funding block. Every one of these is hidden while it is
empty, so the front page footer degrades to the institutional one on a fresh
install.

| Setting | What it does |
|---|---|
| Front page footer logo | Logo shown on a white panel. Empty means no brand block. |
| Facebook, Instagram, LinkedIn, YouTube | Address of each profile. The whole column disappears when none is set. |
| Community URL | The community area (forums, groups). |
| Calls URL | The listing of calls. |
| Training URL | The listing of training spaces. |
| Space bookings URL | The booking activity of the Manas Makers Lab. |
| Privacy policy URL | Linked from the legal row. Empty hides the link. |
| Accessibility statement URL | Linked from the legal row. Empty hides the link. |
| Contact page URL | Linked from the legal row. Empty falls back to writing to the contact email address. |

The four platform addresses build the *Platform* column of this footer, which
also carries a sign-in link for visitors only. Both an absolute address and one
relative to the site root (for example `/mod/booking/view.php?id=12`) are
accepted, and an empty one drops its link.

There is no colour or typeface setting on purpose: the visual system is closed
by contrast, and a setting would allow it to be broken.

### The header items are not a setting of the theme

The four items of the platform in the header are **custom menu items of the
site**, configured in *Site administration › Appearance › Advanced theme
settings › Custom menu items*
(`/admin/settings.php?section=themesettingsadvanced`). The theme adds nothing to
the navigation bar. The format is `text|url|title|languages`, one line per item
and per language:

```
Community|/mod/forum/index.php||en
Calls|/course/index.php||en
Training|/course/||en
Space bookings|/mod/booking/||en
Comunidad|/mod/forum/index.php||es
Convocatorias|/course/index.php||es
```

Two consequences worth knowing:

- Custom menu items are appended **after** the items of the core, Site
  administration included. A member reads Dashboard · Community · Calls ·
  Training · Space bookings, which is the validated order; an administrator
  reads Site administration in the middle of that list.
- The label of each item is typed into this setting, so it lives in the database
  and is not part of the theme package: installing the theme on another site does
  not bring the header with it.

**Visitors see no menu at all.** The public header of the design is brand,
language, Log in and Create account, and neither custom menu items nor the core
items can be limited to signed-in users, so the theme hides the whole primary
menu (and its mobile burger) by CSS while there is no session.

## 🗑️ Uninstalling

Select another theme in the theme selector and uninstall the plugin from **Site
administration › Plugins › Plugins overview**. The theme stores no data of its
own, so nothing is left behind; files uploaded to its settings are removed with
the plugin.

## 🛠️ Development

- The stylesheet is compiled by Moodle at runtime, not built with Grunt. Editing
  `scss/` requires a cache purge, or `$CFG->themedesignermode = 1` while working.
- `scss/pre.scss` is compiled **before** the Boost preset (that is where
  Bootstrap variables are overridden) and `scss/post.scss` **after** it.
- The six language folders are translated. `ru`, `ky` and `tr` are draft
  translations pending validation by a native reviewer. No visible string is ever
  written in a template.
- **The theme does not touch the primary navigation in PHP.** It registers no
  `primary_extend` callback and leaves `$THEME->removedprimarynavitems` empty, so
  it neither adds nor hides a node. The four platform items are custom menu items
  of the site (see above) and which of the core items appear (Site home,
  Dashboard, My courses) is the administrator's decision, under *Site
  administration → Appearance → Navigation*. The one exception is visual and
  session-wide, not per node: `_navbar.scss` hides the whole primary menu and its
  mobile burger for visitors (`.notloggedin`), because the public header of the
  design carries no menu. The only hook the theme keeps is
  `before_http_headers`, which puts the notice screens of the sign-in flow on the
  sign-in layout.
- **The header extends the Boost renderer.** `theme_manaselab\output\core_renderer`
  extends `theme_boost\output\core_renderer`, not `\core_renderer`, so the five
  methods Boost overrides keep working. It adds the Create account button through
  `navbar_plugin_output()`.
- **The language menu of the bar belongs to the theme.** The core exports one for
  visitors only and files it inside the user menu as soon as there is a session;
  the platform wants it in the bar in both cases and in the shape of the validated
  design, a globe with the language being read and a row per language with its
  name and its code. So `navbar_plugin_output()` prints
  `theme_manaselab\output\components\language_menu` for everyone, and
  `templates/theme_boost/language_menu.mustache` empties the copy of the core so
  the bar carries one menu and only one. Which languages the menu offers, and
  whether there is a menu at all, is still answered by `\core\output\language_menu`:
  on a site with a single translation, or with the language menu switched off,
  nothing is printed. The sign-in header uses the same component. In the bar the
  menu opens the group on the right, ahead of the edit switch: the renderer puts
  it ahead of the bell and the message drawer that the core drops into the same
  slot, and `order: -1` carries it past the switch, which Boost prints before the
  slot.
- **The language entry of the user menu is left alone.** A member sees the
  language in the bar and inside the user menu. The core builds that submenu
  with a `uniqid()`, so hiding it would mean a selector that depends on the
  position of the item in the list; a duplicate entry in a dropdown is cheaper
  than a rule that breaks the day the core reorders that menu.
- **The institutional footer is printed by a renderer method.**
  `core_renderer::standard_after_main_region_html()` calls its parent and appends
  the footer, which Boost prints below `#page` in the drawers, columns1 and
  columns2 layouts — every navigation page. The alternative, overriding
  `theme_boost/footer.mustache`, would mean merging a Boost partial on every
  update. Embedded, secure and maintenance pages do not print that slot and are
  deliberately left without a footer; the sign-in layout includes it itself.
- **The footer is a labelled section, not a `footer` element.** The Boost drawers
  layout already prints one `contentinfo` landmark, the footer popover, and a
  second one is a landmark duplicate.
- **Which of the two footers is used depends on the page, not on the session.**
  `pagelayout === 'frontpage'` gets the full one; everything else, including the
  sign-in screens, gets the compact one. Both carry the funding block whole: the
  disclaimer is required on every page, so the compact footer does not shorten it.
- **The two texts of the funding body stay in English in every language file.**
  Only the English wording is published by the agency; translating it is not the
  theme's call. The rest of the footer follows the language of the reader.
- **The sign-in layout replaces the split screen of Boost.** `layout/login.php`
  renders `theme_manaselab/login`: a slim header, the form of the core, a context
  panel and the institutional footer, in one column. Boost's decorative left panel
  and its marketing figures are simply not rendered; none of its templates is
  overridden. `login/confirm.php` runs on the inherited layout and is restyled by
  CSS alone.
- **The context panel is chosen by page type.** `login-index`, `login-signup` and
  `login-forgot_password` each get their own text and action; any other page on
  this layout (multi-factor authentication, age verification) gets the form on its
  own. On the sign-in page the action disappears when self registration is closed,
  and the explanation of the platform stays.
- **The language menu inside the sign-in form is hidden by CSS.** The core prints
  one there and the header of the layout carries another on all five screens; the
  one that is kept is the one that is present on every screen.
- **One `!important` in `scss/manaselab/_navbar.scss`.** Boost's brand carries the
  `d-none` utility below 768px, whose `display: none` is `!important`, so showing
  the logo on a narrow screen cannot be done without it. Marked with a comment.

```bash
# Unit tests
vendor/bin/phpunit --filter theme_manaselab

# Acceptance tests
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Licence

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat and Open Sans are distributed under the SIL Open Font License 1.1.
