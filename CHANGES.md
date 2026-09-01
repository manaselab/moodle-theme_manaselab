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
- **Header** — visitors get a Create account button next to Log in, which
  disappears once signed in or when self registration is off. On a narrow screen
  the bar keeps the logo, the language menu and the three bar menu. The items of
  the platform are not added by the theme: they are custom menu items of the
  site.
- **Language menu** — a globe, the language being read, and a row per language
  with its name in its own language on the left and its code on the right. It is
  in the bar for everyone, which the core does not do on its own: the core prints
  a menu of its own for visitors only and files it inside the user menu as soon
  as there is a session. It opens the group on the right of the bar, ahead of the
  edit switch. Signed in, the language is reachable from the bar and from the
  user menu both. The same menu heads the sign-in screens.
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
  address) and a Front page footer tab (logo, four social networks, the four
  addresses of the Platform column, privacy, accessibility and contact pages).
- **Sign-in layout** — sign in, sign up and password recovery get their own
  layout: a slim header with the site brand, the language menu and a way back to
  the public site; the form of the core in a card; a context panel; and the
  institutional footer. One column at every width, with the form first in the
  focus order.
- **Sign-in context panel** — says what the platform is to whoever arrives
  straight at the form, and offers the action the page itself lacks: creating an
  account from the sign-in form, signing in from the sign-up and recovery forms.
  Its text is chosen by page type and lives in the language files.
- **Sign-in states in the system tone** — the credential error and the
  information message of the core carry the icon and the tone of the visual
  system, the password rules are shown as a hint block before anything is typed,
  and the notice pages (account pending, recovery email sent, already confirmed)
  are rendered inside the same card.
- **Front page layout** — the public front page gets its own layout and template:
  a stack of full width bands, capped at 1200px with the side margins of the
  visual system, in the validated order — hero, open calls, what Manas E-Lab is,
  learning spaces, project showcase, this month and news, institutional footer.
- **Three block regions of the theme on the front page** — *Front page: hero*,
  *Front page: what Manas E-Lab is* and *Front page: this month and news*, so the
  consortium edits those bands with HTML blocks and the calendar and announcement
  blocks of Moodle, side by side from 1024px.
- **Three cards for the front page** — call, learning space and project, each
  with an optional image, a state or a taxonomy label, rows of detail and one
  action. Grids of three or four columns on a wide screen, one column below
  600px.
- **Validated empty states on the front page** — open calls, learning spaces and
  the project showcase each say what will appear there, with no action button, so
  the page is complete before there is any data.
- **The open calls band reads real data** — a data layer in `classes/models/`
  reads the courses the site has classified as calls with its course custom
  fields (`spacetype`, `callstatus`, `callopens`, `callcloses`), groups them by
  state in the configured order and orders each group by the day it opens. Only
  visible courses are read and no session, enrolment or role is consulted: the
  band is public.
- **Two front page settings** — which states of a call reach the page and in
  which order (`open,soon,closed` by default), and how many cards the band shows
  (6 by default). Beyond that number the band offers a *See all calls* link,
  which only appears when the Calls URL of the front page footer is set.
- **Cover treatment for the call card** — the course summary image fills the
  card and the state, the name and the two dates sit on a veil of the
  institutional blue. The veil never opens past 72%, so white text keeps 5.84:1
  over the brightest image a manager could upload. Only an open call carries the
  *Read the call* button, which has a solid white face with the action blue on
  it, and its accessible name carries the name of the call.
- **The learning spaces band reads real data** — the same data layer reads the
  courses the site has classified as training spaces, in alphabetical order, and
  its card shows the course summary image, the name, the summary cut at two lines,
  how many units the course has and the languages it is taught in. A unit is an
  activity a visitor would see listed: not hidden, not in a hidden section and not
  stealth. They are read with `get_fast_modinfo()`, and the count is the same for
  everybody, since the band is public. Only visible courses are read and no session, enrolment or role is
  consulted.
- **A fifth course custom field, `spacelangs`** — the languages a space is taught
  in, written as a comma separated list of the keys `en`, `ru`, `ky` and `tr`. The
  names are printed in their own language — English, Русский, Кыргызча, Türkçe —
  and are never translated.
- **A third front page setting** — how many learning spaces the band shows, 6 by
  default. This band offers no link to the rest.

### Changed

- **The header is configuration, not code.** The theme no longer inserts the four
  platform items into the primary navigation: the `primary_extend` callback and
  the Navigation settings tab are gone, and the items are configured as custom
  menu items of the site (*Appearance → Advanced theme settings → Custom menu
  items*), one line per item and per language. A member reads Dashboard ·
  Community · Calls · Training · Space bookings, the validated order; an
  administrator reads Site administration in the middle, because Moodle appends
  custom menu items after the items of the core.
- **The four platform URLs moved to the Front page footer tab**, which is the only
  part of the theme that still reads them, for the Platform column. The setting
  names are unchanged, so values already entered are kept.
- **Visitors get no menu in the header.** The public header of the design is
  brand, language, Log in and Create account; the primary menu and its mobile
  burger are hidden by CSS while there is no session, since neither custom menu
  items nor the core items can be limited to signed-in users.

### Notes

- Requires Moodle 5.2 (supported: 5.2 only). Purge the caches after installing.
- The theme stores no personal data and adds no capability, database table or
  scheduled task.
- A fresh install shows only the navigation items of the core: the items of the
  platform have to be written into *Site administration → Appearance → Advanced
  theme settings → Custom menu items*, and the addresses of the Platform column
  of the front page footer into the Front page footer tab of the theme.
- The footer renders without an emblem until one is uploaded, and it is not
  printed on embedded, secure or maintenance pages, which are not navigation
  pages.
- Which of the two footers a page gets depends on the page layout, not on the
  session: only the front page gets the long one.
- The funding statement and the disclaimer are held in English in every language
  file: only the English wording is published by the agency.
- The sign-in layout does not render the decorative panel of Boost, so the
  `loginwelcome*` and `loginstat*` strings of the core are no longer shown. No
  Boost template is overridden to achieve it.
- The language menu the core prints inside the sign-in form is hidden: the header
  of the layout carries one on every screen of the flow.
- Multi-factor authentication and age verification also run on this layout and
  get the form on its own, without a context panel.
- The two native blocks of the front page band — Upcoming events and Latest
  announcements — are restyled with CSS only, and only inside that band. The one
  exception is the date box of an event: the core prints the date as a single
  string, so `core_calendar/upcoming_mini` is overridden to put the day and the
  month where the activity icon was. It is the only template of the core the theme
  overrides, and it changes nothing but that element.
- The project showcase band still ships with an empty array: its data layer is a
  separate piece of work, so it shows its empty state.
- `spacelangs` is a short text field, not a multi-select: Moodle has no
  multi-select course field type. A key the theme does not know is dropped, so a
  typo takes that language off the card and leaves the rest. A drop-down menu
  holding one of the four keys is read too.
- The learning space card carries no modality label (*Self-paced*, *Makerspace*),
  which the prototype shows: no custom field holds that information yet.
- The five course custom fields the front page bands read are created by the
  site, in a category named *Manas E-Lab*, not by the theme. Their options are
  stored as neutral English keys and translated by the theme, so renaming an
  option in the field definition takes the course out of the band. Until the
  fields exist the band shows its empty state.
- On the front page the page header of the core — the site name, the welcome
  message and the front page settings menu — and the secondary navigation are
  printed only for whoever can edit the page. Whatever *Front page settings* is
  configured to show is printed for everyone, in a band of its own at the end of
  the page; leaving those settings empty gives the page of the design.
- The front page layout does not render the course index drawer: the front page
  is the site course, where the core never builds one.
