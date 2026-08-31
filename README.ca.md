<h1 align="center">Tema Manas E-Lab</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-0.1.0-informational" alt="Versió">
  <a href="https://moodle.org"><img src="https://img.shields.io/badge/Moodle-5.2-orange?logo=moodle" alt="Moodle"></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/License-GPL--3.0-green" alt="Llicència">
  <a href="https://tresipunt.com"><img src="https://img.shields.io/badge/made%20by-Tresipunt-F84015" alt="Fet per Tresipunt"></a>
</p>

<p align="center"><b>El sistema visual d'un hub d'emprenedoria, sobre Boost.</b></p>

<p align="center"><a href="README.md">🇬🇧 English</a> · <a href="README.es.md">🇪🇸 Español</a> · <b>Català</b></p>

Tema fill de Boost que aplica el sistema visual de Manas E-Lab a un lloc Moodle
i aporta les seves pròpies disposicions de portada, accés i escriptori. No
modifica el nucli de Moodle ni el codi o les plantilles de cap altre plugin: el
catàleg de reserves i les taules que fa servir es reestilen només amb CSS.

---

## ✨ Què fa

> **La versió 0.1.0 està a mig construir.** El sistema visual, les tipografies,
> els components base i la capçalera ja hi són; les disposicions de portada,
> accés i escriptori, el peu institucional i el reestilat de reserves, encara no.
> Tot el que apareix a sota és l'objectiu; aquest avís desapareix quan la llista
> sigui certa.

- **Sistema visual mòbil primer** — color, tipografia, espaiat, forma i focus
  declarats una sola vegada com a variables de Bootstrap i propietats
  personalitzades de CSS, perquè un canvi a tot el lloc sigui d'una línia.
- **Tipografies allotjades al tema** — les dues famílies viatgen dins del tema,
  trossejades per subconjunt unicode, sense cap petició a un CDN extern.
- **Disposicions pròpies** — portada, accés i escriptori tenen la seva pròpia
  disposició i plantilla; la resta s'hereta de Boost.
- **Peu institucional** — número de subvenció, frase de finançament i descàrrec
  a totes les pàgines de navegació.
- **Accessibilitat com a porta** — contrast mínim de text 4,5:1, focus de 3 px a
  tot element interactiu, objectius tàctils de 44 px i cap estat assenyalat
  només pel color.

## 🧭 Casos d'ús

### Un hub públic que ha d'assemblar-se a si mateix, no a Moodle

Una institució petita té un lloc de cara al públic la portada, la pantalla
d'accés i l'escriptori del qual es van dissenyar fora de Moodle.
L'administrador instal·la el tema, el selecciona i obté les disposicions
dissenyades sense que ningú editi una plantilla del nucli: el contingut de les
bandes fixes s'omple amb Blocs HTML col·locats a les regions pròpies del tema.

### Un lloc que ha de complir els requisits visuals d'un organisme finançador

Un projecte finançat per un programa públic ha de mostrar un emblema, un número
de subvenció i un descàrrec legal a totes les pàgines i en tots els idiomes del
lloc. L'administrador puja l'emblema als ajustos del tema i fixa l'adreça de
contacte; el tema pinta el peu a totes les pàgines de navegació prenent el text
dels fitxers d'idioma, així que traduir-lo és feina de paquet d'idioma i no
d'edició d'HTML.

### Un lloc multiidioma sense accés fiable a CDN públics

Un lloc els usuaris del qual llegeixen alfabets ciríl·lic, ciríl·lic estès i
llatí estès no pot dependre de fonts servides per un CDN aliè. El tema inclou
els fitxers de font, un per família i subconjunt unicode, de manera que la
cobertura de glifs no depèn d'una xarxa externa.

## ⚙️ Com funciona

- És un **tema fill de Boost**: declara Boost com a pare i hereta totes les
  disposicions de pàgina que no redefineix, així que una actualització de Boost
  arriba a la majoria de pàgines sense feina.
- El full d'estils es compila en execució a partir de tres peces: els tokens del
  tema, el preajust per defecte de Boost i els components del tema.
- El tema **no afegeix cap capacitat, taula de base de dades ni tasca
  programada**. Els seus ajustos són ajustos de lloc.
- Retirar-lo és qüestió de seleccionar un altre tema: res més del lloc no depèn
  d'ell.

## 📋 Requisits

| Requisit | Versió |
|---|---|
| Moodle | 5.2 |
| PHP | 8.3+ |
| Altres plugins | Boost (inclòs a Moodle). El reestilat del catàleg de reserves només s'aplica si hi ha instal·lats `mod_booking` i `local_wunderbyte_table`; el tema funciona sense ells. |

## 🚀 Instal·lació

1. Copiar el codi a `public/theme/manaselab/`.
2. Completar la instal·lació des d'**Administració del lloc › Notificacions** (o
   per consola: `php admin/cli/upgrade.php --non-interactive`).
3. Purgar les memòries cau (**Administració del lloc › Desenvolupament › Purga
   les memòries cau** o `php admin/cli/purge_caches.php`).
4. Seleccionar el tema a **Administració del lloc › Aparença › Selector de
   temes**.

## 🔧 Ajustos

**Administració del lloc › Aparença › Configuració personalitzada del tema ›
Manas E-Lab**

### Navegació

La destinació de cadascun dels quatre elements de plataforma de la capçalera. Un
element amb la URL buida no es mostra, així que la capçalera es pot anar muntant
a mesura que les àrees de la plataforma entren en servei.

| Ajust | On apunta |
|---|---|
| URL de comunitat | L'àrea de comunitat (fòrums, grups). |
| URL de convocatòries | El llistat de convocatòries. |
| URL de formació | El llistat d'espais de formació. |
| URL de reserva d'espais | L'activitat de reserves del Manas Makers Lab. |

S'accepta tant una adreça absoluta com una relativa a l'arrel del lloc (per
exemple `/mod/booking/view.php?id=12`).

No hi ha cap ajust de color ni de tipografia a propòsit: el sistema visual està
tancat per contrast i un ajust permetria trencar-lo.

## 🗑️ Desinstal·lació

Seleccionar un altre tema al selector i desinstal·lar el plugin des
d'**Administració del lloc › Plugins › Vista general de plugins**. El tema no
guarda dades pròpies, així que no deixa res darrere; els fitxers pujats als
seus ajustos s'esborren amb el plugin.

## 🛠️ Desenvolupament

- El full d'estils el compila Moodle en execució, no es construeix amb Grunt.
  Editar `scss/` exigeix purgar les memòries cau, o posar
  `$CFG->themedesignermode = 1` mentre s'hi treballa.
- `scss/pre.scss` es compila **abans** del preajust de Boost (allà se
  sobreescriuen les variables de Bootstrap) i `scss/post.scss` **després**.
- Les carpetes d'idioma diferents de `en`, `es` i `ca` contenen ara mateix el
  text en anglès com a farciment fins que arribin les traduccions. Cap cadena
  visible no s'escriu mai en una plantilla.
- **El tema afegeix elements, mai no els amaga.** Quins elements del nucli
  apareixen (Inici del lloc, Escriptori, Els meus cursos) és decisió de
  l'administrador, a *Administració del lloc → Aparença → Navegació*. El tema
  deixa a propòsit `$THEME->removedprimarynavitems` buit en lloc d'imposar el seu
  criteri.
- **La navegació viu dins el tema.** `db/hooks.php` registra un callback a
  `\core\hook\navigation\primary_extend` que insereix els quatre elements de la
  plataforma en l'ordre exigit. És atípic que un tema porti lògica de navegació;
  és l'única via per col·locar un element *abans* del node Escriptori del nucli,
  perquè `$CFG->custommenuitems` sempre afegeix al final. El callback surt de
  seguida si el tema en ús és un altre.
- **La capçalera estén el renderer de Boost.** `theme_manaselab\output\core_renderer`
  estén `theme_boost\output\core_renderer`, no `\core_renderer`, perquè els cinc
  mètodes que sobreescriu Boost continuïn funcionant. Hi afegeix el botó «Crea un
  compte» mitjançant `navbar_plugin_output()`.
- **Un `!important` a `scss/manaselab/_navbar.scss`.** La marca de Boost porta la
  utilitat `d-none` per sota de 768 px, el `display: none` de la qual és
  `!important`, així que mostrar el logotip en pantalla estreta no es pot fer
  sense ell. Va marcat amb un comentari.

```bash
# Tests unitaris
vendor/bin/phpunit --filter theme_manaselab

# Tests d'acceptació
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Llicència

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat i Open Sans es distribueixen sota la SIL Open Font License 1.1.
