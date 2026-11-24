<h1 align="center">Tema Manas E-Lab</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-1.2.0-informational" alt="Versió">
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

> **La versió 1.0.0 és la fita de preproducció de l'1 de setembre de 2026.** El
> que no hi és pertany a les fases dos i tres: l'espai de projecte amb el seu
> itinerari de fases, les fites de cada fase i tot el que depèn de la decisió
> sobre l'aprovació de reserves (formulari de sol·licitud, estat pendent i cua
> de treball del gestor del hub).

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
4. Seleccionar el tema a **Administració del lloc › Aparença › Temes**.

## 🔧 Ajustos

**Administració del lloc › Aparença › Configuració personalitzada del tema ›
Manas E-Lab**

### Portada

Les bandes de convocatòries obertes, d'espais d'aprenentatge i de l'aparador de
projectes es construeixen a partir de cursos. Un curs és una convocatòria, un espai
d'aprenentatge o un projecte quan ho diuen els seus camps personalitzats de curs, i
aquests camps són del lloc, no del tema. Es creen a **Administració del lloc › Cursos › Camps personalitzats de
curs**, en una categoria anomenada *Manas E-Lab*:

| Camp | Nom curt | Tipus | Opcions |
|---|---|---|---|
| Space type | `spacetype` | Menú desplegable | `call`, `training`, `project`, `mentoring`, `community`, `event` |
| Call status | `callstatus` | Menú desplegable | `draft`, `soon`, `open`, `closed`, `resolved`, `archived` |
| Call opens | `callopens` | Data | — |
| Call closes | `callcloses` | Data | — |
| Space languages | `spacelangs` | Text curt | `en`, `ru`, `ky`, `tr`, separades per comes |
| Project stage | `projectstage` | Menú desplegable | `stage1_idea`, `stage2_validation`, `stage3_mvp`, `stage4_traction`, `stage5_consolidation` |
| Project sector | `projectsector` | Menú desplegable | `agrifood`, `health`, `education`, `tourism`, `energy`, `industry`, `ict`, `retail`, `logistics`, `fintech`, `socialimpact`, `creative`, `other` |
| Project need | `projectneed` | Text curt | Una frase, text lliure |

**Què és vinculant i què no.** El tema cerca els camps pel **nom curt**, a totes les
categories, així que la categoria és organització per a qui manté el lloc, no part
del contracte: es pot dir com sigui. Els noms curts i les claus de les opcions no.
Estan escrits exactament així a `classes/models/course_fields.php`,
`classes/models/call.php` i `classes/models/project.php`, i res no els tradueix des
de la configuració: les opcions
es desen com a claus neutres en anglès, mai com a text llegible, i el tema les
tradueix als quatre idiomes amb les seves pròpies cadenes. Reanomenar una opció a la
definició del camp treu els seus cursos de la banda, en silenci. Reordenar les
opcions és segur.

La columna *Camp* de dalt és només el que el lloc veu a l'editor de camps;
escriu-la en l'idioma en què es mantingui el lloc. De les sis opcions de `spacetype` la portada en llegeix
tres: `call` alimenta la banda de convocatòries, `training` la d'espais
d'aprenentatge i `project` l'aparador. L'escriptori les llegeix totes. Fins que els camps existeixin, cada banda
mostra el seu estat buit.

**Què necessita una targeta de l'aparador i de què prescindeix.** Un projecte és
qualsevol curs visible amb `spacetype = project`. La seva etapa i el seu sector són
menús desplegables, i la seva necessitat és una frase amb el que busca l'equip, que
la targeta retalla a dues línies. Cap de les tres és obligatòria: un projecte sense
etapa perd la píndola sobre la seva imatge, un sense sector perd l'etiqueta de sota i
un sense necessitat perd aquesta línia — la targeta continua dient que el projecte
existeix, que és per al que hi és l'aparador. Una etapa o un sector que el tema no sap
anomenar es descarta igual, així que afegir una opció pròpia estreny una targeta en
comptes de trencar la pàgina. La targeta no porta enllaç: la fitxa d'un projecte és
d'una fase posterior, i el curs que hi ha darrere no està obert a un visitant.

**Per què `spacelangs` és un camp de text.** El disseny l'anomena multiselecció, i
aquest Moodle no té cap tipus de camp de curs de multiselecció: els tipus del nucli
són casella, data, número, menú desplegable, text i àrea de text. Fins que el lloc
n'instal·li un, els idiomes s'escriuen com una llista de claus separades per comes,
en qualsevol ordre, per exemple `en,ru`. Una clau que el tema no coneix es descarta,
així que una errada treu aquell idioma de la targeta i deixa la resta. També es
llegeix un menú desplegable que contingui una de les quatre claus, per al lloc que
prefereixi la validació a la llista.

| Paràmetre | Què fa |
|---|---|
| Estats de convocatòria a la portada | Quins estats arriben a la portada, separats per comes i en l'ordre en què la banda els agrupa. Per defecte `open,soon,closed`. Un estat que el vocabulari no coneix es descarta en comptes de donar-se per bo. |
| Convocatòries a la portada | Quantes targetes mostra la banda. Per defecte 6. La resta queden darrere d'un enllaç *Veure totes les convocatòries*, que només apareix si *URL de convocatòries* està configurada més avall. |
| Espais d'aprenentatge a la portada | Quantes targetes mostra la banda. Per defecte 6. Un espai que passi d'aquest nombre no es mostra: aquesta banda no ofereix cap enllaç a la resta. |
| Projectes a la portada | Quantes targetes mostra l'aparador, ordenades alfabèticament per nom. Per defecte 8. Un projecte que passi d'aquest nombre no es mostra: aquesta banda no ofereix cap enllaç a la resta. |

El paràmetre és tota la porta: un estat que no hi estigui anomenat no arriba mai a
la portada, i per això el valor per defecte deixa fora draft, resolved i archived.
Dins de cada grup les convocatòries van ordenades pel dia en què obren, de la més
propera a la més llunyana. Només es llegeixen cursos visibles i no es consulta
matrícula, rol ni sessió: la banda és pública, i amagar un curs o la seva
categoria el treu de la banda.

La targeta no necessita més configuració. Mostra l'estat en una píndola, el nom
complet del curs, les dues dates en una línia cadascuna i la imatge de resum del
curs com a fons, sota un vel del blau institucional que manté llegible el text
blanc sobre qualsevol fotografia. Només les convocatòries obertes porten el botó
*Llegir la convocatòria*; una que està per arribar o ja tancada es llegeix, no
s'obre.

La banda d'espais d'aprenentatge llegeix els cursos el tipus d'espai dels quals és
`training`, en ordre alfabètic per nom i amb la mateixa porta pública: només cursos
visibles, sense consultar matrícula, rol ni sessió. La seva targeta mostra la
imatge de resum del curs, el nom complet, el resum del curs retallat a dues línies,
quantes unitats té el curs i en quins idiomes s'imparteix, i porta el botó *Obrir
l'espai*, que és el seu únic enllaç. Una unitat és una activitat del curs que un
visitant veuria llistada: ni amagada, ni en una secció amagada, ni sigil·losa. Els
idiomes s'escriuen en el seu propi idioma —English, Русский, Кыргызча, Türkçe— a
totes les versions de la plataforma, i no es tradueixen mai.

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
| URL de reserva d'espais | L'aparador d'espais reservables, `/local/tipbooking/index.php`. |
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

### Les bandes de la portada són regions de blocs

Quatre de les set bandes de la portada les edita el lloc, no el tema. Tres són
regions de blocs del tema, que s'omplen des de **Inici del lloc › Mode d'edició ›
Afegeix un bloc** i movent després el bloc a la regió:

| Regió | Què hi va |
|---|---|
| *Portada: heroi* | Un Bloc HTML: què és la plataforma, per a qui i una sola acció. |
| *Portada: què és Manas E-Lab* | Un Bloc HTML amb les tres frases que manté el consorci. |
| *Portada: aquest mes i notícies* | El bloc Calendari i el bloc Últims anuncis, un al costat de l'altre a partir de 1024 px. |

La quarta és el que la portada de Moodle tingui configurat (**Administració del
lloc › Aparença › Paràmetres de la portada**), que el tema pinta en una banda
pròpia al final de la pàgina. Deixar buits *Elements de la portada* i *Elements
de la portada quan s'ha iniciat la sessió* dona la pàgina del disseny; qualsevol
element que quedi actiu es veu allà, no entre les bandes.

Les tres bandes amb dades —convocatòries obertes, espais d'aprenentatge i
aparador de projectes— les construeix el tema. Convocatòries obertes llegeix els
camps personalitzats de curs descrits a *Paràmetres*; espais d'aprenentatge i
aparador de projectes mostren el seu estat buit fins que existeixi la seva capa de
dades. Els estats buits no porten botó d'acció: el missatge va sol.
#### Abans de res, activa el filtre de contingut multiidioma

**És un requisit, no una preferència.** Les quatre bandes de dalt són Blocs HTML,
i l'única manera que un bloc parli quatre idiomes és el filtre *Contingut
multiidioma* del nucli, amb `<span lang="xx" class="multilang">…</span>` al
voltant de cada versió. Aquest filtre ve **desactivat en un Moodle acabat
d'instal·lar**: s'activa a *Administració del lloc › Connectors › Filtres ›
Gestiona els filtres*.

Si està desactivat no falla res ni avisa ningú: el bloc pinta **totes** les
versions seguides, així que el titular de l'heroi de la portada pública es
llegeix cinc vegades seguides. És una fallada silenciosa i molt visible alhora.

**I s'ha d'aplicar a capçaleres, no només a contingut.** A la columna *Aplicar a*
d'aquesta mateixa pàgina, tria *Contingut i encapçalaments*. El **títol** d'un bloc
passa per `format_string()`, que només llança els filtres marcats per a capçaleres,
així que amb l'ajust per defecte el títol del bloc d'ajuda de l'escriptori treu les
seves cinc versions enganxades en una sola línia. Mesurat al lloc de
desenvolupament, amb el filtre actiu només per a contingut:
`Need help?Нужна помощь?Жардам керекпи?…`. El **cos** d'un bloc passa per
`format_text()` i es filtra de les dues maneres, i per això les bandes de la
portada surten bé mentre un títol no.

Les cadenes del tema (`lang/`) i els elements de menú personalitzats de la
capçalera no depenen d'aquest filtre: tenen el seu propi mecanisme d'idioma.

#### Els dos Blocs HTML, llests per enganxar

Enganxa'ls a la **vista de codi font** de l'editor (botó `<>`), no a la visual:
TinyMCE reescriu els estils en línia i es menja els `span` de `multilang`. Deixa
el **títol del bloc buit** en tots dos: la banda ja duu el seu encapçalament. Tots
dos usen els tokens del tema (`--manaselab-*`), així que un canvi del sistema
visual els arriba també.

**Heroi** — regió *Portada: heroi*. La imatge es llegeix de `pix/hero-image.jpg`
del tema, així que viatja amb el codi i no cal pujar-la; se substitueix el fitxer
i l'URL es queda igual. Si Moodle no és a l'arrel del domini, prefixa `/login/…`
i `/theme/image.php` amb el subdirectori.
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

**Què és Manas E-Lab** — regió *Portada: què és Manas E-Lab*. Un plafó fosc sobre
el blau institucional amb tres columnes. El plafó no duu cap marge negatiu: el
tema retira el marc de targeta d'aquesta regió i torna els 16 px que hi afegeix el
cos del bloc, així que el plafó cau sol sobre els marges laterals de la banda. Les
icones són classes de Font Awesome, que el tema ja carrega: l'SVG en línia no
sobreviu a l'editor.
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

## 🧭 L'escriptori

L'àrea personal de la plataforma és l'escriptori de Moodle amb una disposició
pròpia: una columna de seccions al centre i el calaix de blocs a la dreta, que neix
obert i després es queda com el lector el deixi.

**Què mostra la columna central depèn de què tingui ja el compte.** El tema ho
resol sol, a partir dels rols del lloc i de les matriculacions de l'usuari, en
aquest ordre:

| El compte | Veu |
|---|---|
| Administra el lloc, pot gestionar els espais reservables (`local/tipbooking:manage` al lloc), o té un rol de l'arquetip *gestor* al lloc | Avui al laboratori (totes les reserves de tots els espais d'aquell dia, amb qui les ha fet), les activitats que esperen revisió i el plafó que obre la gestió d'espais |
| Fa classe en un espai de tipus *projecte* | Els projectes que acompanya amb com va cada un, la feina que l'espera i les seves pròpies reserves |
| Està matriculat en un espai de tipus *projecte* | Les etapes del projecte amb la que és en curs, l'activitat que l'espera, els seus projectes i els seus espais de formació |
| Només està matriculat en espais de formació | Els seus espais de formació |
| Encara no té res | Tres rutes per començar: les convocatòries, els espais de formació i la comunitat |

La línia de sota la salutació canvia amb cada una de les cinc, i cada secció que pot
quedar-se buida porta el seu propi estat buit amb una sortida.

**Tipus d'espai.** Quines seccions rep un compte, i a quina targeta cau cada espai,
surt del camp personalitzat de curs `spacetype`, les sis opcions del qual llegeix el
tema per la seva clau neutra: `call`, `training`, `project`, `mentoring`, `community`
i `event`. Un camp de tipus *Llista* desa la **posició** de l'opció, així que les
opcions noves s'afegeixen al **final** de la llista i mai pel mig: inserir-ne una
desplaça tots els espais ja classificats.

**Les reserves.** L'escriptori i el calaix llegeixen les reserves de
`local_tipbooking`, sense cap paràmetre: les reserves del lector que encara no han
acabat i, per als gestors, totes les reserves del dia. Sense el plugin instal·lat, les
seccions i la peça del calaix que mostren reserves simplement no hi són.

**Què ha de configurar el lloc un cop.** L'escriptori de Moodle porta quatre blocs
propis (*Vista general de cursos*, *Línia de temps*, *Calendari* i *Elements
consultats recentment*), i dos d'ells cauen al centre de la pantalla, sobre les
seccions del tema. A *Administració del lloc → Aparença → Escriptori per defecte*:

1. Esborrar aquests quatre blocs.
2. Afegir **Propers esdeveniments** al calaix dret: és el bloc de calendari del
   nucli, i el tema el reestila fins a la llista de dates del disseny.
3. Afegir un bloc de **Text** al calaix dret amb el text d'ajuda i contacte, i
   posar-li títol. Tots dos són més avall, a punt per enganxar a la vista de codi
   font de l'editor, amb les seves etiquetes d'idioma.
4. Guardar. Qui ja hagués obert el seu escriptori es queda amb la seva pròpia còpia
   de la pàgina: els blocs nous li arriben després de *Restablir la pàgina*.

*Els meus mentors*, *Les meves reserves* i *Convocatòries obertes* **no** són blocs
que calgui afegir: els pinta el tema al calaix amb el mateix marc que un bloc real.
Ningú els ha de col·locar i, en canvi, el lector no els pot moure, amagar ni
treure.

Títol d'aquest bloc:

```html
<span lang="en" class="multilang">Need help?</span><span lang="ru" class="multilang">Нужна помощь?</span><span lang="ky" class="multilang">Жардам керекпи?</span><span lang="tr" class="multilang">Yardım mı gerekiyor?</span><span lang="es" class="multilang">¿Necesitas ayuda?</span>
```

Contingut d'aquest bloc:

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

Les dues classes del primer paràgraf són la lletra petita atenuada del disseny:
l'escala de mides del tema i el gris atenuat de Bootstrap, que el tema retenyeix.
La ratlla sota el títol la pinta el tema a tots els blocs del calaix, així que
l'HTML que es pega no la porta. El bloc es llegeix en cinc idiomes: qui navegui
en català veu l'anglès, perquè el filtre multiidioma cau en la primera versió
del grup.

**Què encara no hi és.** Les fites de l'etapa en curs (el vocabulari no està
tancat), els missatges de l'escriptori i la cua de reserves pendents d'aprovació.

## 🧰 Reserva d'equips

El catàleg del Manas Makers Lab és l'activitat *Reserva* de `mod_booking` amb
`local_wunderbyte_table`. **El tema només el reestila amb CSS**: no sobreescriu
ni una plantilla d'aquests plugins i no canvia cap comportament. Tots dos poden no
estar instal·lats i el tema continua funcionant.

Què pinta el tema: les pestanyes exteriors i interiors del catàleg, el plafó de
filtres, la cerca, l'ordre, el formulari de baixada i la paginació de la taula,
les files d'opció, l'estat de disponibilitat, el botó de reserva en cadascun dels
seus estats, l'estat buit de la taula, la fitxa de l'equip (títol, descripció,
targeta d'informació) i l'atribució del fabricant al peu del catàleg.

**El catàleg és un mosaic de targetes, i això també és CSS.** La vista de targetes
del plugin necessita la versió de pagament, així que el que el lloc pinta és la
llista: una fila ampla per màquina. El tema converteix aquesta llista en el disseny
validat: tres columnes a 1200 px i una a 390 px, cada fila plegada en una targeta
vertical amb una banda de color que porta el tipus de màquina, les metadades com a
píndoles, la descripció a sota i el botó de reserva en un peu alineat a baix a
totes les targetes. Es fa amb `grid`, `order` i pseudo-elements: no se
sobreescriu cap plantilla del plugin. El preu és que aquestes regles segueixen
l'**ordre i els noms de columna** que emet el plugin, així que una actualització
seva pot descol·locar la targeta (continua sent una llista llegible; deixa de
semblar-se al disseny).

### Tipus d'equip: un camp personalitzat i tres passos

Cada màquina és una opció de reserva, i el seu tipus (impressora 3D, impressora
UV, màquina de marcatge, marcatge làser, talladora làser CNC, ordinador, lloc de
treball) és un **camp personalitzat de l'opció de reserva**, no del curs. El tipus
és la banda de color de la part superior de la targeta: el seu to, la seva icona de
marca d'aigua i la píndola blanca amb el nom del tipus. Aquest nom s'imprimeix
sempre com a text a la píndola, així que el tipus no depèn mai només del color — i
per això el pas 2 no és opcional.

1. Crear el camp a **Administració del lloc › Plugins › Mòduls d'activitat ›
   Reserves › Camps personalitzats**: una categoria, un camp de tipus *Llista* amb
   nom curt `equiptype` i una opció per tipus de màquina.
2. A l'activitat de reserves, afegir-lo als **dos** paràmetres de camps
   personalitzats del formulari: el d'*opcions de filtre*, que registra el camp com
   a atribut de dades de la targeta i construeix el filtre per tipus, **i** el de
   *camps que es mostren*, que és el que posa el valor a la fila. Cap dels dos és
   opcional, i fallen de manera diferent: només amb el primer no s'escriu mai
   `data-equiptype` i la banda de color no apareix; només amb el segon s'imprimeix
   el nom però res no l'acoloreix. Tots dos són al formulari de l'activitat, no als
   paràmetres del lloc.
3. **Purgar les memòries cau.** El plugin desa en memòria cau la llista de camps
   personalitzats i no la invalida quan se'n crea o es reanomena un, així que el
   formulari de l'activitat no oferirà un camp acabat de crear fins a la purga.

Un camp de tipus *Llista* desa la **posició** de l'opció triada, no el seu text.
Una màquina importada des d'un full de càlcul es queda amb el text, i aleshores
per a la plataforma no té tipus: ni banda, ni nom, i falta al filtre. Cal obrir
cada màquina importada un cop i triar-ne el tipus al formulari.

El botó **Reservar** de la targeta no necessita cap paràmetre: el plugin afegeix
`booknow` ell mateix als camps de la llista, i per això no és entre les opcions
d'aquest formulari.

El nom curt és l'únic paràmetre: és a la primera línia de
`scss/manaselab/_booking.scss` (`$manaselab-equipment-field`), i els set tipus són
el mapa que hi ha just a sota. Reanomenar el camp, afegir un tipus de màquina o
canviar un to és editar una línia allà. Les **etiquetes de les opcions del camp
són les claus d'aquest mapa**, així que si es reanomena una etiqueta cal
actualitzar el mapa.

### Dos paràmetres del lloc i una cadena

- **El títol d'una màquina ha d'obrir a la mateixa pestanya.** *Administració del
  lloc › Plugins › Mòduls d'activitat › Reserves › Comportament al fer clic al
  títol d'una opció de reserva* → *Obrir a la mateixa finestra*. Per defecte obre
  una pestanya nova sense avisar, que en un mòbil sembla que s'ha perdut el
  catàleg.
- **L'avís del compte que no pot reservar.** Si es retira *Reservar opcions*
  (`mod/booking:choose`) al rol d'estudiant a l'activitat, el plugin substitueix el
  botó pel seu propi missatge, *No right to book*, amb el mateix avís verd que fa
  servir per a *Reservat*: el tema no els pot distingir per CSS, així que és la
  redacció la que ha de fer la feina. Escriure qui pot reservar i on demanar accés
  a **Administració del lloc › Idioma › Personalització d'idioma**, component
  `mod_booking`, cadenes `bocondcapbookingchoosenotavailable` (al catàleg) i
  `bocondcapbookingchoosefullnotavailable` (a la fitxa de l'equip). Totes dues
  s'imprimeixen com a HTML, així que un enllaç `mailto:` a l'adreça institucional
  funciona.

### Què no pot fer la versió lliure, i què es configura al seu lloc

| Què es volia | Com es resol aquí |
|---|---|
| Una fotografia de la màquina al catàleg | No és possible a la vista de llista de la versió lliure. La imatge de l'opció **sí** que es veu a la fitxa, dins de la descripció. La targeta obre amb una banda de color al seu lloc. |
| Les paraules *Complet* / *Queden poques places*, o *1 unitat disponible* | Paràmetre de pagament. La versió lliure imprimeix la fracció `reservades/total`, que diu el mateix amb paraules; el tema hi afegeix la icona d'estat per classe. El tema no escriu mai aquest text en CSS: una cadena en una fulla d'estils no es tradueix. |
| *Temps màxim de reserva* i *Requereix formació* a la targeta | No són camps natius. Dos camps personalitzats més de l'opció, creats i mostrats com `equiptype`, surten sols a la targeta, amb la seva icona. Surten com a text, no com a píndoles: el tema enumera les columnes que converteix en píndola, així que un camp nou és una classe més en aquesta llista de `scss/manaselab/_booking.scss`. |
| Una icona per tipus d'equip a la **fitxa** | El tema pinta icona i to al catàleg, on el tipus va escrit a la fila. A la fitxa el tipus és text pla sense marca pròpia, així que allà tots els tipus comparteixen una icona neutra. |
| *Les meves reserves* en una altra pàgina del lloc | La pestanya de l'activitat, enllaçada directament: `/mod/booking/view.php?id=<cmid>&whichview=mybooking`. Els codis curts del plugin necessiten la versió de pagament. |
| Amagar el logotip del fabricant | Paràmetre de pagament, i es queda visible a propòsit: és l'atribució del programari lliure sobre el qual funciona la plataforma. El tema només li dóna aire i un to discret. |
| Que reservi qualsevol, amb aprovació prèvia | Pot reservar qualsevol usuari identificat: `enrol_autoenrol` el matricula al curs quan l'obre i el rol d'estudiant conserva *Reservar opcions* (`mod/booking:choose`). Totes les opcions tenen *Reservar sempre només després de confirmació* (`waitforconfirmation`), així que la reserva queda pendent fins que la confirma a *Gestionar respostes* qui té `mod/booking:bookforothers` a l'activitat (Gestor del lloc, Formador del curs) o `mod/booking:alwayscanapprove` (admin), mitjançant `bookingextension_confirmation_trainer`. |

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
- **El tema duu capa de dades, a `classes/models/`.** Un tema amb lògica de domini
  és atípic a Moodle i qui hereti aquest no l'esperarà allà. És un canvi
  conscient: l'alternativa era un quart connector per transferir el 2027.
  `models\course_fields` resol pel nom curt els camps personalitzats de curs de la
  plataforma i els guarda en memòria per petició; `models\call` llegeix les
  convocatòries. Res més consulta dades: les disposicions componen, els
  renderables reben models i les plantilles pinten. Un camp personalitzat de tipus
  selecció desa la **posició** de l'opció dins del camp, no l'opció, i per això
  tota comparació passa per `course_fields::get_option_value()` en comptes de
  comparar cadenes.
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
- **La disposició de portada és una còpia curta de la de calaixos de Boost.**
  `layout/frontpage.php` pinta `theme_manaselab/frontpage`, que **inclou** els
  parcials de Boost de la capçalera del document, la barra de navegació, el
  calaix de blocs i el peu emergent en lloc de copiar-los, i deixa fora el calaix
  de l'índex de curs: la portada és el curs del lloc, on `core_course_drawer()`
  sempre retorna buit. Una actualització de Boost que canviï l'estructura
  d'aquesta disposició no arriba a aquesta pàgina: és el deute que arrosseguen
  les disposicions pròpies.
- **La capçalera de pàgina del nucli es pinta només per a qui pot editar.**
  `output.full_header` porta el nom del lloc, el missatge de benvinguda i el menú
  d'ajustos de la portada, i el disseny validat obre la pàgina amb l'heroi. Per
  això el tema la pinta —i amb ella la navegació secundària— només quan
  `$PAGE->user_allowed_editing()` és cert, cosa que conserva l'entrada a aquests
  ajustos sense deixar un titular solt a la pàgina pública. El que la portada de
  Moodle tingui configurat es pinta sempre, per a tothom.
- **Les bandes són una secció amb nom, no el punt de referència `main`.**
  `output.main_content` porta un `role="main"` del nucli, i una pàgina duu un sol
  `main`, de manera que la pila de bandes és un `section` amb un `h1` ocult a la
  vista i el punt de referència principal es queda a la zona que conté el
  contingut de la portada de Moodle.
- **El tema declara tres regions de blocs.** `manaselab-hero`, `manaselab-about`
  i `manaselab-news` es declaren a la disposició de portada i es nomenen amb les
  cadenes `region-manaselab-*`. Un tema que substitueixi aquest ha de conservar
  aquests noms o els blocs col·locats a dins queden orfes.
- **Un `!important` a `scss/manaselab/_navbar.scss`.** La marca de Boost porta la
  utilitat `d-none` per sota de 768 px, el `display: none` de la qual és
  `!important`, així que mostrar el logotip en pantalla estreta no es pot fer
  sense ell. Va marcat amb un comentari.
- **Se sobreescriu una plantilla del nucli: `core_calendar/upcoming_mini`.** El
  disseny validat posa una caixa de data —mes sobre dia— on el nucli posa la icona
  de l'activitat, i el nucli pinta la data de l'esdeveniment com una sola cadena,
  així que el CSS no la pot partir. La còpia de `templates/core_calendar/` canvia
  aquell únic element i res més, i la caixa és decorativa: la data completa es
  continua llegint sota el títol. Una actualització de Moodle que toqui aquella
  plantilla s'ha de fusionar en aquesta còpia. Tota la resta dels dos blocs natius
  de la banda de portada és CSS, a `scss/manaselab/_blocks.scss`.
- **`scss/manaselab/_booking.scss` estila les entranyes de dos plugins de tercers,
  i això és el deute del reestilat de reserves.** Tots els seus selectors són de
  `mod_booking` o de `local_wunderbyte_table` —noms de classe, identificadors i
  atributs `data-` de les seves plantilles—, així que una actualització de
  qualsevol dels dos pot deixar una regla apuntant a res. Falla en silenci i només
  visualment: la pàgina continua funcionant, simplement deixa de semblar-se a la
  plataforma. El mosaic del catàleg és la part més profunda d'aquest deute: no
  decora el marcatge, el **recompon** (`grid` al contenidor de files, `order` a les
  cel·les, la banda de color com a pseudo-element), així que depèn de l'ordre i dels
  noms de columna que emet el plugin, no només de les seves classes. El fitxer està limitat a `.path-mod-booking`, així que no toca res
  fora d'aquestes pàgines, no fa servir cap `!important` i no canvia cap
  comportament: qui hereti aquest tema el pot esborrar i no perd res més que
  l'aspecte. Tres regles existeixen per desfer una regla del plugin, no per afegir
  res: el plafó de filtres de la taula es quedava com una columna estreta de
  graella per sota de 768 px (la regla mòbil del mateix plugin perd per
  especificitat contra la seva regla d'escriptori), el seu cercador demanava
  `calc(100vw - 100px)` i els seus botons de filtre dibuixaven un focus de 2 px
  allà on aquesta plataforma exigeix 3 px.

```bash
# Tests unitaris
vendor/bin/phpunit --filter theme_manaselab

# Tests d'acceptació
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Llicència

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat i Open Sans es distribueixen sota la SIL Open Font License 1.1.
