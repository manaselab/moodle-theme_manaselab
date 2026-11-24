<h1 align="center">Tema Manas E-Lab</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-1.2.0-informational" alt="Versión">
  <a href="https://moodle.org"><img src="https://img.shields.io/badge/Moodle-5.2-orange?logo=moodle" alt="Moodle"></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/License-GPL--3.0-green" alt="Licencia">
  <a href="https://tresipunt.com"><img src="https://img.shields.io/badge/made%20by-Tresipunt-F84015" alt="Hecho por Tresipunt"></a>
</p>

<p align="center"><b>El sistema visual de un hub de emprendimiento, sobre Boost.</b></p>

<p align="center"><a href="README.md">🇬🇧 English</a> · <b>🇪🇸 Español</b> · <a href="README.ca.md">Català</a></p>

Tema hijo de Boost que aplica el sistema visual de Manas E-Lab a un sitio Moodle
y aporta sus propias disposiciones de portada, acceso y escritorio. No modifica
el núcleo de Moodle ni el código o las plantillas de ningún otro plugin: el
catálogo de reservas y las tablas que usa se reestilan solo con CSS.

---

## ✨ Qué hace

> **La versión 1.0.0 es el hito de preproducción del 1 de septiembre de 2026.**
> Lo que no está en ella es de las fases dos y tres: el espacio de proyecto con
> su itinerario de fases, los hitos de cada fase y todo lo que depende de la
> decisión sobre la aprobación de reservas (formulario de solicitud, estado
> pendiente y cola de trabajo del gestor del hub).

- **Sistema visual móvil primero** — color, tipografía, espaciado, forma y foco
  declarados una sola vez como variables de Bootstrap y propiedades
  personalizadas de CSS, para que un cambio en todo el sitio sea de una línea.
- **Tipografías autoalojadas** — las dos familias viajan dentro del tema,
  troceadas por subconjunto unicode, sin ninguna petición a un CDN externo.
- **Disposiciones propias** — portada, acceso y escritorio tienen su propia
  disposición y plantilla; el resto se hereda de Boost.
- **Pie institucional** — número de subvención, frase de financiación y descargo
  en todas las páginas de navegación.
- **Accesibilidad como puerta** — contraste mínimo de texto 4,5:1, foco de 3 px
  en todo elemento interactivo, objetivos táctiles de 44 px y ningún estado
  señalado solo por color. En móvil ningún botón flota sobre el contenido.

## 🧭 Casos de uso

### Un hub público que debe parecerse a sí mismo, no a Moodle

Una institución pequeña tiene un sitio de cara al público cuya portada, pantalla
de acceso y escritorio se diseñaron fuera de Moodle. El administrador instala el
tema, lo selecciona y obtiene las disposiciones diseñadas sin que nadie edite
una plantilla del núcleo: el contenido de las bandas fijas se rellena con
Bloques HTML colocados en las regiones propias del tema.

### Un sitio que debe cumplir los requisitos visuales de un organismo financiador

Un proyecto financiado por un programa público debe mostrar un emblema, un
número de subvención y un descargo legal en todas las páginas y en todos los
idiomas del sitio. El administrador sube el emblema en los ajustes del tema y
fija la dirección de contacto; el tema pinta el pie en todas las páginas de
navegación tomando el texto de los archivos de idioma, así que traducirlo es
trabajo de paquete de idioma y no de edición de HTML.

### Un sitio multiidioma sin acceso fiable a CDN públicos

Un sitio cuyos usuarios leen alfabetos cirílico, cirílico extendido y latino
extendido no puede depender de fuentes servidas por un CDN ajeno. El tema
incluye los archivos de fuente, uno por familia y subconjunto unicode, de modo
que la cobertura de glifos no depende de una red externa.

## ⚙️ Cómo funciona

- Es un **tema hijo de Boost**: declara Boost como padre y hereda todas las
  disposiciones de página que no redefine, así que una actualización de Boost
  llega a la mayoría de páginas sin trabajo.
- La hoja de estilos se compila en ejecución a partir de tres piezas: los tokens
  del tema, el preajuste por defecto de Boost y los componentes del tema.
- El tema **no añade ninguna capacidad, tabla de base de datos ni tarea
  programada**. Sus ajustes son ajustes de sitio.
- Retirarlo es cuestión de seleccionar otro tema: nada más del sitio depende
  de él.

## 📋 Requisitos

| Requisito | Versión |
|---|---|
| Moodle | 5.2 |
| PHP | 8.3+ |
| Otros plugins | Boost (incluido en Moodle). El reestilado del catálogo de reservas solo se aplica si están instalados `mod_booking` y `local_wunderbyte_table`; el tema funciona sin ellos. |

## 🚀 Instalación

1. Copiar el código en `public/theme/manaselab/`.
2. Completar la instalación desde **Administración del sitio › Notificaciones**
   (o por consola: `php admin/cli/upgrade.php --non-interactive`).
3. Purgar las cachés (**Administración del sitio › Desarrollo › Purgar cachés** o
   `php admin/cli/purge_caches.php`).
4. Seleccionar el tema en **Administración del sitio › Apariencia › Temas**.

## 🔧 Ajustes

**Administración del sitio › Apariencia › Ajustes personalizados del tema ›
Manas E-Lab**

### Portada

Las bandas de convocatorias abiertas, de espacios de aprendizaje y de la vitrina de
proyectos se construyen a partir de cursos. Un curso es una convocatoria, un espacio
de aprendizaje o un proyecto cuando lo dicen sus campos personalizados de curso, y
esos campos son del sitio, no del tema. Se crean en **Administración del sitio › Cursos › Campos personalizados de
curso**, en una categoría llamada *Manas E-Lab*:

| Campo | Nombre corto | Tipo | Opciones |
|---|---|---|---|
| Space type | `spacetype` | Menú desplegable | `call`, `training`, `project`, `mentoring`, `community`, `event` |
| Call status | `callstatus` | Menú desplegable | `draft`, `soon`, `open`, `closed`, `resolved`, `archived` |
| Call opens | `callopens` | Fecha | — |
| Call closes | `callcloses` | Fecha | — |
| Space languages | `spacelangs` | Texto corto | `en`, `ru`, `ky`, `tr`, separadas por comas |
| Project stage | `projectstage` | Menú desplegable | `stage1_idea`, `stage2_validation`, `stage3_mvp`, `stage4_traction`, `stage5_consolidation` |
| Project sector | `projectsector` | Menú desplegable | `agrifood`, `health`, `education`, `tourism`, `energy`, `industry`, `ict`, `retail`, `logistics`, `fintech`, `socialimpact`, `creative`, `other` |
| Project need | `projectneed` | Texto corto | Una frase, texto libre |

**Qué es vinculante y qué no.** El tema busca los campos por **nombre corto**, en
todas las categorías, así que la categoría es organización para quien mantiene el
sitio, no parte del contrato: puede llamarse como sea. Los nombres cortos y las
claves de las opciones no. Están escritos exactamente así en
`classes/models/course_fields.php`, `classes/models/call.php` y
`classes/models/project.php`, y nada los traduce
del lado de la configuración: las opciones se guardan como claves neutras en
inglés, nunca como texto legible, y el tema las traduce a los cuatro idiomas con
sus propias cadenas. Renombrar una opción en la definición del campo saca sus
cursos de la banda, en silencio. Reordenar las opciones es seguro.

La columna *Campo* de arriba es solo lo que el sitio ve en el editor de campos;
escríbela en el idioma en que se mantenga el sitio. De las seis opciones de `spacetype` la portada lee
tres: `call` alimenta la banda de convocatorias, `training` la de espacios de
aprendizaje y `project` la vitrina. El escritorio las lee todas. Hasta que los campos existan, cada
banda muestra su estado vacío.

**Qué necesita una tarjeta de la vitrina y de qué prescinde.** Un proyecto es
cualquier curso visible con `spacetype = project`. Su etapa y su sector son menús
desplegables, y su necesidad es una frase con lo que busca el equipo, que la tarjeta
recorta a dos líneas. Ninguna de las tres es obligatoria: un proyecto sin etapa
pierde la píldora sobre su imagen, uno sin sector pierde la etiqueta de debajo y uno
sin necesidad pierde esa línea — la tarjeta sigue diciendo que el proyecto existe,
que es para lo que está la vitrina. Una etapa o un sector que el tema no sabe nombrar
se descarta igual, así que añadir una opción propia estrecha una tarjeta en vez de
romper la página. La tarjeta no lleva enlace: la ficha de un proyecto es de una fase
posterior, y el curso que hay detrás no está abierto a un visitante.

**Por qué `spacelangs` es un campo de texto.** El diseño lo llama multiselección, y
este Moodle no tiene ningún tipo de campo de curso multiselección: los tipos del
núcleo son casilla, fecha, número, menú desplegable, texto y área de texto. Hasta
que el sitio instale uno, los idiomas se escriben como una lista de claves
separadas por comas, en cualquier orden, por ejemplo `en,ru`. Una clave que el tema
no conoce se descarta, así que una errata quita ese idioma de la tarjeta y deja el
resto. También se lee un menú desplegable que contenga una de las cuatro claves,
para el sitio que prefiera la validación a la lista.

| Ajuste | Qué hace |
|---|---|
| Estados de convocatoria en la portada | Qué estados llegan a la portada, separados por comas y en el orden en que la banda los agrupa. Por defecto `open,soon,closed`. Un estado que el vocabulario no conoce se descarta en vez de darse por bueno. |
| Convocatorias en la portada | Cuántas tarjetas muestra la banda. Por defecto 6. El resto quedan tras un enlace *Ver todas las convocatorias*, que solo aparece si *URL de convocatorias* está configurada más abajo. |
| Espacios de aprendizaje en la portada | Cuántas tarjetas muestra la banda. Por defecto 6. Un espacio que pase de ese número no se muestra: esta banda no ofrece enlace al resto. |
| Proyectos en la portada | Cuántas tarjetas muestra la vitrina, ordenadas alfabéticamente por nombre. Por defecto 8. Un proyecto que pase de ese número no se muestra: esta banda no ofrece enlace al resto. |

El ajuste es toda la puerta: un estado que no esté nombrado en él no llega nunca a
la portada, y por eso el valor por defecto deja fuera draft, resolved y archived.
Dentro de cada grupo las convocatorias van ordenadas por el día en que abren, de
la más próxima a la más lejana. Solo se leen cursos visibles y no se consulta
matriculación, rol ni sesión: la banda es pública, y ocultar un curso o su
categoría lo saca de la banda.

La tarjeta no necesita más configuración. Muestra el estado en una píldora, el
nombre completo del curso, las dos fechas en una línea cada una y la imagen de
resumen del curso como fondo, bajo un velo del azul institucional que mantiene
legible el texto blanco sobre cualquier fotografía. Solo las convocatorias
abiertas llevan el botón *Leer la convocatoria*; una que está por llegar o ya
cerrada se lee, no se abre.

La banda de espacios de aprendizaje lee los cursos cuyo tipo de espacio es
`training`, en orden alfabético por nombre y con la misma puerta pública: solo
cursos visibles, sin consultar matriculación, rol ni sesión. Su tarjeta muestra la
imagen de resumen del curso, el nombre completo, el resumen del curso recortado a
dos líneas, cuántas unidades tiene el curso y en qué idiomas se imparte, y lleva el
botón *Abrir el espacio*, que es su único enlace. Una unidad es una actividad del
curso que un visitante vería listada: ni oculta, ni en una sección oculta, ni
sigilosa. Los idiomas se escriben en su propio idioma —English, Русский, Кыргызча,
Türkçe— en todas las versiones de la plataforma, y no se traducen nunca.

### Pie institucional

Lo que muestra el pie de todas las páginas del sitio, bajo el contenido.

| Ajuste | Qué hace |
|---|---|
| Emblema de la Unión Europea | Imagen que se muestra en el pie. Sube el archivo en negativo (texto en blanco): la superficie del pie es oscura. Mientras no haya archivo, el pie se pinta solo con texto. |
| Dirección de correo de contacto | Dirección a la que el pie invita a escribir. Vacía quita la línea de contacto, no el pie. |

El número de subvención, la frase de financiación y el descargo no son ajustes:
son cadenas de idioma, así que siguen el idioma de quien lee y no se pueden
editar para decir algo que el organismo financiador no ha aprobado.

### Pie de portada

La portada lleva un pie más largo, que añade marca, dos columnas de enlaces y una
fila legal por encima del bloque de financiación. Cada una de esas piezas se
oculta mientras esté vacía, así que en una instalación nueva el pie de la portada
se reduce al institucional.

| Ajuste | Qué hace |
|---|---|
| Logotipo del pie de la portada | Logotipo sobre un panel blanco. Vacío significa que no hay bloque de marca. |
| Facebook, Instagram, LinkedIn, YouTube | Dirección de cada perfil. La columna entera desaparece si no hay ninguno. |
| URL de comunidad | El área de comunidad (foros, grupos). |
| URL de convocatorias | El listado de convocatorias. |
| URL de formación | El listado de espacios de formación. |
| URL de reserva de espacios | El escaparate de espacios reservables, `/local/tipbooking/index.php`. |
| URL de la política de privacidad | Enlazada desde la fila legal. Vacía oculta el enlace. |
| URL de la declaración de accesibilidad | Enlazada desde la fila legal. Vacía oculta el enlace. |
| URL de la página de contacto | Enlazada desde la fila legal. Vacía hace que el enlace escriba a la dirección de correo de contacto. |

Las cuatro direcciones de plataforma construyen la columna *Plataforma* de este
pie, que además lleva un enlace de acceso solo para quien no ha iniciado sesión.
Se acepta tanto una dirección absoluta como una relativa a la raíz del sitio (por
ejemplo `/mod/booking/view.php?id=12`), y una vacía retira su enlace.

No hay ningún ajuste de color ni de tipografía a propósito: el sistema visual
está cerrado por contraste y un ajuste permitiría romperlo.

### Los elementos de la cabecera no son un ajuste del tema

Los cuatro elementos de la plataforma de la cabecera son **elementos de menú
personalizado del sitio**, y se configuran en *Administración del sitio ›
Apariencia › Configuración avanzada del tema › Elementos de menú personalizados*
(`/admin/settings.php?section=themesettingsadvanced`). El tema no añade nada a la
barra de navegación. El formato es `texto|url|title|idiomas`, una línea por
elemento y por idioma:

```
Community|/mod/forum/index.php||en
Calls|/course/index.php||en
Training|/course/||en
Space bookings|/mod/booking/||en
Comunidad|/mod/forum/index.php||es
Convocatorias|/course/index.php||es
```

Dos consecuencias que conviene conocer:

- Los elementos de menú personalizado se añaden **después** de los del núcleo,
  Administración del sitio incluida. Un miembro lee Escritorio · Comunidad ·
  Convocatorias · Formación · Reserva de espacios, que es el orden validado; un
  administrador lee Administración del sitio en medio de esa lista.
- La etiqueta de cada elemento se escribe en ese ajuste, así que vive en la base
  de datos y no forma parte del paquete del tema: instalar el tema en otro sitio
  no se lleva la cabecera consigo.

**Un visitante no ve ningún menú.** La cabecera pública del diseño es marca,
idioma, Acceder y Crear cuenta, y ni los elementos de menú personalizado ni los
del núcleo pueden limitarse a usuarios con sesión, así que el tema oculta por CSS
el menú primario entero (y su hamburguesa móvil) mientras no hay sesión.

### Las bandas de la portada son regiones de bloques

Cuatro de las siete bandas de la portada las edita el sitio, no el tema. Tres de
ellas son regiones de bloques del tema, que se rellenan desde **Inicio del sitio
› Modo de edición › Añadir un bloque** y moviendo después el bloque a la región:

| Región | Qué va en ella |
|---|---|
| *Portada: héroe* | Un Bloque HTML: qué es la plataforma, para quién y una sola acción. |
| *Portada: qué es Manas E-Lab* | Un Bloque HTML con las tres frases que mantiene el consorcio. |
| *Portada: este mes y noticias* | El bloque Calendario y el bloque Últimos anuncios, uno al lado del otro desde 1024 px. |

La cuarta es lo que la propia portada de Moodle tenga configurado
(**Administración del sitio › Apariencia › Ajustes de portada**), que el tema
pinta en una banda propia al final de la página. Dejar vacíos *Elementos de la
portada* y *Elementos de la portada cuando se ha iniciado sesión* da la página
del diseño; cualquier elemento que quede activo se ve ahí, no entre las bandas.

Las tres bandas con datos —convocatorias abiertas, espacios de aprendizaje y
vitrina de proyectos— las construye el tema. Convocatorias abiertas lee los campos
personalizados de curso descritos en *Ajustes*; espacios de aprendizaje y vitrina
de proyectos muestran su estado vacío hasta que exista su capa de datos. Los
estados vacíos no llevan botón de acción: el mensaje va solo.
#### Antes de nada, activa el filtro de contenido multiidioma

**Es un requisito, no una preferencia.** Las cuatro bandas de arriba son Bloques
HTML, y la única forma de que un bloque hable cuatro idiomas es el filtro
*Contenido multiidioma* del núcleo, con `<span lang="xx" class="multilang">…</span>`
alrededor de cada versión. Ese filtro viene **desactivado en un Moodle recién
instalado**: se activa en *Administración del sitio › Plugins › Filtros ›
Gestionar filtros*.

Si está desactivado no falla nada ni avisa nadie: el bloque pinta **todas** las
versiones seguidas, así que el titular del héroe de la portada pública se lee
cinco veces del tirón. Es un fallo silencioso y muy visible a la vez.

**Y tiene que aplicarse a cabeceras, no solo a contenido.** En la columna
*Aplicar a* de esa misma página, elige *Contenido y encabezados*. El **título** de
un bloque pasa por `format_string()`, que solo lanza los filtros marcados para
cabeceras, así que con el ajuste por defecto el título del bloque de ayuda del
escritorio saca sus cinco versiones pegadas en una sola línea. Medido en el sitio
de desarrollo, con el filtro activo solo para contenido:
`Need help?Нужна помощь?Жардам керекпи?…`. El **cuerpo** de un bloque pasa por
`format_text()` y se filtra de las dos formas, y por eso las bandas de la portada
salen bien mientras un título no.

Las cadenas del tema (`lang/`) y los elementos de menú personalizados de la
cabecera no dependen de este filtro: tienen su propio mecanismo de idioma.

#### Los dos Bloques HTML, listos para pegar

Pégalos en la **vista de código fuente** del editor (botón `<>`), no en la
visual: TinyMCE reescribe los estilos en línea y se come los `span` de
`multilang`. Deja el **título del bloque vacío** en los dos: la banda ya lleva su
propio encabezado. Los dos usan los tokens del tema (`--manaselab-*`), así que un
cambio del sistema visual les llega también.

**Héroe** — región *Portada: héroe*. La imagen se lee de `pix/hero-image.jpg` del
tema, así que viaja con el código y no hay que subirla; se sustituye el fichero y
la URL se queda igual. Desde la 1.2.0 es un JPEG progresivo de 960 × 540 (16:9,
el formato en que se muestra) y 55 KB; una imagen nueva debería quedarse en esa
medida. El título del héroe es el **`h1`** de la portada: mientras el bloque lo
traiga, el tema retira su `h1` oculto. Un bloque pegado antes de la 1.2.0 lleva
`h2` y hay que cambiarlo a `h1` en la vista de código fuente. Si Moodle no está en la raíz del dominio, prefija
`/login/…` y `/theme/image.php` con el subdirectorio.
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

**Qué es Manas E-Lab** — región *Portada: qué es Manas E-Lab*. Un panel oscuro
sobre el azul institucional con tres columnas. El panel no lleva ningún margen negativo:
el tema retira el marco de tarjeta de esta región y devuelve los 16 px que añade
el cuerpo del bloque, así que el panel cae solo sobre los márgenes laterales de la
banda. Los iconos son clases de Font Awesome, que el tema ya carga: el SVG en
línea no sobrevive al editor.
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

## 🧭 El escritorio

El área personal de la plataforma es el escritorio de Moodle con una disposición
propia: una columna de secciones en el centro y el cajón de bloques a la derecha,
que nace abierto y luego se queda como el lector lo deje.

**Lo que muestra la columna central depende de lo que la cuenta ya tenga.** El tema
lo resuelve solo, a partir de los roles del sitio y de las matriculaciones del
usuario, en este orden:

| La cuenta | Ve |
|---|---|
| Administra el sitio, puede gestionar los espacios reservables (`local/tipbooking:manage` en el sitio), o tiene un rol del arquetipo *gestor* en el sitio | Hoy en el laboratorio (todas las reservas de todos los espacios ese día, con quién las hizo), las actividades que esperan revisión y el panel que abre la gestión de espacios |
| Da clase en un espacio de tipo *proyecto* | Los proyectos que acompaña con cómo va cada uno, el trabajo que la espera y sus propias reservas |
| Está matriculada en un espacio de tipo *proyecto* | Las etapas del proyecto con la que está en curso, la actividad que la espera, sus proyectos y sus espacios de formación |
| Solo está matriculada en espacios de formación | Sus espacios de formación |
| Todavía no tiene nada | Tres rutas para empezar: las convocatorias, los espacios de formación y la comunidad |

La línea de debajo del saludo cambia con cada una de las cinco, y cada sección que
puede quedarse vacía lleva su propio estado vacío con una salida.

**Tipos de espacio.** Qué secciones recibe una cuenta, y en qué tarjeta cae cada
espacio, sale del campo personalizado de curso `spacetype`, cuyas seis opciones lee
el tema por su clave neutra: `call`, `training`, `project`, `mentoring`, `community`
y `event`. Un campo de tipo *Lista* guarda la **posición** de la opción, así que las
opciones nuevas se añaden al **final** de la lista y nunca por el medio: insertar
una desplaza todos los espacios ya clasificados.

**Las reservas.** El escritorio y el cajón leen las reservas de `local_tipbooking`,
sin ningún ajuste: las reservas del lector que aún no han terminado y, para los
gestores, todas las reservas del día. Sin el plugin instalado, las secciones y la
pieza del cajón que muestran reservas simplemente no están.

**Lo que el sitio tiene que configurar una vez.** El escritorio de Moodle trae
cuatro bloques propios (*Vista general de cursos*, *Línea de tiempo*, *Calendario* y
*Elementos accedidos recientemente*), y dos de ellos caen en el centro de la
pantalla, encima de las secciones del tema. En *Administración del sitio →
Apariencia → Escritorio por defecto*:

1. Borrar esos cuatro bloques.
2. Añadir **Próximos eventos** al cajón derecho: es el bloque de calendario del
   núcleo, y el tema lo reestila hasta la lista de fechas del diseño.
3. Añadir un bloque de **Texto** al cajón derecho con el texto de ayuda y contacto,
   y ponerle título. Los dos están más abajo, listos para pegar en la vista de
   código fuente del editor, con sus etiquetas de idioma.
4. Guardar. Quien ya hubiera abierto su escritorio se queda con su propia copia de
   la página: los bloques nuevos le llegan tras *Restablecer la página*.

*Mis mentores*, *Mis reservas* y *Convocatorias abiertas* **no** son bloques que
haya que añadir: los pinta el tema en el cajón con el mismo marco que un bloque
real. Nadie tiene que colocarlos y, a cambio, el lector no puede moverlos,
ocultarlos ni quitarlos.

Título de ese bloque:

```html
<span lang="en" class="multilang">Need help?</span><span lang="ru" class="multilang">Нужна помощь?</span><span lang="ky" class="multilang">Жардам керекпи?</span><span lang="tr" class="multilang">Yardım mı gerekiyor?</span><span lang="es" class="multilang">¿Necesitas ayuda?</span>
```

Contenido de ese bloque:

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

Las dos clases del primer párrafo son la letra pequeña atenuada del diseño: la
escala de tamaños del tema y el gris atenuado de Bootstrap, que el tema retiñe.
La raya bajo el título la pinta el tema en todos los bloques del cajón, así que el
HTML que se pega no la trae. El bloque se lee en cinco idiomas: quien navegue en
catalán ve el inglés, porque el filtro multiidioma cae en la primera versión del
grupo.

**Lo que todavía no está.** Los hitos de la etapa en curso (el vocabulario no está
cerrado), los mensajes del escritorio y la cola de reservas pendientes de
aprobación.

## 🗂️ El espacio de proyecto

*Desde la versión 1.1.0.* Un curso cuyo `spacetype` es `project` abre todas sus
páginas —la del curso y la de cada actividad— con una **cabecera del proyecto**
que pinta el tema. El curso sigue siendo un curso de Moodle con el formato que
tenga; la cabecera solo se pone encima. Ningún otro tipo de curso la lleva.

| Pieza | De dónde sale | Si no hay nada |
|---|---|---|
| Imagen | La imagen de resumen del curso | No se pinta hueco: el nombre ocupa el ancho |
| Nombre | El nombre completo del curso | — |
| Etapa | `projectstage`, como píldora (`state_project_<clave>`) | «Etapa sin definir todavía» |
| Sector | `projectsector`, como etiqueta (`sector_<clave>`) | Sin etiqueta |
| Equipo | Quien tiene en el curso un rol de arquetipo *estudiante*; hasta ocho, y un enlace a *Participantes* si hay más | «Nadie se ha unido todavía al equipo.» |
| Mentores | Quien tiene un rol de arquetipo *profesor* o *profesor sin permiso de edición*; hasta tres, con enlace de correo si quien lee puede ver la dirección | «Todavía no hay mentor asignado…» |
| Tu progreso | El porcentaje de finalización del curso del lector | Sin bloque si el curso no rastrea finalización |
| Tu próximo paso | La primera actividad con finalización que el lector no ha completado | «Ahora mismo no tienes nada pendiente.» |
| Editar mi proyecto | Botón al formulario de `local_manaselabproject` (`/local/manaselabproject/edit.php?courseid=<id>`), *desde la 1.2.0* | Sin botón |

**Quién ve qué.** Etapa, sector y mentores los ve cualquiera que pueda abrir el
curso. El equipo solo se lista a quien tiene `moodle/course:viewparticipants`,
la misma puerta que la página de participantes. El progreso y el próximo paso
solo aparecen a quien el curso incluye en sus informes de finalización
(`moodle/course:isincompletionreports`, es decir, al equipo): un mentor o un
administrador no los ve. La página de matriculación de un proyecto
(`enrol/index.php`) también usa la disposición `incourse`, así que quien todavía
no es miembro ve ahí la cabecera, sin equipo y sin progreso: la misma
información que la vitrina de la portada, más los mentores, que Moodle ya muestra
como contactos del curso.

**El botón «Editar mi proyecto».** Solo lo ve quien tiene
`local/manaselabproject:editproject` en el curso, que el sitio da al rol de líder
del proyecto (y al gestor). Si `local_manaselabproject` no está instalado, o su
capacidad no existe, no hay botón y la cabecera no cambia. Va en la cabecera y no
en el contenido del curso porque la copia de la plantilla no reescribe los
enlaces a plugins locales, y en móvil el menú del curso queda escondido.

**Etapas y sectores que el tema no conoce.** Una opción añadida a `projectstage`
o a `projectsector` que no esté en `classes/models/project.php` se trata como si
no hubiera valor, igual que en la portada y en el escritorio: nunca se pinta
`[[sector_…]]`.

**Lo que el sitio tiene que configurar.** Nada nuevo: los campos de curso de
*Ajustes › Portada*, la imagen del curso, la finalización del curso activada para
el progreso y el próximo paso, y los roles con sus arquetipos.

## 🧰 Reserva de equipos

El catálogo del Manas Makers Lab es la actividad *Reserva* de `mod_booking` con
`local_wunderbyte_table`. **El tema solo lo reestila con CSS** y, desde la 1.2.0,
da un nombre accesible a su buscador con un atributo `aria-label`: no sobrescribe
ni una plantilla de esos plugins y no cambia ningún comportamiento. Los dos pueden
no estar instalados y el tema sigue funcionando.

Lo que pinta el tema: las pestañas exteriores e interiores del catálogo, el panel
de filtros, la búsqueda, el orden, el formulario de descarga y la paginación de la
tabla, las filas de opción, el estado de disponibilidad, el botón de reserva en
cada uno de sus estados, el estado vacío de la tabla, la ficha del equipo
(título, descripción, tarjeta de información) y la atribución del fabricante al
pie del catálogo.

**El catálogo es un mosaico de tarjetas, y eso también es CSS.** La vista de
tarjetas del plugin necesita la versión de pago, así que lo que el sitio pinta es
la lista: una fila ancha por máquina. El tema convierte esa lista en el diseño
validado: tres columnas a 1200 px y una a 390 px, cada fila plegada en una tarjeta
vertical con una banda de color que lleva el tipo de máquina, los metadatos como
píldoras, la descripción debajo y el botón de reserva en un pie alineado abajo en
todas las tarjetas. Se hace con `grid`, `order` y pseudo-elementos: no se
sobrescribe ninguna plantilla del plugin. El precio es que esas reglas siguen el
**orden y los nombres de columna** que emite el plugin, así que una actualización
suya puede descolocar la tarjeta (sigue siendo una lista legible; deja de
parecerse al diseño).

### Tipo de equipo: un campo personalizado y tres pasos

Cada máquina es una opción de reserva, y su tipo (impresora 3D, impresora UV,
máquina de marcado, marcado láser, cortadora láser CNC, ordenador, puesto) es un
**campo personalizado de la opción de reserva**, no del curso. El tipo es la banda
de color de la parte superior de la tarjeta: su tono, su icono de marca de agua y
la píldora blanca con el nombre del tipo. Ese nombre se imprime siempre como texto
en la píldora, así que el tipo nunca depende solo del color — y por eso el paso 2
no es opcional.

1. Crear el campo en **Administración del sitio › Plugins › Módulos de actividad ›
   Reservas › Campos personalizados**: una categoría, un campo de tipo *Lista* con
   nombre corto `equiptype` y una opción por tipo de máquina.
2. En la actividad de reservas, añadirlo a **los dos** ajustes de campos
   personalizados del formulario: el de *opciones de filtro*, que registra el campo
   como atributo de datos de la tarjeta y construye el filtro por tipo, **y** el de
   *campos que se muestran*, que es lo que pone el valor en la fila. Ninguno es
   opcional, y fallan de forma distinta: con solo el primero no se escribe nunca
   `data-equiptype` y la banda de color no aparece; con solo el segundo se imprime
   el nombre pero nada lo colorea. Los dos están en el formulario de la actividad,
   no en los ajustes del sitio.
3. **Purgar cachés.** El plugin cachea la lista de campos personalizados y no la
   invalida al crear o renombrar uno, así que el formulario de la actividad no
   ofrecerá un campo recién creado hasta la purga.

Un campo de tipo *Lista* guarda la **posición** de la opción elegida, no su texto.
Una máquina importada desde una hoja de cálculo se queda con el texto, y entonces
para la plataforma no tiene tipo: ni banda, ni nombre, y falta en el filtro. Hay
que abrir cada máquina importada una vez y elegir su tipo en el formulario.

El botón **Reservar** de la tarjeta no necesita ajuste: el plugin añade `booknow`
él mismo a los campos de la lista, y por eso no está entre las opciones de ese
formulario.

El nombre corto es el único parámetro: está en la primera línea de
`scss/manaselab/_booking.scss` (`$manaselab-equipment-field`), y los siete tipos
son el mapa que va justo debajo. Renombrar el campo, añadir un tipo de máquina o
cambiar un tono es editar una línea ahí. Las **etiquetas de las opciones del campo
son las claves de ese mapa**, así que si se renombra una etiqueta hay que
actualizar el mapa.

### Dos ajustes del sitio y una cadena

- **El título de una máquina tiene que abrir en la misma pestaña.**
  *Administración del sitio › Plugins › Módulos de actividad › Reservas ›
  Comportamiento al pulsar en el título de una opción de reserva* → *Abrir en la
  misma ventana*. Por defecto abre una pestaña nueva sin avisar, que en un móvil
  parece que se ha perdido el catálogo.
- **El aviso de la cuenta que no puede reservar.** Al retirar *Reservar opciones*
  (`mod/booking:choose`) al rol de estudiante en la actividad, el plugin sustituye
  el botón por su propio mensaje, *No right to book*, con el mismo aviso verde que
  usa para *Reservado*: el tema no puede distinguirlos por CSS, así que es la
  redacción la que tiene que hacer el trabajo. Escribir quién puede reservar y
  dónde pedir acceso en **Administración del sitio › Idioma › Personalización de
  idioma**, componente `mod_booking`, cadenas
  `bocondcapbookingchoosenotavailable` (en el catálogo) y
  `bocondcapbookingchoosefullnotavailable` (en la ficha del equipo). Las dos se
  imprimen como HTML, así que un enlace `mailto:` a la dirección institucional
  funciona.

### Lo que la versión libre no puede hacer, y qué se configura en su lugar

| Lo que se quería | Cómo se resuelve aquí |
|---|---|
| Una fotografía de la máquina en el catálogo | No es posible en la vista de lista de la versión libre. La imagen de la opción **sí** se ve en la ficha, dentro de la descripción. La tarjeta abre con una banda de color en su lugar. |
| Las palabras *Completo* / *Quedan pocas plazas*, o *1 unidad disponible* | Ajuste de pago. La versión libre imprime la fracción `reservadas/total`, que dice lo mismo con palabras; el tema añade el icono de estado por clase. El tema nunca escribe ese texto en CSS: una cadena en una hoja de estilos no se traduce. |
| *Tiempo máximo de reserva* y *Requiere formación* en la tarjeta | No son campos nativos. Dos campos personalizados más de la opción, creados y mostrados como `equiptype`, salen solos en la tarjeta, con su icono. Salen como texto, no como píldoras: el tema enumera las columnas que convierte en píldora, así que un campo nuevo es una clase más en esa lista de `scss/manaselab/_booking.scss`. |
| Un icono por tipo de equipo en la **ficha** | El tema pinta icono y tono en el catálogo, donde el tipo va escrito en la fila. En la ficha el tipo es texto plano sin marca propia, así que ahí todos los tipos comparten un icono neutro. |
| *Mis reservas* en otra página del sitio | La pestaña de la actividad, enlazada directamente: `/mod/booking/view.php?id=<cmid>&whichview=mybooking`. Los códigos cortos del plugin necesitan la versión de pago. |
| Ocultar el logotipo del fabricante | Ajuste de pago, y se queda visible a propósito: es la atribución del software libre sobre el que corre la plataforma. El tema solo le da aire y un tono discreto. |
| Que reserve cualquiera, con aprobación previa | Puede reservar cualquier usuario identificado: `enrol_autoenrol` lo matricula en el curso al abrirlo y el rol de estudiante conserva *Reservar opciones* (`mod/booking:choose`). Todas las opciones tienen *Reservar siempre solo tras confirmación* (`waitforconfirmation`), así que la reserva queda pendiente hasta que la confirma en *Gestionar respuestas* quien tiene `mod/booking:bookforothers` en la actividad (Gestor del sitio, Formador del curso) o `mod/booking:alwayscanapprove` (admin), mediante `bookingextension_confirmation_trainer`. |

## 🗑️ Desinstalación

Seleccionar otro tema en el selector y desinstalar el plugin desde
**Administración del sitio › Plugins › Vista general de plugins**. El tema no
guarda datos propios, así que no deja nada detrás; los archivos subidos a sus
ajustes se borran con el plugin.

## 🛠️ Desarrollo

- La hoja de estilos la compila Moodle en ejecución, no se construye con Grunt.
  Editar `scss/` exige purgar cachés, o poner `$CFG->themedesignermode = 1`
  mientras se trabaja.
- `scss/pre.scss` se compila **antes** del preajuste de Boost (ahí se
  sobrescriben las variables de Bootstrap) y `scss/post.scss` **después**.
- Las seis carpetas de idioma están traducidas. `ru`, `ky` y `tr` son
  borradores de traducción pendientes de validar por un revisor nativo. Ninguna
  cadena visible se escribe nunca en una plantilla.
- **El tema no toca la navegación primaria en PHP.** No registra ningún callback
  de `primary_extend` y deja `$THEME->removedprimarynavitems` vacío, así que no
  añade ni oculta ningún nodo. Los cuatro elementos de la plataforma son
  elementos de menú personalizado del sitio (ver arriba) y qué elementos del
  núcleo aparecen (Inicio del sitio, Escritorio, Mis cursos) es decisión del
  administrador, en *Administración del sitio → Apariencia → Navegación*. La única
  excepción es visual y por sesión, no por nodo: `_navbar.scss` oculta el menú
  primario entero y su hamburguesa móvil para visitantes (`.notloggedin`), porque
  la cabecera pública del diseño no lleva menú. El único
  hook que conserva el tema es `before_http_headers`, que pone las pantallas de
  aviso del flujo de acceso en la disposición de acceso, llena el cajón del
  escritorio y pide el módulo `theme_manaselab/a11y` donde hace falta.
- **La disposición `mydashboard` no es solo el escritorio.** El núcleo también la
  usa en `message/index.php`. `layout/dashboard.php` pinta el escritorio solo si
  `manaselab::is_dashboard()` (disposición `mydashboard` y tipo de página
  `my-index`); cualquier otra página de esa disposición recibe la disposición
  `drawers` de Boost tal cual, sin leer datos del escritorio. El hook que llena el
  cajón y el `main` propio del renderer siguen la misma regla.
- **En móvil nada flota sobre el contenido.** Por debajo de 768 px, `_a11y.scss`
  saca del nivel fijo los botones de los cajones (índice del curso y bloques) y los
  deja en una fila propia al principio del contenido, y oculta el botón «?» del
  pie, cuyo contenido Boost ya pinta en la página en pantallas estrechas. Se
  descartaron llevar los botones a la barra superior (habría que sobrescribir la
  plantilla de la barra de Boost) y reservar un margen lateral de 56 px (112 de
  los 375 px de un móvil en todas las páginas). El precio: los botones no siguen
  el desplazamiento; para abrir un cajón hay que volver arriba.
- **Objetivos táctiles de controles ajenos.** `_a11y.scss` da 44 px de alto
  mínimo a iconos de la barra, menú de usuario, botones de enlace, finalización
  manual, «Colapsar todo», enlaces del pie del núcleo y «Mostrar fechas» de
  Reservas. Miga de pan y títulos de sección conservan su tamaño y reciben un área
  táctil transparente de 44 px (`::after`). Los chevrones del índice y los iconos
  de ayuda de los formularios están pegados a su vecino y se quedan en 24 px, el
  mínimo de WCAG 2.5.8; el interruptor de edición mide 44 × 24.
- **Atributos de accesibilidad en marcado ajeno: `amd/src/a11y.js`.** El hook
  `before_http_headers` lo carga en el registro (`login-signup`: `type`,
  `inputmode` y `autocomplete` de cada campo, y la política de contraseña unida al
  campo con `aria-describedby`) y en las páginas de `mod_booking` (nombre
  accesible del buscador de `local_wunderbyte_table`). Solo añade atributos: no
  sobrescribe plantillas ni cambia valores. Tras editar `amd/src/` hay que
  compilar: `npx grunt amd --root=public/theme/manaselab`.
- **El renderer quita dos cosas del núcleo.** `render_login_signup_form()` pinta el
  formulario de registro sin el `h1` «Nueva cuenta» (la disposición ya lleva el
  suyo) y `theme_switch_links()` devuelve vacío, así que en Android el pie no
  ofrece «Cambiar al tema estándar».
- **Fuentes recortadas a los pesos que se usan.** Montserrat va de 600 a 800 y Open
  Sans de 400 a 700 (variables, `font-display: swap`). Un peso fuera del rango se
  pinta con el extremo más cercano. Ampliarlo es volver a recortar los ficheros a
  partir de los originales con `fontTools` (`python -m fontTools.varLib.instancer
  original.woff2 wght=400:800 -o fonts/…`), no tocar las declaraciones.
- **Las imágenes de las tarjetas son las del curso, a tamaño original.** Las
  únicas versiones reducidas que sirve el núcleo son `thumb` (90 × 90) y
  `bigthumb` (250 × 250) sobre lienzo cuadrado, que en una tarjeta de 343–400 px
  salen borrosas y con bandas. El peso es contenido: subir imágenes de 800 px de
  ancho y como mucho 60 KB.
- **El tema lleva capa de datos, en `classes/models/`.** Un tema con lógica de
  dominio es atípico en Moodle y quien herede este no la esperará ahí. Es un
  cambio consciente: la alternativa era un cuarto plugin que transferir en 2027.
  `models\course_fields` resuelve por nombre corto los campos personalizados de
  curso de la plataforma y los cachea por petición; `models\call` lee las
  convocatorias. Nada más consulta datos: las disposiciones componen, los
  renderables reciben modelos y las plantillas pintan. Un campo personalizado de
  tipo selección guarda la **posición** de la opción dentro del campo, no la
  opción, y por eso toda comparación pasa por
  `course_fields::get_option_value()` en lugar de comparar cadenas. La etapa y el
  sector, además, pasan siempre por `project::stage_of()` y `project::sector_of()`,
  que descartan una clave que el vocabulario del tema no conoce.
- **La cabecera extiende el renderer de Boost.** `theme_manaselab\output\core_renderer`
  extiende `theme_boost\output\core_renderer`, no `\core_renderer`, para que los
  cinco métodos que sobrescribe Boost sigan funcionando. Añade el botón «Crear
  cuenta» mediante `navbar_plugin_output()`.
- **El selector de idioma de la barra es del tema.** El núcleo solo lo exporta
  para anónimos y, en cuanto hay sesión, lo mete dentro del menú de usuario; la
  plataforma lo quiere en la barra en los dos casos y con la forma del diseño
  validado: un globo terráqueo con el idioma que se está leyendo y una fila por
  idioma con su nombre y su código. Así que `navbar_plugin_output()` pinta
  `theme_manaselab\output\components\language_menu` para todo el mundo, y
  `templates/theme_boost/language_menu.mustache` vacía la copia del núcleo para
  que en la barra haya un selector y solo uno. Qué idiomas ofrece, y si hay
  selector siquiera, lo sigue respondiendo `\core\output\language_menu`: en un
  sitio con una sola traducción, o con el selector desactivado, no se pinta nada.
  La cabecera de acceso usa el mismo componente. En la barra, el selector abre el
  grupo de la derecha, delante del interruptor de *Modo edición*: el renderer lo
  pinta por delante de la campana y del globo de mensajes, que el núcleo mete en
  el mismo hueco, y un `order: -1` lo adelanta al interruptor, que Boost pinta
  antes del hueco.
- **La entrada de idioma del menú de usuario se deja como está.** Quien tiene
  sesión ve el idioma en la barra y dentro del menú de usuario. El núcleo monta
  ese submenú con un `uniqid()`, así que ocultarlo obligaría a un selector que
  depende de la posición del elemento en la lista; una entrada duplicada en un
  desplegable sale más barata que una regla que se rompe el día que el núcleo
  reordena ese menú.
- **La cabecera del proyecto se engancha en `full_header()`.**
  `core_renderer::full_header()` devuelve la cabecera de página del núcleo seguida
  de `theme_manaselab\output\components\project_header`, solo en las disposiciones
  `course` e `incourse` de un curso proyecto. Así queda debajo de la miga de pan y
  encima de la navegación secundaria en la página del curso y en todas las de
  actividad, sin sobrescribir ninguna plantilla del núcleo ni de Boost. Se descartó
  `main_content()` porque en una actividad la cabecera caería entre la cabecera de
  la actividad y su contenido, y un formato de curso propio, porque obligaría a
  cambiar el formato de cada proyecto (decisión de [C] §06). Para que el nombre
  no se lea dos veces, cuando el título de la página es el nombre del curso
  `core_renderer::context_header()` devuelve vacío y el `h1` lo lleva la cabecera
  del proyecto; en cualquier otra página el núcleo conserva su `h1` y el nombre de
  la cabecera es un párrafo. Los estilos están en `scss/manaselab/_project.scss`.
- **El pie institucional lo pinta un método del renderer.**
  `core_renderer::standard_after_main_region_html()` llama al padre y añade el
  pie, que Boost pinta debajo de `#page` en las disposiciones drawers, columns1 y
  columns2: todas las páginas de navegación. La alternativa, sobrescribir
  `theme_boost/footer.mustache`, obligaría a fusionar un parcial de Boost en cada
  actualización. Las páginas incrustada, segura y de mantenimiento no pintan ese
  hueco y se quedan a propósito sin pie; la disposición de acceso lo incluye ella
  misma.
- **El pie es una sección con nombre, no un elemento `footer`.** La disposición
  drawers de Boost ya pinta un punto de referencia `contentinfo`, el pie
  emergente, y un segundo sería un duplicado.
- **Cuál de los dos pies se usa depende de la página, no de la sesión.**
  `pagelayout === 'frontpage'` recibe el completo; todo lo demás, incluidas las
  pantallas de acceso, recibe el compacto. Los dos llevan el bloque de
  financiación entero: el descargo es obligatorio en todas las páginas, así que el
  compacto no lo acorta.
- **Los dos textos del organismo financiador se quedan en inglés en todos los
  ficheros de idioma.** La agencia solo publica la redacción inglesa y traducirla
  no le corresponde al tema. El resto del pie sigue el idioma de quien lee.
- **La disposición de acceso sustituye la pantalla dividida de Boost.**
  `layout/login.php` pinta `theme_manaselab/login`: cabecera fina, formulario del
  núcleo, panel de contexto y pie institucional, en una sola columna. El panel
  decorativo de Boost y sus cifras comerciales simplemente no se pintan; no se
  sobrescribe ninguna de sus plantillas. `login/confirm.php` va con la disposición
  heredada y se reestila solo con CSS.
- **El panel de contexto se elige por tipo de página.** `login-index`,
  `login-signup` y `login-forgot_password` tienen cada uno su texto y su acción;
  cualquier otra página de esta disposición (segundo factor, verificación de edad)
  se queda solo con el formulario. En la página de acceso la acción desaparece si
  el registro está cerrado, y la explicación de la plataforma se mantiene.
- **El selector de idioma que el núcleo pinta dentro del formulario se oculta por
  CSS.** La cabecera de la disposición lleva otro en las cinco pantallas; se
  conserva el que está en todas.
- **La disposición de portada es una copia corta de la de cajones de Boost.**
  `layout/frontpage.php` pinta `theme_manaselab/frontpage`, que **incluye** los
  parciales de Boost de la cabecera del documento, la barra de navegación, el
  cajón de bloques y el pie emergente en lugar de copiarlos, y deja fuera el
  cajón del índice de curso: la portada es el curso del sitio, donde
  `core_course_drawer()` siempre devuelve vacío. Una actualización de Boost que
  cambie el armazón de esa disposición no llega a esta página: es la deuda que
  arrastran las disposiciones propias.
- **La cabecera de página del núcleo se pinta solo para quien puede editar.**
  `output.full_header` lleva el nombre del sitio, el mensaje de bienvenida y el
  menú de ajustes de la portada, y el diseño validado abre la página con el
  héroe. Así que el tema la pinta —y con ella la navegación secundaria— solo
  cuando `$PAGE->user_allowed_editing()` es cierto, que conserva la entrada a
  esos ajustes sin dejar un titular suelto en la página pública. Lo que la
  portada de Moodle tenga configurado se pinta siempre, para todo el mundo.
- **Las bandas son una sección con nombre, no el punto de referencia `main`.**
  `output.main_content` trae consigo un `role="main"` del núcleo, y una página
  lleva un solo `main`, así que la pila de bandas es un `section` con un `h1`
  oculto a la vista y el punto de referencia principal se queda en la zona que
  contiene el contenido de la portada de Moodle.
- **El tema declara tres regiones de bloques.** `manaselab-hero`,
  `manaselab-about` y `manaselab-news` se declaran en la disposición de portada y
  se nombran con las cadenas `region-manaselab-*`. Un tema que sustituya a este
  tiene que conservar esos nombres o los bloques colocados en ellas quedan
  huérfanos.
- **Un `!important` en `scss/manaselab/_navbar.scss`.** La marca de Boost lleva la
  utilidad `d-none` por debajo de 768 px, cuyo `display: none` es `!important`,
  así que mostrar el logotipo en pantalla estrecha no se puede hacer sin él. Va
  marcado con un comentario.
- **Se sobrescribe una plantilla del núcleo: `core_calendar/upcoming_mini`.** El
  diseño validado pone una caja de fecha —mes sobre día— donde el núcleo pone el
  icono de la actividad, y el núcleo pinta la fecha del evento como una sola
  cadena, así que el CSS no puede partirla. La copia de `templates/core_calendar/`
  cambia ese único elemento y nada más, y la caja es decorativa: la fecha completa
  se sigue leyendo bajo el título. Una actualización de Moodle que toque esa
  plantilla hay que fusionarla en esta copia. Todo lo demás de los dos bloques
  nativos de la banda de portada es CSS, en `scss/manaselab/_blocks.scss`.
- **`scss/manaselab/_booking.scss` estila las tripas de dos plugins de terceros, y
  eso es la deuda del reestilado de reservas.** Todos sus selectores son de
  `mod_booking` o de `local_wunderbyte_table` —nombres de clase, identificadores y
  atributos `data-` de sus plantillas—, así que una actualización de cualquiera de
  los dos puede dejar una regla apuntando a nada. Falla en silencio y solo
  visualmente: la página sigue funcionando, simplemente deja de parecerse a la
  plataforma. El mosaico del catálogo es la parte más profunda de esa deuda: no
  decora el marcado, lo **recompone** (`grid` en el contenedor de filas, `order` en
  las celdas, la banda de color como pseudo-elemento), así que depende del orden y
  de los nombres de columna que emite el plugin, no solo de sus clases. El fichero está acotado a `.path-mod-booking`, así que no toca nada
  fuera de esas páginas, no usa ningún `!important` y no cambia ningún
  comportamiento: quien herede este tema puede borrarlo y no pierde más que el
  aspecto. Tres reglas existen para deshacer una regla del plugin, no para añadir
  nada: el panel de filtros de la tabla se quedaba como una columna estrecha de
  rejilla por debajo de 768 px (la regla móvil del propio plugin pierde por
  especificidad contra su regla de escritorio), su buscador pedía
  `calc(100vw - 100px)` y sus botones de filtro dibujaban un foco de 2 px donde
  esta plataforma exige 3 px.

```bash
# Tests unitarios
vendor/bin/phpunit --filter theme_manaselab

# Tests de aceptación
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Licencia

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat y Open Sans se distribuyen bajo la SIL Open Font License 1.1.
