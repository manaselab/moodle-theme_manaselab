# Changelog — theme_manaselab

All notable changes to this plugin are documented here.

## Unreleased

### Compatibility

- **Moodle 5.3** - `supported` widened to [502, 503] after checking the theme on Moodle
  5.3.1+ (USJMANAS-78): upgrade, PHPUnit and the main pages. The Boost dark mode is not
  supported: keep `theme_boost/enablecolourmodes` off.

### Changed

- **Front page bands turn into a slider when they overflow** — the open calls,
  learning spaces and project showcase bands keep their cards per row (three, three
  and four). When a band has more cards than fit in one row, it becomes a row that
  scrolls sideways with an arrow on each side, one view at a time; otherwise it stays
  a grid. Without JavaScript the row scrolls by hand. Each card is announced with its
  position ("2 of 7") (`classes/output/components/card_slider.php`,
  `amd/src/card_slider.js`, `scss/manaselab/components/_slider.scss`).
- **My bookings in every dashboard** — the central *My bookings* section, which
  reads `local_tipbooking`, is no longer only for mentors: every variant of the
  dashboard shows it. The *My bookings* piece of the drawer stays.
- **The dashboard reads the bookings from `local_tipbooking`** — the bookings of the
  reader, the bookings of the day for the managers and the *My bookings* piece of the
  drawer no longer read the booking activity of `mod_booking` but the bookable spaces
  of `local_tipbooking`, when it is installed (`classes/models/reservation.php`). A row
  shows the space, the day and the hours; *Today in the laboratory* adds who booked,
  and the places of the old options are gone. The links lead to the showcase, to *My
  bookings* and to the management of the spaces. The manager dashboard is for whoever
  holds `local/tipbooking:manage` at site level instead of
  `mod/booking:updatebooking` on the activity (`classes/models/variant.php`).
- **The *Dashboard* setting is gone** — the booking activity of the laboratory
  (`dashboard_booking_cmid`) is no longer needed: its settings page, its strings in
  every language and the string of the places are removed. The upgrade to 2026112400
  deletes the stored value and, when the *Space bookings URL* still points to
  `mod_booking`, moves it to the showcase (`db/upgrade.php`). The accessibility fixes of
  the pages of `mod_booking` stay until the module is uninstalled.

- **Menu items with children open on hover** — the main menu now has items with a
  second level (Training › Training, Mentoring). On a device with a mouse the
  submenu opens when the pointer is over the item; a click and the keyboard open
  it as before, and touch screens keep the click (`scss/manaselab/_navbar.scss`).
- **Project cards on the home page link to their course** — each card in the
  projects band ends with an "Open project" button (outline, as on the space
  cards; strings `card_project_action` and `card_project_action_name` in every
  language) that opens the course holding the project. The button is the only link
  of the card and its accessible name carries the project name; the sector tag moves
  from the footer to the end of the body (`.manaselab-card__sector`). A visitor who cannot
  enter the course gets the usual login or enrolment page. The dashboard project
  cards keep the link on the title (`classes/models/project.php` gets `get_url()`,
  `classes/output/components/card_project.php`, `templates/components/card_project.mustache`,
  `classes/output/frontpage_view.php`, `scss/manaselab/components/_card.scss`).
- **Course custom fields hidden on the enrolment page** — the course box of
  `/enrol/index.php` listed every course custom field visible to everyone (space
  type, project stage and sector, project profile...) as raw data. The page now hides
  that list; the fields keep their visibility because the theme cards and the
  course listings still read them (`scss/manaselab/_enrol.scss`).

### Fixed

- **Programme image in the catalogue list** (`/enrol/programs/catalogue/index.php`) —
  the plugin floated the image to the right, so a large image pushed the title and
  summary aside. The plugin writes the box in PHP with the image and the text parts
  as loose siblings (no template or renderer to override), so each box is now a CSS
  grid: from the `lg` breakpoint (992 px) up, two columns, the image on the left at
  most 50 % of the box and the title, tags, summary and allocation stacked on the
  right from the top (a last flexible row takes the extra height of a tall image);
  on phones and tablets, one column with the image first at full width
  (`scss/manaselab/_programs.scss`).

### Added

- **My programmes on the dashboard** — a section leads the dashboard of learners,
  project teams and accounts with nothing yet: the programmes of the Programs plugin
  the user is allocated to, each as a card with its state, or, when the user has
  none, a card that opens the public programme (Startup Journey) in the catalogue to
  request access. The theme only reads the tables of `enrol_programs` and leaves the
  section out when the plugin is missing (`classes/models/programme.php`,
  `classes/output/dashboard_view.php`, `layout/dashboard.php`, strings in every
  language).
- **Startup Journey highlight on the front page** — styles for an HTML block whose
  content is wrapped in `.manaselab-sj`: eyebrow, lead, the five phases as numbered
  pills and two buttons (`scss/manaselab/_frontpage.scss`).
- **Programme and course images in 16:9** — the Programs plugin fixed the height of
  the programme image (15em) and of the course images of a programme (12rem, cards of
  25em to 36em), so pictures stretched as the column changed width. They now keep a
  16:9 frame with `object-fit: cover` and the cards grow with their content, in the
  catalogue, My programs and the My programs block (`scss/manaselab/_programs.scss`).
- **Course cards on the category pages** — the courses of a category page
  (`/course/index.php?categoryid=…`) are now a grid of cards like the ones on the
  front page (one column on a phone, two on a tablet, three on a wide screen)
  instead of the plain list of Boost. Each card shows the course image (the first
  image of the overview files, or the pattern the core draws for a course without
  one), the category, the name as the only link of the card, the summary cut at
  three lines, the custom fields the core list shows as tags, the course contacts
  and the enrolment icons. Select fields use the words of the theme for their
  options (space type, call status, project stage, sector), and the languages of
  a space are written each in its own language. Unticked checkboxes and text
  areas are left out of the card; they stay on the course page. The name
  stretches over the card, the image has an empty text alternative, the heading
  is an h3 under a hidden "Courses" h2, and the keyboard focus ring is drawn on
  the card. Paging and "view more" are unchanged. Search results, the front page
  and the dashboard keep the core list, as do the courses of a subcategory
  expanded inside the tree. New: `classes/output/core/course_renderer.php`,
  `classes/output/components/card_course.php`,
  `templates/components/card_course.mustache`, `scss/manaselab/_coursecat.scss`
  and the `card_course_field` string.
- **Video panel on the front page** — a block whose content is wrapped in
  `.manaselab-video` shows the video the media filter embeds at the width of the
  panel, in 16:9, instead of the fixed size of the player, so it does not overflow
  on a phone (`scss/manaselab/_frontpage.scss`).

### Fixed

- **Required profile menus on the sign-up form** — they came with their first
  option chosen, so whoever did not open the menu sent that option (for
  `university`, the Manas university, which also decides the dynamic cohort).
  The core builds the empty "Choose..." choice but `profile_get_signup_fields()`
  drops it again (`profile_field_menu::get_field_config_for_external()`).
  `theme_manaselab/a11y::enhanceSignup` now puts it back, chosen, on every
  required `profile_field_*` menu, so the required rule of Moodle asks for a real
  answer. A menu that comes back from the server with a chosen option (the form
  had an error) is left as it is. The text is the `choose` string of the core,
  passed by the hook (task 31).

## 1.2.0 — 26 October 2026

The fixes of the accessibility audit of task 24 (`AUDITORIA-ACCESIBILIDAD.md`)
whose proposal was the theme, and the button to edit a project (P-071).

### Added

- **Edit my project** — the header of a project carries a button to
  `/local/manaselabproject/edit.php?courseid=<id>` for whoever holds
  `local/manaselabproject:editproject` in the course, which the site gives to the
  project lead. Without the plugin, or without its capability, there is no button
  and nothing else changes: the renderer checks the component directory and the
  capability before asking for it. The link is built by the theme because the
  copy of the project template does not rewrite links to local plugins, and on a
  phone the course menu is out of sight (P-071).
- **`theme_manaselab/a11y`**, a small AMD module that adds attributes to markup
  the theme does not own, without overriding a template or changing a value:
  - on the sign-up form of the core, `type="email"`, `inputmode` and
    `autocomplete` for the purpose of each field (`given-name`, `family-name`,
    `email`, `username`, `new-password`, `address-level2`, `country`), and the
    password rules tied to the password with `aria-describedby`. The form keeps
    the validation of Moodle (`novalidate`), not that of the browser (A-17);
  - on the pages of `mod_booking`, an accessible name for the search field of
    `local_wunderbyte_table`, which only had a placeholder. Fields the table draws
    later are labelled as they appear (A-07).
- **Strings** — `booking_search_label` and `projectheader_edit` in `en` and `es`;
  `ca`, `ru`, `ky` and `tr` are draft translations, marked as such.
- **`manaselab::is_dashboard()`**, the one test of whether a page is the
  dashboard, used by the layout, the hook and the renderer.

### Fixed

- **Messages painted the whole dashboard (A-01).** `message/index.php` uses the
  `mydashboard` layout too, and the theme gave that layout to the dashboard: the
  greeting, the next step and the projects came first and the chat 1,500 pixels
  below, under an h1 «Welcome back». The dashboard is now painted only on page
  type `my-index`; every other page on that layout gets the drawers layout of
  Boost, keeps the main landmark of the core and reads none of the data of the
  dashboard. The pieces of the drawer follow the same rule.
- **Floating buttons covered content on a phone (A-02).** Below 768 pixels Boost
  pins the toggles of the course index and of the block drawer to the bottom of
  the viewport, and shows the help button of the footer from 576 pixels; the
  three sat on top of text and action buttons. Of the options of the audit, the
  theme takes the simplest that cannot overlap anything: the toggles go back into
  the flow, as a row of their own at the top of the content, and the help button
  is hidden in favour of the footer content it opens, which Boost already prints
  in place on narrow screens. Moving the toggles into the navbar would need the
  navbar template of Boost overridden, and a lateral margin of 56 pixels would
  take 112 of the 375 pixels of a phone on every page. The price is that the
  toggles do not follow the scroll: to open a drawer the reader goes back to the
  top of the page. CSS only, in `_a11y.scss`.
- **Touch targets below 44 pixels (A-04).** The notification and message icons,
  the burger and the user menu, link and subtle buttons, the manual completion
  button, *Collapse all*, the links of the core footer and *Show dates* of the
  booking catalogue get a 44 pixel minimum height. The breadcrumb and the section
  titles keep their size and get a transparent 44 pixel hit area. The chevrons of
  the course index and the help icons of forms sit against their neighbours, so
  they get the 24 pixels of WCAG 2.5.8 instead, and the edit mode switch grows to
  44 × 24.
- **Booking catalogue below 4.5:1 (A-08).** The pills of the data row (places,
  waiting list, *Show dates*) move from `neutral-100` to `neutral-25` with a
  `neutral-200` outline, and *Show dates* is written in `blue-700`: 5.03:1 to
  6.69:1, measured on the page.
- **The view tabs of the booking catalogue showed no focus (A-09).** They get the
  three pixel ring back. Their English label (*Classic view*) is a string of the
  plugin: configuration, not theme.
- **Focus on the dark panel of the manager dashboard (A-12)** is drawn with the
  white ring of dark surfaces instead of a 2.7:1 blue.
- **Form fields did not reach 3:1 (A-13).** The border of fields and selects is
  `neutral-500` (4.52:1 on white), the border of checkboxes too, and hovering
  darkens it to `neutral-600`.
- **Two h1 on the sign-up page (A-17).** `core_renderer::render_login_signup_form()`
  prints the form of the core without its «New account» heading; the layout
  already carries the h1 of the page. The CSS rule that hid it is gone.
- **«Switch to the standard theme» on Android (A-18).** `theme_switch_links()`
  returns nothing.
- **The visible title of the front page can be its h1 (A-19).** When the hero
  block brings an h1 of its own, the hidden h1 of the template steps aside and the
  stack of bands is named with `aria-label`. The block itself is content: its
  title has to change from `h2` to `h1` (see the README).
- **Focus of the links of the core (A-20).** Plain links and `.aalink` lose the
  light background and the dark line Boost draws on focus and take the ring of
  the visual system, like everything else.

### Performance (A-03)

- **Typefaces cut to the weights in use.** The variable fonts now carry Montserrat
  from 600 to 800 and Open Sans from 400 to 700, instead of 100–900 and 300–800,
  with `font-display: swap` as before: 311 KB to 211 KB for the eight files (−32 %),
  and the latin pair a Spanish page downloads from 84 KB to 57 KB.
- **Hero image** cropped to the 16:9 the hero shows, 960 × 540 and progressive:
  140 KB to 55 KB. The URL is the same.
- **Footer images** (logo and emblem) load lazily.
- **Course images of the cards: not done.** The only reduced sizes the core
  serves for a course image are its previews, `thumb` (90 × 90) and `bigthumb`
  (250 × 250), forced onto a square canvas: blurred and letterboxed on a card 343
  to 400 pixels wide. The weight of those images is content: upload them at 800
  pixels wide and under 60 KB.
- Front page, local, signed in, 375 pixels: 33 requests and 2,834 KB before,
  32 and 2,445 KB after. The part of the theme is about 245 KB: hero −85 KB, fonts
  −27 KB, footer logo −133 KB on the first view. The rest of the difference is the
  data of the page, which changed between the two readings.

## 1.1.0 — 22 October 2026

### Added

- **Project header** — every page of a course whose space type is `project`
  (page layouts `course` and `incourse`) opens with a header of the project: the
  course overview image, the name, the stage as a pill, the sector as a tag, the
  team (roles of archetype `student`, up to eight, with a link to the participants
  page for the rest), the mentors (archetypes `editingteacher` and `teacher`, up to
  three, with a mail link when the address is visible to the reader), and, for
  whoever the course reports completion on, the progress in the course and the
  first activity still pending as *Your next step*. A missing stage, a missing
  mentor, an empty team and an up-to-date member each say so in a sentence. The
  team is only listed to readers who hold `moodle/course:viewparticipants`.
- **Where it is hooked** — `core_renderer::full_header()` returns the page header
  of the core followed by the project header, so it sits below the breadcrumb and
  above the secondary navigation without overriding a template of the core or of
  Boost. When the heading of the page is the name of the course,
  `core_renderer::context_header()` drops the heading of the core and the project
  header carries the h1, so the name is read once. Any other page keeps its own
  heading and the name in the header is a paragraph.
- **Models** — `project::for_course()` reads the project of one course whoever is
  reading, hidden or not; `project::sector_of()` and `project::stage_of()` are the
  public readers of the two vocabularies; `mentoring::find_team_of()` lists the
  team with the same rules as the mentors.
- **Strings** — eleven `projectheader_*` strings in `en` and `es`; `ca`, `ru`,
  `ky` and `tr` are draft translations, marked as such in the file.
- **Space type names** — `spacetype_<key>` for the six options of `spacetype`
  (`call`, `training`, `project`, `mentoring`, `community`, `event`), in the six
  languages (`ca`, `ru`, `ky`, `tr` as drafts). The theme does not print them
  itself: they are there for the course search of `local_tipmultiselect`, which
  reads them through its `keylabels` setting (`spacetype|theme_manaselab|spacetype_`).

### Fixed

- **Unknown sector on the dashboard** — `dashboard_view::build_sector_tag()`
  took any key the field stored, so an option the site added to `projectsector`
  on its own printed `[[sector_<key>]]` on the cards of the dashboard. It now goes
  through `project::sector_of()`, the same vocabulary check as the front page, and
  drops the tag (P-017).
- **Unknown stage on the dashboard** — the next step card had the same gap with
  `projectstage`: an unknown stage drew a track with every stage pending. It now
  goes through `project::stage_of()` and draws no track, as for a project with no
  stage.

## 1.0.0 — 3 September 2026

First release. It is the preproduction milestone of 1 September 2026: the visual
system, the public front page, sign in and sign up, the dashboard in its five
variants and the CSS restyling of the booking catalogue.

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

- **The project showcase reads real data** — the third band of the front page
  reads the courses classified as projects, with the stage of the five stage
  itinerary, the sector and one sentence saying what the team is looking for,
  from three more course custom fields (`projectstage`, `projectsector`,
  `projectneed`). Thirteen sectors and five stages, as neutral English keys
  translated by the theme.
- **The dashboard, in its five variants** — its own layout on the `mydashboard`
  key: a column of sections and the right drawer. The variant comes from what
  the account already has, and each one reads only its own data. Five models
  (enrolments with their space type, variant, next step, review queue and
  mentoring) and six components (section, phase track, start card, work row,
  person row and dark panel).
- **Three pieces of the theme in the drawer of the dashboard** — my mentors, my
  bookings and open calls, painted as fake blocks: nobody has to place them and
  the reader cannot move or remove them.
- **Bookings of the laboratory on the dashboard** — read through the API of
  `mod_booking`, never its code. One setting, the booking activity of the
  laboratory, and nothing is shown until it is set.
- **CSS restyling of the booking catalogue** — `mod_booking` and
  `local_wunderbyte_table` are dressed with the visual system from
  `_booking.scss`, scoped to `.path-mod-booking`, without touching one line of
  either plugin and without a single `!important`.
- **A cache of its own for the bands built from courses** (`db/caches.php`) —
  the front page and the drawer read visible courses only and consult no
  session, enrolment or role, so one entry serves every reader. It is emptied
  whenever a course or a category changes, and lives at most five minutes.
- **Tests of the data layer** — the ten models, the cards and the dashboard have
  unit tests, and the front page and the dashboard have Behat features of their
  own.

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

### Fixed

- **The manager dashboard belongs to whoever runs the laboratory.** It used to
  be given to anybody holding a role of the *manager* archetype in any context,
  so a manager of one course lost their own dashboard and was shown the agenda
  of the laboratory instead. It now asks for `mod/booking:updatebooking` on the
  booking activity, or for a manager role at the level of the site.
- **The address of a mentor follows the preference of the mentor.** The drawer
  used to offer a way to write to every teacher of the project regardless of
  their *Email display* setting. It now shows the address only when the mentor
  publishes it, or publishes it to the members of the space and the reader is
  one of them, or the reader holds `moodle/course:useremail`.
- **Names are escaped once.** A course, an activity or a piece of equipment
  whose name carries an ampersand used to reach the page as `&amp;`, because the
  output of `format_string()` was escaped a second time by the template.
- **The work waiting to be reviewed is the work waiting to be graded.** The
  review queue used to count every submission, graded or not, which also marked
  a project as *waiting for review* when there was nothing left to do.
- **Your bookings are the ones still to come.** The section and the drawer piece
  used to show the six oldest bookings of the account instead of the next ones.
- **Today in the laboratory shows bookings.** It used to list every slot
  published for the day, booked or not, under a heading that said otherwise.
- **The content of the front page and of the dashboard is inside the main
  landmark.** Both templates carry their own `main` element, so the bands and
  the sections are no longer outside every landmark of the page.
- **The language menu can be walked with the arrow keys**, which needs the
  `dropdown-item` class Bootstrap looks for.
- **This month and news sit side by side.** The band put its two blocks one above
  the other on a wide screen. Moodle adds the target of the skip link of each
  block, an empty span, next to the block itself, and each of those spans was
  taking a cell of the two column grid. They are out of the flow now, and they are
  still the anchor the skip link jumps to.

### Performance

- The front page used to read **every course of the site** on every request,
  with its summary and its custom fields, and to count the activities of every
  learning space before cutting the band. It now reads through the cache above,
  orders and cuts first, and only then counts activities.
- The dashboard used to repeat that same full reading on every load, for the
  open calls of the drawer.
- The roles of the site are read once per request instead of once per space, the
  review queue inspects ten activities instead of twenty, and the six global
  `!important` of the page surface are gone.

### Notes

- **Two settings of the site the platform does not work without**, neither of them
  part of the theme: *Site home page* (`enablemyhome`), which Moodle 5.2 ships
  **off** and which has to be **on** or the public front page redirects every
  visitor to the log-in form; and *Force users to log in* (`forcelogin`), which
  Moodle 5.2 ships **on** and which has to be **off** or nothing of the front page
  is public. Both are in the README.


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
