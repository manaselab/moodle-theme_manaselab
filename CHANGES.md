# Changelog — theme_manaselab

All notable changes to this plugin are documented here.

## Unreleased

Scaffolding of the theme. Not published yet: the entries below are consolidated
into the first release section when 0.1.0 is tagged.

### Added

- **Installable Boost child theme** — the theme installs on Moodle 5.2, can be
  selected in the theme selector and renders every page exactly like Boost.
- **Runtime stylesheet pipeline** — the CSS is compiled from the theme tokens
  (`scss/pre.scss`), the Boost default preset and the theme components
  (`scss/post.scss`).
- **Six language folders** — `en`, `ru`, `ky`, `tr`, `es` and `ca`, all
  translated. `ru`, `ky` and `tr` are draft translations pending validation by a
  native reviewer.
- **Design tokens** — the ten brand blues, the twelve neutrals, the status
  colours, the EU emblem colours, the ten type steps, the fourteen spacing steps,
  the seven radii, the four tinted shadows and the accessibility floors are
  declared once in `scss/pre.scss`, wired onto the Bootstrap variables and
  republished as `--manaselab-*` custom properties.
- **Self-hosted typefaces** — Montserrat and Open Sans, eight woff2 files split
  by unicode subset, served by `theme/font.php`. No request reaches an external
  CDN. Coverage checked for English, Russian, Kyrgyz and Turkish.
- **Typography layer** — reading line height, heading letter spacing, the
  reading measure and the ten size-step utility classes.
- **Token specimen** — `devtools/specimen.php`, a site-admin-only page that
  renders the palette with its measured contrast ratios, the scales and the
  four-language glyph samples. Development tool, not part of the package.
- **Base components** — buttons, form fields, cards, alerts, status pills,
  taxonomy tags, empty states and loading states. Core, Boost and the plugins
  pick up the shapes and the colours through the Bootstrap variables; the pill,
  the tag, the empty state and the band are components of the theme, with their
  own renderable and template.
- **Accessibility floors** — a three pixel focus outline on every focusable
  element, a 44 pixel floor on icon buttons, small buttons and checkbox rows,
  wrapping button labels and no animation under `prefers-reduced-motion`.
- **State vocabularies** — equipment (available, booked, under maintenance,
  blocked by an event) and calls (draft, coming soon, open, closed, resolved,
  archived). Every state carries a colour, an icon and a word, so it survives
  greyscale.
- **Header** — the platform items (Community, Calls, Training, Space bookings)
  are inserted into the primary navigation in the validated order, each one only
  when its URL is configured, and Dashboard keeps the second place the core
  gives it to signed-in users. Visitors also get a Create account button next to
  Log in. On a narrow screen the bar shows the logo, the language menu and the
  three bar menu.
- **Institutional footer** — the grant number, the funding statement and the
  disclaimer of the funding body on every navigation page, on the institutional
  blue, with the uploaded emblem and an optional contact address. The text comes
  from the language files, so it follows the language of the reader. It is added
  by the theme renderer, without overriding any Boost template.
- **Front page footer** — the front page adds a brand with a logo and a tagline,
  a column of social links, a column that reuses the four navigation URLs of the
  header, and a legal row with the privacy, accessibility and contact links. Each
  part is hidden while it has nothing to show. Both footers carry the funding
  block whole.
- **Settings** — an Institutional footer tab (European Union emblem, contact
  address), a Front page footer tab (logo, four social networks, privacy,
  accessibility and contact pages) and a Navigation tab with the target of each of
  the four header items.

### Notes

- Requires Moodle 5.2 (supported: 5.2 only). Purge the caches after installing.
- The theme stores no personal data and adds no capability, database table or
  scheduled task.
- The header items are hidden until their URL is set in *Site administration →
  Appearance → Manas E-Lab → Navigation*, so a fresh install shows an empty
  primary navigation bar.
- The footer renders without an emblem until one is uploaded, and it is not
  printed on embedded, secure or maintenance pages, which are not navigation
  pages.
- Which of the two footers a page gets depends on the page layout, not on the
  session: only the front page gets the long one.
- The funding statement and the disclaimer are held in English in every language
  file: only the English wording is published by the agency.
