<h1 align="center">Tema Manas E-Lab</h1>

<p align="center">
  <img src="https://img.shields.io/badge/version-0.1.0-informational" alt="Versión">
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

> **La versión 0.1.0 está a medio construir.** El sistema visual, las
> tipografías, los componentes base, la cabecera, el pie institucional y la
> disposición de acceso ya están; las disposiciones de portada y escritorio y el
> reestilado de reservas, todavía no. Todo lo que aparece abajo es el objetivo;
> este aviso desaparece cuando la lista sea cierta.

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
  señalado solo por color.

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
4. Seleccionar el tema en **Administración del sitio › Apariencia › Selector de
   temas**.

## 🔧 Ajustes

**Administración del sitio › Apariencia › Ajustes personalizados del tema ›
Manas E-Lab**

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
| URL de reserva de espacios | La actividad de reservas del Manas Makers Lab. |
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
  aviso del flujo de acceso en la disposición de acceso.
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
- **Un `!important` en `scss/manaselab/_navbar.scss`.** La marca de Boost lleva la
  utilidad `d-none` por debajo de 768 px, cuyo `display: none` es `!important`,
  así que mostrar el logotipo en pantalla estrecha no se puede hacer sin él. Va
  marcado con un comentario.

```bash
# Tests unitarios
vendor/bin/phpunit --filter theme_manaselab

# Tests de aceptación
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Licencia

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat y Open Sans se distribuyen bajo la SIL Open Font License 1.1.
