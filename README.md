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
| Privacy policy URL | Linked from the legal row. Empty hides the link. |
| Accessibility statement URL | Linked from the legal row. Empty hides the link. |
| Contact page URL | Linked from the legal row. Empty falls back to writing to the contact email address. |

The *Platform* column reuses the four navigation URLs of the header, so an area
of the platform is configured once, and adds a sign-in link for visitors only.

### Navigation

The target of each of the four platform items of the header. An item with an
empty URL is not shown, so the header can be built up as the areas of the
platform go live.

| Setting | What it points at |
|---|---|
| Community URL | The community area (forums, groups). |
| Calls URL | The listing of calls. |
| Training URL | The listing of training spaces. |
| Space bookings URL | The booking activity of the Manas Makers Lab. |

Both an absolute address and one relative to the site root (for example
`/mod/booking/view.php?id=12`) are accepted.

There is no colour or typeface setting on purpose: the visual system is closed
by contrast, and a setting would allow it to be broken.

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
- **Navigation lives in the theme.** `db/hooks.php` registers a callback on
  `\core\hook\navigation\primary_extend` that inserts the four platform items in
  the required order. It is unusual for a theme to carry navigation logic; it is
  the only way to place an item *before* the Dashboard node of the core, because
  `$CFG->custommenuitems` always appends. The callback returns immediately when
  another theme is in use.
- **The theme adds items, it never hides them.** Which of the core items appear
  (Site home, Dashboard, My courses) is the administrator's decision, under *Site
  administration → Appearance → Navigation*. The theme deliberately leaves
  `$THEME->removedprimarynavitems` empty instead of overriding that choice.
- **The header extends the Boost renderer.** `theme_manaselab\output\core_renderer`
  extends `theme_boost\output\core_renderer`, not `\core_renderer`, so the five
  methods Boost overrides keep working. It adds the Create account button through
  `navbar_plugin_output()`.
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
