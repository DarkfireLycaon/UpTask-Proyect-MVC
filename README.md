# UpTask — Gestión de proyectos y tareas (PHP MVC)

Aplicación web para crear proyectos y gestionar sus tareas, construida con **PHP 8 y una arquitectura MVC propia** (sin framework), MySQL, Sass y JavaScript vanilla con peticiones `fetch` a una API interna en JSON.

Cada usuario registrado confirma su cuenta por correo, inicia sesión y accede a un panel privado donde crea proyectos —identificados por una URL única— y dentro de cada proyecto añade, edita, completa y elimina tareas sin recargar la página.

## Características

- **Autenticación completa**: registro, confirmación de cuenta mediante token enviado por correo (PHPMailer), inicio/cierre de sesión y recuperación de contraseña con token.
- **Contraseñas seguras**: hash con `password_hash()` (bcrypt) y verificación con `password_verify()`.
- **Proyectos por usuario**: listado de proyectos propios, creación con URL única (`md5(uniqid())`) y control de propiedad: solo el dueño puede ver un proyecto y operar sobre sus tareas.
- **Tareas vía API JSON + `fetch`**: crear, editar, cambiar estado (pendiente/completada) y eliminar tareas desde un modal, con confirmación de borrado mediante SweetAlert2.
- **Filtros de tareas**: todas, completadas o pendientes, con los filtros deshabilitados cuando no hay tareas en ese estado.
- **Perfil de usuario**: edición de nombre y correo (con validación de correo duplicado) y cambio de contraseña verificando la actual.
- **Diseño responsive** con Sass modular (auth, dashboard, componentes) y **modo oscuro** automático según `prefers-color-scheme`.
- **Validaciones** en los modelos (correo válido, contraseña mínima de 6 caracteres, campos obligatorios) con alertas de error/éxito en las vistas.

## Stack tecnológico

| Área | Tecnología |
|---|---|
| Backend | PHP 8, MVC propio (`Router.php`), sesiones PHP |
| Base de datos | MySQL (MySQLi) con patrón Active Record propio |
| Correo | PHPMailer 6.9 (SMTP) |
| Frontend | HTML, JavaScript vanilla (`fetch`), SweetAlert2 (CDN) |
| Estilos | Sass (Dart Sass) compilado con Gulp 5 |
| Herramientas | Composer (autoload PSR-4), npm, Gulp (Sass + Terser) |

## Arquitectura y estructura

El proyecto sigue el patrón **Modelo-Vista-Controlador** con un enrutador propio que mapea rutas GET/POST a métodos estáticos de los controladores y renderiza vistas dentro de un layout común. Los modelos extienden una clase `ActiveRecord` que centraliza el acceso a datos (`guardar`, `all`, `find`, `where`, `belongsTo`, `eliminar`, etc.).

```text
UpTask-Proyect-MVC/
├── Router.php              # Enrutador MVC propio (GET/POST + render de vistas)
├── Classes/
│   └── Email.php           # Correos de confirmación y recuperación (PHPMailer)
├── controllers/
│   ├── LoginController.php     # Login, registro, confirmación, recuperación
│   ├── DashboardController.php # Proyectos, perfil y cambio de contraseña
│   └── TareaController.php     # API JSON de tareas
├── models/
│   ├── ActiveRecord.php    # Base de acceso a datos
│   ├── Usuario.php         # Tabla usuarios + validaciones y hash
│   ├── Proyecto.php        # Tabla proyectos
│   └── Tarea.php           # Tabla tareas
├── includes/
│   ├── app.php             # Bootstrap: funciones, BD y autoload
│   ├── database.php        # Conexión MySQLi desde variables de entorno
│   └── funciones.php       # Helpers: s(), isAuth(), debuguear()
├── views/
│   ├── layout.php
│   ├── auth/               # login, crear, confirmar, olvide, restablecer, mensaje
│   ├── dashboard/          # index, crear-proyecto, proyecto, perfil, cambiar-password
│   └── templates/          # sidebar, barra, alertas, nombreSitio
├── src/
│   ├── js/                 # app.js (menú móvil), tareas.js (API de tareas)
│   └── scss/               # base, auth, dashboard, componentes, dark
├── public/                 # Raíz web; Gulp genera build/css y build/js
├── composer.json
├── package.json
└── gulpfile.js
```

### Modelo de datos

El repositorio no incluye un archivo `.sql`; las tablas se infieren de los modelos:

| Tabla | Columnas |
|---|---|
| `usuarios` | `id`, `nombre`, `email`, `password`, `token`, `confirmado` |
| `proyectos` | `id`, `proyecto`, `url`, `propietarioId` (FK a `usuarios`) |
| `tareas` | `id`, `nombre`, `estado` (0 = pendiente, 1 = completada), `proyectoId` (FK a `proyectos`) |

## Requisitos

- PHP 8.x con extensión MySQLi
- MySQL 8 (o MariaDB compatible)
- Composer
- Node.js y npm (solo para compilar Sass/JS con Gulp)
- Una cuenta SMTP para el envío de correos de confirmación y recuperación

## Instalación y ejecución local

```bash
git clone https://github.com/DarkfireLycaon/UpTask-Proyect-MVC.git
cd UpTask-Proyect-MVC

# Dependencias PHP (PHPMailer + autoload PSR-4)
composer install

# Dependencias de frontend y compilación de assets (watch de Sass y JS)
npm install
npm run dev
```

1. Crea una base de datos MySQL y las tablas `usuarios`, `proyectos` y `tareas` con las columnas indicadas arriba.
2. Configura las variables de entorno (ver siguiente sección).
3. Levanta el servidor embebido de PHP apuntando a `public/` en el puerto 3000 (el JavaScript de tareas usa `http://localhost:3000` para parte de la API):

```bash
php -S localhost:3000 -t public
```

Y abre <http://localhost:3000>.

> **Nota sobre el estado del repositorio:** la carpeta `public/` está vacía en el repo, es decir, falta el *front controller* (`public/index.php`) que registra las rutas en el `Router` y llama a `comprobarRutas()`. Las rutas de la tabla siguiente son las que utilizan las vistas, los controladores y el JavaScript, y son las que ese archivo debe registrar para que la aplicación arranque. Tampoco se incluye el esquema SQL de la base de datos.

## Configuración

La conexión a la base de datos y la URL de la aplicación se leen de variables de entorno (`$_ENV`). El `.gitignore` contempla un archivo `includes/.env`:

```dotenv
DB_HOST=localhost
DB_USER=tu_usuario
DB_PASS=tu_contraseña
DB_NAME=uptask
APP_URL=http://localhost:3000/
```

Ten en cuenta:

- `APP_URL` debe terminar en `/`, porque los correos construyen los enlaces concatenando `APP_URL . "confirmar?token=..."`.
- El código actual **no carga el `.env`** (no incluye `vlucas/phpdotenv` ni lo requiere en `includes/app.php`), así que las variables deben estar exportadas en el entorno del servidor o hay que añadir un cargador de `.env`.
- Las credenciales SMTP están escritas directamente en `Classes/Email.php`: sustitúyelas por las de tu proveedor (y, recomendable, muévelas a variables de entorno) antes de usar la aplicación. No publiques credenciales reales en el repositorio.

## Rutas principales

| Método | Ruta | Descripción |
|---|---|---|
| GET / POST | `/` | Inicio de sesión |
| GET | `/logout` | Cerrar sesión |
| GET / POST | `/crear` | Crear cuenta |
| GET | `/confirmar?token=...` | Confirmar cuenta desde el correo |
| GET | `/mensaje` | Aviso de cuenta creada |
| GET / POST | `/olvide` | Solicitar recuperación de contraseña |
| GET / POST | `/restablecer?token=...` | Restablecer contraseña |
| GET | `/dashboard` | Listado de proyectos del usuario |
| GET / POST | `/crear-proyecto` | Crear un proyecto |
| GET | `/proyecto?id=<url>` | Detalle del proyecto y sus tareas |
| GET / POST | `/perfil` | Editar perfil |
| GET / POST | `/cambiar-password` | Cambiar contraseña |
| GET | `/api/tareas?id=<url>` | Listar tareas de un proyecto (JSON) |
| POST | `/api/tarea` | Crear tarea (JSON) |
| POST | `/api/tarea/actualizar` | Editar tarea / cambiar estado (JSON) |
| POST | `/api/tarea/eliminar` | Eliminar tarea (JSON) |

## Autor

**Rafael Torretta** — Full Stack Developer

- Portafolio: <https://torretta-portfolio.netlify.app/>
- LinkedIn: <https://www.linkedin.com/in/rafael-torretta/>
- GitHub: <https://github.com/DarkfireLycaon>
