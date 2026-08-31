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

> **La versión 0.1.0 es el andamiaje instalable.** El tema se instala, se puede
> seleccionar y se ve exactamente igual que Boost. Todo lo que aparece abajo es
> el objetivo y se va añadiendo por fases; este aviso desaparece cuando la lista
> sea cierta.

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

Esta versión todavía no tiene página de ajustes.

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
- Las carpetas de idioma distintas de `en`, `es` y `ca` contienen por ahora el
  texto en inglés como relleno hasta que lleguen las traducciones. Ninguna
  cadena visible se escribe nunca en una plantilla.

```bash
# Tests unitarios
vendor/bin/phpunit --filter theme_manaselab

# Tests de aceptación
vendor/bin/behat --tags @theme_manaselab
```

## 📄 Licencia

[GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html) — 2026 [Tresipunt](https://tresipunt.com) (contacte@tresipunt.com)

Montserrat y Open Sans se distribuyen bajo la SIL Open Font License 1.1.
