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
> els components base, la capçalera, el peu institucional i la disposició d'accés
> ja hi són; les disposicions de portada i escriptori i el reestilat de reserves,
> encara no. Tot el que apareix a sota és l'objectiu; aquest avís desapareix quan
> la llista sigui certa.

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

### Peu institucional

El que mostra el peu de totes les pàgines del lloc, sota el contingut.

| Ajust | Què fa |
|---|---|
| Emblema de la Unió Europea | Imatge que es mostra al peu. Puja el fitxer en negatiu (text en blanc): la superfície del peu és fosca. Mentre no hi hagi fitxer, el peu es pinta només amb text. |
| Adreça de correu de contacte | Adreça a la qual el peu convida a escriure. Buida treu la línia de contacte, no el peu. |

El número de subvenció, la frase de finançament i el descàrrec no són ajustos:
són cadenes d'idioma, de manera que segueixen l'idioma de qui llegeix i no es
poden editar per dir alguna cosa que l'organisme finançador no ha aprovat.

### Peu de portada

La portada porta un peu més llarg, que afegeix marca, dues columnes d'enllaços i
una fila legal per sobre del bloc de finançament. Cadascuna d'aquestes peces
s'amaga mentre estigui buida, així que en una instal·lació nova el peu de la
portada es redueix a l'institucional.

| Ajust | Què fa |
|---|---|
| Logotip del peu de la portada | Logotip sobre un plafó blanc. Buit vol dir que no hi ha bloc de marca. |
| Facebook, Instagram, LinkedIn, YouTube | Adreça de cada perfil. La columna sencera desapareix si no n'hi ha cap. |
| URL de comunitat | L'àrea de comunitat (fòrums, grups). |
| URL de convocatòries | El llistat de convocatòries. |
| URL de formació | El llistat d'espais de formació. |
| URL de reserva d'espais | L'activitat de reserves del Manas Makers Lab. |
| URL de la política de privacitat | Enllaçada des de la fila legal. Buida amaga l'enllaç. |
| URL de la declaració d'accessibilitat | Enllaçada des de la fila legal. Buida amaga l'enllaç. |
| URL de la pàgina de contacte | Enllaçada des de la fila legal. Buida fa que l'enllaç escrigui a l'adreça de correu de contacte. |

Les quatre adreces de plataforma construeixen la columna *Plataforma* d'aquest
peu, que a més porta un enllaç d'accés només per a qui no ha iniciat sessió.
S'accepta tant una adreça absoluta com una relativa a l'arrel del lloc (per
exemple `/mod/booking/view.php?id=12`), i una de buida retira el seu enllaç.

No hi ha cap ajust de color ni de tipografia a propòsit: el sistema visual està
tancat per contrast i un ajust permetria trencar-lo.

### Els elements de la capçalera no són un ajust del tema

Els quatre elements de la plataforma de la capçalera són **elements de menú
personalitzat del lloc**, i es configuren a *Administració del lloc › Aparença ›
Configuració avançada del tema › Elements de menú personalitzats*
(`/admin/settings.php?section=themesettingsadvanced`). El tema no afegeix res a
la barra de navegació. El format és `text|url|title|idiomes`, una línia per
element i per idioma:

```
Community|/mod/forum/index.php||en
Calls|/course/index.php||en
Training|/course/||en
Space bookings|/mod/booking/||en
Comunitat|/mod/forum/index.php||ca
Convocatòries|/course/index.php||ca
```

Dues conseqüències que convé conèixer:

- Els elements de menú personalitzat s'afegeixen **després** dels del nucli,
  Administració del lloc inclosa. Un membre llegeix Escriptori · Comunitat ·
  Convocatòries · Formació · Reserva d'espais, que és l'ordre validat; un
  administrador llegeix Administració del lloc al mig d'aquesta llista.
- L'etiqueta de cada element s'escriu en aquest ajust, així que viu a la base de
  dades i no forma part del paquet del tema: instal·lar el tema en un altre lloc
  no s'emporta la capçalera.

**Un visitant no veu cap menú.** La capçalera pública del disseny és marca,
idioma, Inicia la sessió i Crea un compte, i ni els elements de menú
personalitzat ni els del nucli no es poden limitar a usuaris amb sessió, així que
el tema amaga per CSS el menú primari sencer (i la seva hamburguesa mòbil)
mentre no hi ha sessió.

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
- Les sis carpetes d'idioma estan traduïdes. `ru`, `ky` i `tr` són esborranys
  de traducció pendents de validar per un revisor nadiu. Cap cadena visible no
  s'escriu mai en una plantilla.
- **El tema no toca la navegació primària en PHP.** No registra cap callback de
  `primary_extend` i deixa `$THEME->removedprimarynavitems` buit, així que no
  afegeix ni amaga cap node. Els quatre elements de la plataforma són elements de
  menú personalitzat del lloc (vegeu més amunt) i quins elements del nucli
  apareixen (Inici del lloc, Escriptori, Els meus cursos) és decisió de
  l'administrador, a *Administració del lloc → Aparença → Navegació*. L'única
  excepció és visual i per sessió, no per node: `_navbar.scss` amaga el menú
  primari sencer i la seva hamburguesa mòbil per a visitants (`.notloggedin`),
  perquè la capçalera pública del disseny no porta menú. L'únic hook
  que conserva el tema és `before_http_headers`, que posa les pantalles d'avís del
  flux d'accés a la disposició d'accés.
- **La capçalera estén el renderer de Boost.** `theme_manaselab\output\core_renderer`
  estén `theme_boost\output\core_renderer`, no `\core_renderer`, perquè els cinc
  mètodes que sobreescriu Boost continuïn funcionant. Hi afegeix el botó «Crea un
  compte» mitjançant `navbar_plugin_output()`.
- **El selector d'idioma de la barra és del tema.** El nucli només l'exporta per
  a anònims i, tan bon punt hi ha sessió, el fica dins del menú d'usuari; la
  plataforma el vol a la barra en tots dos casos i amb la forma del disseny
  validat: un globus terraqüi amb l'idioma que s'està llegint i una fila per
  idioma amb el seu nom i el seu codi. Així doncs, `navbar_plugin_output()` pinta
  `theme_manaselab\output\components\language_menu` per a tothom, i
  `templates/theme_boost/language_menu.mustache` buida la còpia del nucli perquè
  a la barra hi hagi un selector i només un. Quins idiomes ofereix, i si hi ha
  selector ni que sigui, ho continua responent `\core\output\language_menu`: en
  un lloc amb una sola traducció, o amb el selector desactivat, no es pinta res.
  La capçalera d'accés fa servir el mateix component. A la barra, el selector obre
  el grup de la dreta, davant de l'interruptor de *Mode edició*: el renderer el
  pinta per davant de la campana i del globus de missatges, que el nucli fica al
  mateix buit, i un `order: -1` l'avança a l'interruptor, que Boost pinta abans
  del buit.
- **L'entrada d'idioma del menú d'usuari es deixa tal com és.** Qui té sessió veu
  l'idioma a la barra i dins del menú d'usuari. El nucli munta aquest submenú amb
  un `uniqid()`, de manera que amagar-lo obligaria a un selector que depèn de la
  posició de l'element a la llista; una entrada duplicada en un desplegable surt
  més barata que una regla que es trenca el dia que el nucli reordena aquest menú.
- **El peu institucional el pinta un mètode del renderer.**
  `core_renderer::standard_after_main_region_html()` crida el pare i afegeix el
  peu, que Boost pinta sota `#page` a les disposicions drawers, columns1 i
  columns2: totes les pàgines de navegació. L'alternativa, sobreescriure
  `theme_boost/footer.mustache`, obligaria a fusionar un parcial de Boost a cada
  actualització. Les pàgines incrustada, segura i de manteniment no pinten aquest
  forat i es queden expressament sense peu; la disposició d'accés l'inclou ella
  mateixa.
- **El peu és una secció amb nom, no un element `footer`.** La disposició drawers
  de Boost ja pinta un punt de referència `contentinfo`, el peu emergent, i un
  segon seria un duplicat.
- **Quin dels dos peus s'utilitza depèn de la pàgina, no de la sessió.**
  `pagelayout === 'frontpage'` rep el complet; tota la resta, incloses les
  pantalles d'accés, rep el compacte. Tots dos porten el bloc de finançament
  sencer: el descàrrec és obligatori a totes les pàgines, així que el compacte no
  l'escurça.
- **Els dos textos de l'organisme finançador es queden en anglès a tots els
  fitxers d'idioma.** L'agència només publica la redacció anglesa i traduir-la no
  correspon al tema. La resta del peu segueix l'idioma de qui llegeix.
- **La disposició d'accés substitueix la pantalla dividida de Boost.**
  `layout/login.php` pinta `theme_manaselab/login`: capçalera fina, formulari del
  nucli, panell de context i peu institucional, en una sola columna. El panell
  decoratiu de Boost i les seves xifres comercials simplement no es pinten; no se
  sobreescriu cap de les seves plantilles. `login/confirm.php` va amb la disposició
  heretada i es reestila només amb CSS.
- **El panell de context es tria pel tipus de pàgina.** `login-index`,
  `login-signup` i `login-forgot_password` tenen cadascun el seu text i la seva
  acció; qualsevol altra pàgina d'aquesta disposició (segon factor, verificació
  d'edat) es queda només amb el formulari. A la pàgina d'accés l'acció desapareix
  si el registre està tancat, i l'explicació de la plataforma es manté.
- **El selector d'idioma que el nucli pinta dins del formulari s'amaga per CSS.**
  La capçalera de la disposició en porta un altre a les cinc pantalles; es conserva
  el que hi és a totes.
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
