<h1 align="center">Manas E-Lab theme</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-1.2.0-informational" alt="Version">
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

> **Release 1.0.0 is the preproduction milestone of 1 September 2026.** What is
> not in it belongs to phases two and three: the project space with its stage
> itinerary, the milestones of each stage, and anything that depends on the
> booking approval decision (the request form, the pending state and the work
> queue of the hub manager).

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
| Other plugins | Boost (bundled with Moodle). The booking restyling only applies if `mod_booking` and `local_wunderbyte_table` are installed; the theme works without them. It is written against the markup of `mod_booking` 9.7.6 and `local_wunderbyte_table` 3.3.1: those two are restyled with CSS only, so an update of either can change their markup underneath it. Look at the catalogue and at the page of one piece of equipment after upgrading them. |

## 🚀 Installation

1. Copy the code into `public/theme/manaselab/`.
2. Complete the installation from **Site administration › Notifications** (or on
   the command line: `php admin/cli/upgrade.php --non-interactive`).
3. Purge the caches (**Site administration › Development › Purge caches** or
   `php admin/cli/purge_caches.php`).
4. Select the theme in **Site administration › Appearance › Themes**.

Purging the caches is not optional: the theme keeps the bands of the front page
in a cache of its own, declared in `db/caches.php`, and a cache the site has
never registered is a cache the front page cannot read.

### Two settings of the site the platform does not work without

Moodle 5.2 ships both of these the wrong way round for a public hub, and neither
is part of the theme. A fresh install that skips them shows nobody the front page.

| Setting | Where | Default in 5.2 | What Manas E-Lab needs |
|---|---|---|---|
| **Site home page** (`enablemyhome`) | *Site administration › Appearance › Navigation* | **Off** | **On.** With it off, `/index.php` sends anybody without a session straight to the log-in form and the public front page is never reached. It is also what makes *Home* an option for the default home page. |
| **Force users to log in** (`forcelogin`) | *Site administration › Site security settings* | **On** | **Off.** With it on, the front page, the calls and the learning spaces are only visible to somebody who already has an account, which is the opposite of what the band of open calls is for. |

The dashboard needs **Dashboard** (`enabledashboard`) on as well, which it is by
default.

## 🔧 Settings

**Site administration › Appearance › Custom theme settings › Manas E-Lab**

### Front page

The bands of open calls, of learning spaces and of the project showcase are built
from courses. A course is a call, a learning space or a project when its course
custom fields say so, and those fields belong to the site, not to the theme. Create them under **Site
administration › Courses › Course custom fields**, in a category named
*Manas E-Lab*:

| Field | Short name | Type | Options |
|---|---|---|---|
| Space type | `spacetype` | Drop-down menu | `call`, `training`, `project`, `mentoring`, `community`, `event` |
| Call status | `callstatus` | Drop-down menu | `draft`, `soon`, `open`, `closed`, `resolved`, `archived` |
| Call opens | `callopens` | Date | — |
| Call closes | `callcloses` | Date | — |
| Space languages | `spacelangs` | Short text | `en`, `ru`, `ky`, `tr`, separated by commas |
| Project stage | `projectstage` | Drop-down menu | `stage1_idea`, `stage2_validation`, `stage3_mvp`, `stage4_traction`, `stage5_consolidation` |
| Project sector | `projectsector` | Drop-down menu | `agrifood`, `health`, `education`, `tourism`, `energy`, `industry`, `ict`, `retail`, `logistics`, `fintech`, `socialimpact`, `creative`, `other` |
| Project need | `projectneed` | Short text | One sentence, free text |

**What is load-bearing, and what is not.** The theme looks the fields up by
**short name**, across every category, so the category is organisation for whoever
maintains the site, not part of the contract: it can be called anything. The short
names and the option keys cannot. They are written exactly as above in
`classes/models/course_fields.php`, `classes/models/call.php` and
`classes/models/project.php`, and nothing
translates them at the configuration end: the options are stored as neutral English
keys, never as readable text, and the theme turns them into the four languages
through its own language strings. Renaming an option in the field definition takes
its courses out of the band, silently. Reordering the options is safe.

The *Name* column above is only what the site sees in the field editor; write it in
whatever language the site is maintained in. Of the six `spacetype` options the front page
reads three: `call` feeds the calls band, `training` the learning spaces band and
`project` the showcase. The dashboard reads them all. Until the fields exist each band shows its empty state.

**What a showcase card needs, and what it does without.** A project is any visible
course with `spacetype = project`. Its stage and its sector are drop-down menus and
its need is one sentence saying what the team is looking for, which the card cuts at
two lines. None of the three is required: a project with no stage loses the pill over
its image, one with no sector loses the tag under it, and one with no need loses that
line — the card still says the project exists, which is what the showcase is for. A
stage or a sector the theme has no word for is dropped the same way, so adding an
option of your own narrows a card instead of breaking the page. The card carries no
link: the page of a project belongs to a later phase, and the course behind it is not
open to a visitor.

**Why `spacelangs` is a text field.** The design calls it a multi-select, and this
Moodle has no multi-select course field type: the core field types are checkbox,
date, number, drop-down menu, text and text area. Until the site installs one, the
languages are typed as a list of keys separated by commas, in any order, for
instance `en,ru`. A key the theme does not know is dropped, so a typo takes that
language off the card and leaves the rest. A drop-down menu holding one of the four
keys is read too, which covers a site that prefers the validation to the list.

| Setting | What it does |
|---|---|
| Call states on the front page | Which states reach the front page, comma separated, in the order the band groups them by. Default `open,soon,closed`. A state the vocabulary does not know is dropped rather than trusted. |
| Calls on the front page | How many cards the band shows. Default 6. The rest sit behind a *See all calls* link, which only appears when *Calls URL* is set below. |
| Learning spaces on the front page | How many cards the band shows. Default 6. A space beyond that number is simply not shown: this band offers no link to the rest. |
| Projects on the front page | How many cards the showcase shows, ordered alphabetically by name. Default 8. A project beyond that number is simply not shown: this band offers no link to the rest. |

The setting is the whole gate: a state that is not named in it never reaches the
front page, which is why the default leaves out draft, resolved and archived.
Within each group the calls are ordered by the day they open, earliest first.
Only visible courses are read and no enrolment, role or session is consulted: the
band is public, and hiding a course or its category takes it out of the band.

The card itself needs no further configuration. It shows the state as a pill, the
full name of the course, the two dates on a line each, and the course summary
image as its background, under a veil of the institutional blue that keeps the
white text readable over any photograph. Only an open call carries the *Read the
call* button; a call that is coming soon or already closed is read, not opened.

The band of learning spaces reads the courses whose space type is `training`, in
alphabetical order by name and under the same public gate: visible courses only,
no enrolment, role or session consulted. Its card shows the course summary image,
the full name, the course summary cut at two lines, how many units the course has
and the languages it is taught in, and carries the *Open space* button, which is
its only link. A unit is an activity of the course a visitor would see listed:
one that is not hidden, not in a hidden section and not stealth. The languages are
written in their own language — English, Русский, Кыргызча, Türkçe — in every
version of the platform, and are never translated.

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
| Space bookings URL | The showcase of bookable spaces, `/local/tipbooking/index.php`. |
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

### The front page bands are block regions

Four of the seven bands of the front page are edited by the site, not by the
theme. Three of them are block regions of the theme, filled from **Site home ›
Edit mode › Add a block** and then moved to the region:

| Region | What goes in it |
|---|---|
| *Front page: hero* | One HTML block: what the platform is, for whom, and one action. |
| *Front page: what Manas E-Lab is* | One HTML block with the three sentences the consortium maintains. |
| *Front page: this month and news* | The Calendar block and the Latest announcements block, side by side from 1024px. |

The fourth is whatever the front page of Moodle itself is configured to show
(**Site administration › Appearance › Front page settings**), which the theme
prints in a band of its own at the end of the page. Leaving *Front page items*
and *Front page items when logged in* empty gives the page of the design; any
item left on is shown there, not between the bands.

The three data bands — open calls, learning spaces and project showcase — are
built by the theme. Open calls reads the course custom fields described under
*Settings*; learning spaces and the project showcase show their empty state until
their own data layer exists. The empty states carry no action button: the message
stands on its own.
#### Enable the multi-language content filter first

**This is a prerequisite, not a preference.** The four bands above are HTML
blocks, and the only way a block speaks four languages is the core
*Multi-language content* filter, with `<span lang="xx" class="multilang">…</span>`
around each version. That filter is **off in a fresh Moodle**: switch it on in
*Site administration › Plugins › Filters › Manage filters*.

If it is off nothing breaks and nothing warns: the block prints **every** version
one after the other, so the hero headline of the public front page reads five
times in a row. It is a silent failure and a very visible one.

**And it has to apply to headings, not only to content.** In the *Apply to* column
of that same page, pick *Content and headings*. A block **title** goes through
`format_string()`, which runs only the filters marked for headings, so with the
default setting the title of the help block of the dashboard prints its five
versions glued into a single line. Measured on the development site, whose filter
was on for content only: `Need help?Нужна помощь?Жардам керекпи?…`. The **body** of
a block goes through `format_text()` and is filtered either way, which is why the
bands of the front page look right while a title does not.

The strings of the theme (`lang/`) and the custom menu items of the header do not
depend on this filter; they have their own language mechanism.

#### The two HTML blocks, ready to paste

Paste them in the **source code view** of the editor (the `<>` button), not in
the visual one: TinyMCE rewrites the inline styles and drops the `multilang`
spans. Leave the **block title empty** in both: the band carries its own heading.
Both use the design tokens of the theme (`--manaselab-*`), so a change to the
visual system reaches them too.

**Hero** — region *Front page: hero*. The image is read from `pix/hero-image.jpg`
of the theme, so it travels with the code and needs no upload; replace the file,
keep the URL. If Moodle is not at the root of the domain, prefix `/login/…` and
`/theme/image.php` with the subdirectory.
```html
<div class="manaselab-hero">
  <div class="manaselab-hero__body">

    <p class="manaselab-band__eyebrow"><span lang="en" class="multilang">Erasmus+ · Kyrgyz-Turkish Manas University</span><span lang="ru" class="multilang">Erasmus+ · Кыргызско-Турецкий университет «Манас»</span><span lang="ky" class="multilang">Erasmus+ · Кыргыз-Түрк «Манас» университети</span><span lang="tr" class="multilang">Erasmus+ · Kırgız-Türk Manas Üniversitesi</span><span lang="es" class="multilang">Erasmus+ · Universidad Kirguís-Turca de Manas</span></p>

    <h1 class="manaselab-hero__title"><span lang="en" class="multilang">Build your idea at</span><span lang="ru" class="multilang">Создай свою идею в</span><span lang="ky" class="multilang">Идеяңды ушул жерде кур:</span><span lang="tr" class="multilang">Fikrini burada geliştir:</span><span lang="es" class="multilang">Construye tu idea en</span> <span class="manaselab-hero__brand">Manas E-Lab</span></h1>

    <p class="manaselab-hero__lead"><span lang="en" class="multilang">Free learning spaces, mentoring and a Makerspace for students and graduates in Kyrgyzstan. Apply to an open call.</span><span lang="ru" class="multilang">Бесплатные учебные пространства, менторство и Makerspace для студентов и выпускников Кыргызстана. Подайте заявку на открытый конкурс.</span><span lang="ky" class="multilang">Кыргызстандын студенттери жана бүтүрүүчүлөрү үчүн бекер окуу мейкиндиктери, насаатчылык жана Makerspace. Ачык конкурска арыз бериңиз.</span><span lang="tr" class="multilang">Kırgızistan'daki öğrenciler ve mezunlar için ücretsiz eğitim alanları, mentorluk ve bir Makerspace. Açık bir çağrıya başvurun.</span><span lang="es" class="multilang">Espacios de formación gratuitos, mentoría y un Makerspace para estudiantes y titulados de Kirguistán. Presenta tu candidatura a una convocatoria abierta.</span></p>

    <div class="manaselab-hero__actions">
      <a class="btn btn-primary" href="/login/signup.php"><span lang="en" class="multilang">Create account</span><span lang="ru" class="multilang">Создать аккаунт</span><span lang="ky" class="multilang">Каттоо эсебин түзүү</span><span lang="tr" class="multilang">Hesap oluştur</span><span lang="es" class="multilang">Crear cuenta</span></a>
      <span class="manaselab-hero__note"><span lang="en" class="multilang">Already registered?</span><span lang="ru" class="multilang">Уже зарегистрированы?</span><span lang="ky" class="multilang">Мурун катталдыңыз беле?</span><span lang="tr" class="multilang">Zaten kayıtlı mısınız?</span><span lang="es" class="multilang">¿Ya tienes cuenta?</span> <a href="/login/index.php"><span lang="en" class="multilang">Log in</span><span lang="ru" class="multilang">Войти</span><span lang="ky" class="multilang">Кирүү</span><span lang="tr" class="multilang">Giriş yap</span><span lang="es" class="multilang">Acceder</span></a></span>
    </div>
  </div>

  <div class="manaselab-hero__media">
    <img src="/theme/image.php?theme=manaselab&amp;component=theme&amp;image=hero-image&amp;rev=-1" alt="Students working together at the Manas E-Lab Makerspace" loading="lazy">
  </div>
</div>
```

**What Manas E-Lab is** — region *Front page: what Manas E-Lab is*. A dark panel
on the institutional blue with three columns. The panel carries no negative margin: the
theme drops the card frame of this region and gives back the 16px the block body
adds, so the panel lands on the side margins of the band on its own. The icons are
Font Awesome classes, which the theme already loads — inline SVG does not survive
the editor.
```html
<div class="manaselab-panel manaselab-panel--dark">

  <h2 class="manaselab-panel__title"><span lang="en" class="multilang">What is Manas E-Lab</span><span lang="ru" class="multilang">Что такое Manas E-Lab</span><span lang="ky" class="multilang">Manas E-Lab эмне</span><span lang="tr" class="multilang">Manas E-Lab nedir</span><span lang="es" class="multilang">Qué es Manas E-Lab</span></h2>

  <div class="manaselab-card-grid manaselab-card-grid--3">

    <div class="manaselab-feature">
      <span class="manaselab-medallion"><i class="fa-solid fa-list" aria-hidden="true">&#8203;</i></span>
      <p class="manaselab-feature__title"><span lang="en" class="multilang">Learn at your pace</span><span lang="ru" class="multilang">Учитесь в своём темпе</span><span lang="ky" class="multilang">Өз ылдамдыгыңызда окуңуз</span><span lang="tr" class="multilang">Kendi hızınızda öğrenin</span><span lang="es" class="multilang">Aprende a tu ritmo</span></p>
      <p class="manaselab-feature__text"><span lang="en" class="multilang">Open learning spaces in English, Russian and Kyrgyz.</span><span lang="ru" class="multilang">Открытые учебные пространства на английском, русском и кыргызском языках.</span><span lang="ky" class="multilang">Англис, орус жана кыргыз тилдериндеги ачык окуу мейкиндиктери.</span><span lang="tr" class="multilang">İngilizce, Rusça ve Kırgızca açık eğitim alanları.</span><span lang="es" class="multilang">Espacios de formación abiertos en inglés, ruso y kirguís.</span></p>
    </div>

    <div class="manaselab-feature">
      <span class="manaselab-medallion"><i class="fa-solid fa-cube" aria-hidden="true">&#8203;</i></span>
      <p class="manaselab-feature__title"><span lang="en" class="multilang">Build it for real</span><span lang="ru" class="multilang">Создавайте по-настоящему</span><span lang="ky" class="multilang">Чындап курууга башта</span><span lang="tr" class="multilang">Gerçekten üretin</span><span lang="es" class="multilang">Constrúyelo de verdad</span></p>
      <p class="manaselab-feature__text"><span lang="en" class="multilang">Makerspace access, equipment and supervised sessions.</span><span lang="ru" class="multilang">Доступ к Makerspace, оборудование и занятия под руководством наставника.</span><span lang="ky" class="multilang">Makerspace'ке жетүү, жабдуулар жана көзөмөлдөнгөн сессиялар.</span><span lang="tr" class="multilang">Makerspace erişimi, ekipman ve gözetimli oturumlar.</span><span lang="es" class="multilang">Acceso al Makerspace, equipos y sesiones supervisadas.</span></p>
    </div>

    <div class="manaselab-feature">
      <span class="manaselab-medallion"><i class="fa-solid fa-user-group" aria-hidden="true">&#8203;</i></span>
      <p class="manaselab-feature__title"><span lang="en" class="multilang">Get guidance</span><span lang="ru" class="multilang">Получите поддержку</span><span lang="ky" class="multilang">Жетекчилик алыңыз</span><span lang="tr" class="multilang">Yol gösterilsin</span><span lang="es" class="multilang">Recibe acompañamiento</span></p>
      <p class="manaselab-feature__text"><span lang="en" class="multilang">Mentors from the university and from local industry.</span><span lang="ru" class="multilang">Менторы из университета и местной индустрии.</span><span lang="ky" class="multilang">Университеттен жана жергиликтүү тармактан насаатчылар.</span><span lang="tr" class="multilang">Üniversiteden ve yerel sanayiden mentorlar.</span><span lang="es" class="multilang">Mentores de la universidad y de la industria local.</span></p>
    </div>
  </div>
</div>
```

## 🧭 The dashboard

The personal area of the platform is the dashboard of Moodle with a layout of its
own: one column of sections in the middle and the block drawer on the right, which
opens on the first visit and stays as the reader leaves it.

**What the middle column shows depends on what the account already has.** The theme
resolves that on its own, from the roles of the site and the enrolments of the user,
in this order:

| The account | Sees |
|---|---|
| Administers the site, can manage the bookable spaces (`local/tipbooking:manage` at site level), or holds a role of the *manager* archetype at the level of the site | Today in the laboratory (every booking of every space that day, with who made it), the activities waiting to be reviewed, and the panel that opens the management of spaces |
| Teaches a space of type *project* | The projects they accompany with how each one is doing, the work waiting for them, and their own bookings |
| Is enrolled in a space of type *project* | The stages of the project with the one it is in, the activity waiting for them, their projects and their learning spaces |
| Is enrolled in a learning space only | Their learning spaces |
| Has nothing yet | Three routes to start: the calls, the learning spaces and the community |

The line under the greeting changes with each of the five, and every section that
can be empty carries its own empty state with a way out.

**Who runs the hub.** A manager role held in one course or in one category does
not make anybody a manager of the hub: the manager dashboard shows the bookings of
the spaces and the way into their management, so what it asks for is
`local/tipbooking:manage` at the level of the site. Whoever holds a manager role
only at the level of the site is a manager of the hub too. Everybody else keeps the
dashboard of their own situation.

**The addresses of the mentors.** The *My mentors* piece of the drawer offers a
way to write to each mentor only when the reader may see the address: the mentor
publishes it to everybody, or publishes it to the members of the space and the
reader is one of them, or the reader holds `moodle/course:useremail` in the
space. A mentor whose address is hidden still shows their name and their role.

**Space types.** Which sections an account gets, and which card each space lands
on, comes from the `spacetype` custom field of the course, whose six options the
theme reads by their neutral key: `call`, `training`, `project`, `mentoring`,
`community` and `event`. A select field stores the **position** of the option, so
new options are added at the **end** of the list and never in the middle: inserting
one shifts every space that was already classified.

**The bookings.** The dashboard and the drawer read the bookings from
`local_tipbooking`, with no setting: the bookings of the reader that have not ended,
and for the managers every booking of the day. Without the plugin installed, the
sections and the drawer piece that show bookings are simply not there.

**What the site has to set once.** The dashboard of Moodle comes with four blocks
of its own (*Course overview*, *Timeline*, *Calendar* and *Recently accessed
items*), and two of them land in the middle of the screen, on top of the sections
of the theme. In *Site administration › Appearance › Default Dashboard page*:

1. Delete those four blocks.
2. Add **Upcoming events** to the right drawer: it is the calendar block of the
   core, and the theme restyles it into the date list of the design.
3. Add a **Text** block to the right drawer with the help and contact text, and
   give it a title. Both are below, ready to paste in the source code view of the
   editor, with their language tags.
4. Save. Whoever had already opened their dashboard keeps their own copy of the
   page: they get the new blocks after *Reset page to default*.

*My mentors*, *My bookings* and *Open calls* are **not** blocks to add: the theme
paints them in the drawer with the same frame as a real block. Nobody has to place
them, and in exchange the reader cannot move, hide or remove them.

Title of that block:

```html
<span lang="en" class="multilang">Need help?</span><span lang="ru" class="multilang">Нужна помощь?</span><span lang="ky" class="multilang">Жардам керекпи?</span><span lang="tr" class="multilang">Yardım mı gerekiyor?</span><span lang="es" class="multilang">¿Necesitas ayuda?</span>
```

Content of that block:

```html
<p class="manaselab-fs-200 text-body-secondary">
  <span lang="en" class="multilang">One address for everything: access, bookings, applications. The hub team answers within two working days.</span>
  <span lang="ru" class="multilang">Один адрес для всего: доступ, бронирования, заявки. Команда хаба отвечает в течение двух рабочих дней.</span>
  <span lang="ky" class="multilang">Бардыгы үчүн бир дарек: кирүү, брондоо, арыздар. Хабдын командасы эки жумуш күнүнүн ичинде жооп берет.</span>
  <span lang="tr" class="multilang">Her şey için tek adres: erişim, rezervasyonlar, başvurular. Merkez ekibi iki iş günü içinde yanıtlar.</span>
  <span lang="es" class="multilang">Una sola dirección para todo: acceso, reservas y candidaturas. El equipo del hub responde en un máximo de dos días laborables.</span>
</p>
<p>
  <a class="btn btn-outline-primary btn-sm" href="mailto:elab@manas.edu.kg">
    <span lang="en" class="multilang">Write to elab@manas.edu.kg</span>
    <span lang="ru" class="multilang">Написать на elab@manas.edu.kg</span>
    <span lang="ky" class="multilang">elab@manas.edu.kg дарегине жазыңыз</span>
    <span lang="tr" class="multilang">elab@manas.edu.kg adresine yazın</span>
    <span lang="es" class="multilang">Escribe a elab@manas.edu.kg</span>
  </a>
</p>
```

The two classes on the first paragraph are the small muted print of the design:
the size scale of the theme and the muted colour of Bootstrap, which the theme
retints. The divider under the title is painted by the theme for every block of
the drawer, so the HTML that is pasted does not carry it. The block reads in five
languages: whoever browses in Catalan gets the English, because the multilang
filter falls back to the first version of the group.

**What is not there yet.** The milestones of the current stage (the vocabulary is
not closed), the messages of the dashboard, and the queue of bookings waiting for
approval.

## 🧰 Equipment booking

The catalogue of the Manas Makers Lab is the *Booking* activity of `mod_booking`
with `local_wunderbyte_table`. **The theme only restyles it with CSS**: it does
not override a single template of either plugin and it changes no behaviour. Both
plugins can be absent and the theme still works.

What the theme paints: the outer and inner tabs of the catalogue, the filter
panel, the search box, the sort control, the download form and the pagination of
the table, the option rows, the availability state, the booking button in each of
its states, the empty state of the table, the option page (title, description,
information card) and the manufacturer's credit at the foot of the catalogue.

**The catalogue is a grid of cards, and that is CSS too.** The card view of the
plugin needs the paid version, so what the site renders is the plain list — one
wide row per machine. The theme turns that list into the validated design: three
columns at 1200px and one at 390px, each row folded into a vertical card with a
colour band carrying the machine type, the metadata as pills, the description
below and the booking button in a footer aligned to the bottom of every card. It
is done with `grid`, `order` and pseudo-elements: no template of the plugin is
overridden. The price is that these rules follow the **order and the column names**
the plugin emits, so a plugin update can leave a card out of shape (it stays a
readable list; it stops looking like the design).

### Equipment type: one custom field, and three steps

Each machine is one booking option, and its type (3D printer, UV printer, marking
machine, laser marking, CNC laser cutter, computer, workstation) is a **custom
field of the booking option**, not of the course. The type is the colour band at
the top of the card: its tone, its watermark icon and the white pill with the type
name. The name is always printed as text in that pill, so the type never depends
on colour alone — which is why step 2 is not optional.

1. Create the field in **Site administration › Plugins › Activity modules ›
   Booking › Custom fields**: one category, one field of type *Select* with short
   name `equiptype`, and one option per machine type.
2. In the booking activity, add it to **both** custom-field settings of the form:
   *displayed as filter options*, which registers the field as a data attribute of
   the card and builds the filter by type, **and** the *displayed* one next to it,
   which is what puts the value in the row. Neither is optional, and they fail
   differently: with only the first, `data-equiptype` is never written and the
   colour band never appears; with only the second, the name is printed but nothing
   colours it. Both live in the activity form, not in the site settings.
3. **Purge caches.** The plugin caches the list of custom fields and does not
   invalidate it when a field is created or renamed, so the activity form will not
   offer a brand-new field until the cache is purged.

A field of type *Select* stores the **position** of the chosen option, not its
text. A machine imported from a spreadsheet keeps the text instead, and then it
has no type at all as far as the platform is concerned: no band, no name, and it
is missing from the filter. Open each imported machine once and pick its type in
the form.

The **Book** button of the card needs no setting: the plugin adds `booknow` to the
fields of the list on its own, and that is why it is not among the choices of that
form.

The short name is the only parameter: it is the first line of
`scss/manaselab/_booking.scss` (`$manaselab-equipment-field`), and the seven types
are the map right below it. Renaming the field, adding a machine type or changing
a tint is a one-line edit there. The **option labels of the field are the keys of
that map**, so if a label is renamed the map has to follow.

### Two site settings and one string

- **The title of a machine must open in the same tab.** *Site administration ›
  Plugins › Activity modules › Booking › Behaviour when clicking on the title of a
  booking option* → *Open in the same window*. The default opens a new tab with no
  warning, which on a phone looks like the catalogue has been lost.
- **The notice for an account that may not book.** Take *Book booking options*
  (`mod/booking:choose`) away from the student role in the activity and the plugin
  replaces the button with its own message, *No right to book*, in the same green
  alert it uses for *Booked*: the theme cannot tell the two apart in CSS, so the
  wording is what has to do the work. Write who may book and where to ask for
  access in **Site administration › Language › Language customisation**, component
  `mod_booking`, strings `bocondcapbookingchoosenotavailable` (in the catalogue)
  and `bocondcapbookingchoosefullnotavailable` (on the equipment page). Both are
  printed as HTML, so a `mailto:` link to the institutional address works.

### What the free version cannot do, and what to configure instead

| Wanted | How it is solved here |
|---|---|
| A photograph of the machine in the catalogue | Not possible in the list view of the free version. The image of the option **is** shown on the option page, inside the description. The card opens with a colour band instead. |
| The words *Fully booked* / *Only a few places left*, or *1 unit available* | Paid setting. The free version prints the fraction `booked/total`, which says the same thing in words; the theme adds the state icon by class. The theme never writes that text in CSS: a string in a stylesheet is not translated. |
| *Maximum booking: 2 h* and *Training required* on the card | Not native fields. Two more custom fields of the booking option, created and displayed like `equiptype`, print on the card on their own, with their icon. They print as text, not as pills: the theme lists the columns it turns into pills, so a new field is one more class in that list in `scss/manaselab/_booking.scss`. |
| An icon per equipment type on the **option page** | The theme paints icon and tint in the catalogue, where the type is written on the row. On the option page the type is plain text with no marker of its own, so all types share one neutral icon there. |
| *My bookings* elsewhere on the site | The tab of the activity, linked directly: `/mod/booking/view.php?id=<cmid>&whichview=mybooking`. The short codes of the plugin need the paid version. |
| Hide the manufacturer's logo | Paid setting, and it stays visible on purpose: it is the attribution of the free software the platform runs on. The theme only gives it room and a quiet tone. |
| Anyone may book, with prior approval | Any signed-in user may book: `enrol_autoenrol` enrols them in the course when they open it and the student role keeps *Book booking options* (`mod/booking:choose`). Every option has *Book always only after confirmation* (`waitforconfirmation`) on, so a booking stays pending until someone with `mod/booking:bookforothers` in the activity (site Manager, course Trainer) or `mod/booking:alwayscanapprove` (admin) confirms it under *Manage responses*, through `bookingextension_confirmation_trainer`. |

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
- **The theme carries a data layer, in `classes/models/`.** A theme with domain
  logic is unusual in Moodle and whoever inherits this one will not expect it
  there. It is a deliberate trade: the alternative was a fourth plugin to hand
  over in 2027. `models\course_fields` resolves the course custom fields of the
  platform by short name and caches them for the request; `models\call` reads the
  calls. Nothing else queries: layouts compose, renderables receive models and
  templates print. A select custom field stores the **position** of the option
  inside the field, not the option itself, which is why every comparison goes
  through `course_fields::get_option_value()` instead of matching a string.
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
- **The front page layout is a short copy of the Boost drawers layout.**
  `layout/frontpage.php` renders `theme_manaselab/frontpage`, which includes the
  Boost partials for the head, the navigation bar, the block drawer and the
  popover footer rather than copying them, and leaves out the course index
  drawer: the front page is the site course, where `core_course_drawer()` always
  returns nothing. A Boost update that changes the shell of that layout does not
  reach this page, which is the debt the own layouts carry.
- **The page header of the core is printed only for whoever can edit the page.**
  `output.full_header` carries the site name, the welcome message and the
  settings menu of the front page, and the validated design opens the page with
  the hero instead. So the theme prints it — and the secondary navigation — only
  when `$PAGE->user_allowed_editing()` is true, which keeps the way into those
  settings without putting a stray heading on the public page. What the front
  page of Moodle is configured to show is always printed, for everyone.
- **The bands are a labelled section, not the `main` landmark.**
  `output.main_content` brings a `role="main"` of the core with it, and a page
  carries one main only, so the stack of bands is a `section` with a
  visually-hidden `h1` and the main landmark stays on the area that holds the
  content of the front page of Moodle.
- **The theme owns three block regions.** `manaselab-hero`, `manaselab-about` and
  `manaselab-news` are declared in the front page layout and named by the
  `region-manaselab-*` strings. A theme that replaces this one has to keep those
  names, or the blocks placed in them are orphaned.
- **One `!important` in `scss/manaselab/_navbar.scss`.** Boost's brand carries the
  `d-none` utility below 768px, whose `display: none` is `!important`, so showing
  the logo on a narrow screen cannot be done without it. Marked with a comment.
- **One template of the core is overridden: `core_calendar/upcoming_mini`.** The
  validated design puts a date box — month over day — where the core puts the
  activity icon, and the core prints the date of an event as a single string, so
  CSS cannot split it. The copy in `templates/core_calendar/` changes that one
  element and nothing else, and the box is decorative: the whole date is still
  read out below the title. A Moodle update that changes that template has to be
  merged into this copy. Everything else about the two native blocks of the front
  page band is CSS, in `scss/manaselab/_blocks.scss`.
- **`scss/manaselab/_booking.scss` styles the internals of two third-party
  plugins, and that is the debt of the booking restyle.** Every selector in it
  belongs to `mod_booking` or `local_wunderbyte_table` — class names, ids and
  `data-` attributes of their templates — so an update of either plugin can leave
  a rule pointing at nothing. It fails quietly and only visually: the page keeps
  working, it just stops looking like the platform. The catalogue grid is the
  deepest part of that debt: it does not decorate the markup, it **recomposes** it
  (`grid` on the row container, `order` on the cells, the colour band as a
  pseudo-element), so it depends on the order and the column names the plugin
  emits, not only on its classes. The file is scoped to
  `.path-mod-booking` so nothing outside those pages is touched, it uses no
  `!important` at all, and it changes no behaviour: whoever inherits this theme
  can delete the file and lose nothing but the looks. Three rules exist to undo a
  plugin rule rather than to add anything: the filter panel of the table stayed a
  narrow grid column below 768px (the plugin's own mobile rule loses on
  specificity to its own desktop rule), its search box asked for
  `calc(100vw - 100px)`, and its filter buttons drew a 2px focus ring where this
  platform requires 3px.

```bash
# Unit tests
vendor/bin/phpunit --filter theme_manaselab

# Acceptance tests
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Licence

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat and Open Sans are distributed under the SIL Open Font License 1.1.
