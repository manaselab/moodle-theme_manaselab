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
> base components and the header are in place; the front page, sign-in and
> dashboard layouts, the institutional footer and the booking restyle are not.
> Everything listed below is the target; this note disappears when the list is
> true.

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
- Language folders other than `en`, `es` and `ca` currently hold the English
  text as a placeholder until the translations arrive. No visible string is ever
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
