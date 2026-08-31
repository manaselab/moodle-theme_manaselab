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
| URL de la política de privacidad | Enlazada desde la fila legal. Vacía oculta el enlace. |
| URL de la declaración de accesibilidad | Enlazada desde la fila legal. Vacía oculta el enlace. |
| URL de la página de contacto | Enlazada desde la fila legal. Vacía hace que el enlace escriba a la dirección de correo de contacto. |

La columna *Plataforma* reutiliza las cuatro URL de navegación de la cabecera,
así que cada área se configura una sola vez, y añade un enlace de acceso solo
para quien no ha iniciado sesión.

### Navegación

El destino de cada uno de los cuatro elementos de plataforma de la cabecera. Un
elemento con la URL vacía no se muestra, así que la cabecera se puede ir
montando a medida que las áreas de la plataforma entran en servicio.

| Ajuste | A dónde apunta |
|---|---|
| URL de comunidad | El área de comunidad (foros, grupos). |
| URL de convocatorias | El listado de convocatorias. |
| URL de formación | El listado de espacios de formación. |
| URL de reserva de espacios | La actividad de reservas del Manas Makers Lab. |

Se acepta tanto una dirección absoluta como una relativa a la raíz del sitio
(por ejemplo `/mod/booking/view.php?id=12`).

No hay ningún ajuste de color ni de tipografía a propósito: el sistema visual
está cerrado por contraste y un ajuste permitiría romperlo.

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
- **El tema añade elementos, nunca los oculta.** Qué elementos del núcleo
  aparecen (Inicio del sitio, Escritorio, Mis cursos) es decisión del
  administrador, en *Administración del sitio → Apariencia → Navegación*. El tema
  deja a propósito `$THEME->removedprimarynavitems` vacío en lugar de imponer su
  criterio.
- **La navegación vive en el tema.** `db/hooks.php` registra un callback en
  `\core\hook\navigation\primary_extend` que inserta los cuatro elementos de la
  plataforma en el orden exigido. Es atípico que un tema lleve lógica de
  navegación; es la única vía para colocar un elemento *antes* del nodo
  Escritorio del núcleo, porque `$CFG->custommenuitems` siempre añade al final.
  El callback sale inmediatamente si el tema en uso es otro.
- **La cabecera extiende el renderer de Boost.** `theme_manaselab\output\core_renderer`
  extiende `theme_boost\output\core_renderer`, no `\core_renderer`, para que los
  cinco métodos que sobrescribe Boost sigan funcionando. Añade el botón «Crear
  cuenta» mediante `navbar_plugin_output()`.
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
