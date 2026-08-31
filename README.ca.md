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

> **La versió 0.1.0 és l'estructura instal·lable.** El tema s'instal·la, es pot
> seleccionar i es veu exactament igual que Boost. Tot el que apareix a sota és
> l'objectiu i s'afegeix per fases; aquest avís desapareix quan la llista sigui
> certa.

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

Aquesta versió encara no té pàgina d'ajustos.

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

```bash
# Tests unitaris
vendor/bin/phpunit --filter theme_manaselab

# Tests d'acceptació
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Llicència

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat i Open Sans es distribueixen sota la SIL Open Font License 1.1.
