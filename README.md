# NotionApp — Proyecto Final Ingeniería Web II

Aplicación web completa tipo Notion para la gestión de tareas, notas y recordatorios. Desarrollo full-stack con arquitectura MVC, autenticación segura y despliegue en la nube.

---

## Índice

1. [Descripción General](#descripción-general)
2. [Tecnologías](#tecnologías)
3. [Estructura del Proyecto](#estructura-del-proyecto)
4. [Arquitectura MVC](#arquitectura-mvc)
5. [Funcionalidades](#funcionalidades)
6. [Base de Datos](#base-de-datos)
7. [Seguridad](#seguridad)
8. [Instalación Local](#instalación-local)
9. [Despliegue en la Nube](#despliegue-en-la-nube)
10. [Control de Versiones](#control-de-versiones)
11. [Capturas de Pantalla](#capturas-de-pantalla)
12. [Autores](#autores)

---

## Descripción General

NotionApp es una aplicación web que permite a los usuarios organizar su trabajo personal mediante:

- **Tareas:** Crear, editar, eliminar y marcar como completadas. Cada tarea tiene prioridad (alta, media, baja), fecha límite y recordatorio.
- **Notas:** Crear, editar y eliminar notas con selector de color personalizado.
- **Dashboard:** Vista general con estadísticas de tareas, recordatorios próximos y tareas recientes.

El proyecto fue desarrollado como trabajo final de la materia **Ingeniería Web II**, integrando todos los conocimientos adquiridos durante el curso.

---

## Tecnologías

| Capa | Tecnología |
|---|---|
| **Frontend** | HTML5 semántico, CSS3 (Flexbox, Grid, Custom Properties), JavaScript |
| **Backend** | PHP 8 (programación orientada a objetos) |
| **Base de Datos** | MySQL con PDO (PHP Data Objects) |
| **Autenticación** | Sesiones nativas de PHP + password_hash (bcrypt) |
| **Control de Versiones** | Git + GitHub |
| **Despliegue** | InfinityFree / Render |
| **Herramientas** | Visual Studio Code, phpMyAdmin, Chrome DevTools, Lighthouse |

---

## Estructura del Proyecto

```
todo-app/
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php         # Registro, login, logout
│   │   ├── DashboardController.php    # Dashboard con estadísticas
│   │   ├── TaskController.php         # CRUD de tareas
│   │   └── NoteController.php         # CRUD de notas
│   │
│   ├── models/
│   │   ├── User.php                   # Modelo de usuarios
│   │   ├── Task.php                   # Modelo de tareas
│   │   └── Note.php                   # Modelo de notas
│   │
│   └── views/
│       ├── layout.php                 # Layout base HTML5 semántico
│       ├── login.php                  # Vista de inicio de sesión
│       ├── register.php               # Vista de registro
│       ├── dashboard.php              # Vista del dashboard
│       ├── tasks/
│       │   ├── index.php              # Listado de tareas
│       │   ├── create.php             # Formulario crear tarea
│       │   └── edit.php               # Formulario editar tarea
│       └── notes/
│           ├── index.php              # Grid de notas
│           ├── create.php             # Formulario crear nota
│           └── edit.php               # Formulario editar nota
│
├── public/
│   ├── css/
│   │   └── style.css                  # Estilos responsivos (579 líneas)
│   ├── js/
│   │   └── app.js                     # Interacciones del cliente
│   └── index.php                      # Front controller (entrada)
│
├── config/
│   └── database.php                   # Conexión PDO a MySQL
│
├── sql/
│   └── schema.sql                     # Esquema de la base de datos
│
├── router.php                         # Sistema de enrutamiento
├── .gitignore                         # Archivos ignorados por Git
└── README.md                          # Documentación del proyecto
```

---

## Arquitectura MVC

El proyecto sigue el patrón **Modelo-Vista-Controlador**:

```
                  ┌──────────┐
    Petición ───▶ │  Router  │ ───▶ public/index.php
                  └──────────┘
                        │
            ┌───────────┼───────────┐
            ▼           ▼           ▼
      Controller    Controller   Controller
      (Auth)        (Task)       (Note)
            │           │           │
            ▼           ▼           ▼
          Model       Model       Model
      (User.php)   (Task.php)   (Note.php)
            │           │           │
            ▼           ▼           ▼
       ┌─────────────────────────────┐
       │    MySQL Database (PDO)     │
       └─────────────────────────────┘
            │
            ▼
          View (HTML5 + CSS3)
```

### Flujo de una petición

1. El usuario accede a `https://midominio.com/tareas`
2. `public/index.php` inicia la sesión y carga `router.php`
3. El router interpreta la URL y despacha al controlador correspondiente
4. El controlador verifica autenticación, llama al modelo y pasa datos a la vista
5. La vista renderiza el HTML usando `layout.php` como plantilla base

---

## Funcionalidades

### Autenticación

- Registro de nuevos usuarios con validación de email único
- Inicio de sesión con verificación de credenciales
- Cierre de sesión con destrucción de datos de sesión
- Protección de rutas privadas (redirección al login si no hay sesión)

### Tareas

- Crear tareas con título, descripción, prioridad, fecha límite y recordatorio
- Listar todas las tareas del usuario en una tabla
- Editar cualquier campo de una tarea existente
- Eliminar tareas con confirmación
- Cambiar estado con un checkbox (pendiente ↔ completado)
- Filtro visual: tareas completadas aparecen atenuadas

### Notas

- Crear notas con título, contenido y color de fondo
- Visualización en cuadrícula (CSS Grid) tipo tablero
- 7 colores disponibles: amarillo, azul, verde, rosa, morado, naranja, gris
- Editar y eliminar notas existentes
- Ordenadas por fecha de última modificación

### Dashboard

- Tarjetas con contadores: pendientes, en progreso, completadas, total de notas
- Lista de recordatorios próximos (ordenados por fecha)
- Últimas 5 tareas creadas con indicador de prioridad
- Acceso rápido para crear nuevas tareas o notas

### Diseño Responsivo

- Layout adaptable con Flexbox y CSS Grid
- Menú de navegación colapsable en móviles
- Tablas con scroll horizontal en pantallas pequeñas
- Formularios que se reorganizan en una columna en móviles

---

## Base de Datos

El esquema incluye 3 tablas relacionadas:

### Tabla `users`
| Columna | Tipo | Descripción |
|---|---|---|
| id | INT (PK, AUTO_INCREMENT) | Identificador único |
| name | VARCHAR(100) | Nombre del usuario |
| email | VARCHAR(150) UNIQUE | Correo electrónico |
| password | VARCHAR(255) | Contraseña hasheada (bcrypt) |
| created_at | TIMESTAMP | Fecha de registro |

### Tabla `tasks`
| Columna | Tipo | Descripción |
|---|---|---|
| id | INT (PK, AUTO_INCREMENT) | Identificador único |
| user_id | INT (FK → users.id) | Dueño de la tarea |
| title | VARCHAR(200) | Título de la tarea |
| description | TEXT | Descripción detallada |
| status | ENUM(pending, in_progress, completed) | Estado actual |
| priority | ENUM(low, medium, high) | Nivel de prioridad |
| due_date | DATE | Fecha límite |
| reminder_at | DATETIME | Fecha/hora del recordatorio |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Última modificación |

### Tabla `notes`
| Columna | Tipo | Descripción |
|---|---|---|
| id | INT (PK, AUTO_INCREMENT) | Identificador único |
| user_id | INT (FK → users.id) | Dueño de la nota |
| title | VARCHAR(200) | Título de la nota |
| content | TEXT | Contenido |
| color | VARCHAR(7) | Color hexadecimal de fondo |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Última modificación |

Relaciones:
- `tasks.user_id` → `users.id` (ON DELETE CASCADE)
- `notes.user_id` → `users.id` (ON DELETE CASCADE)

---

## Seguridad

El proyecto implementa las siguientes medidas de seguridad:

| Medida | Implementación |
|---|---|
| **Contraseñas seguras** | `password_hash()` con algoritmo bcrypt (PASSWORD_DEFAULT) |
| **Prevención SQL Injection** | Consultas preparadas con PDO (prepared statements) |
| **Prevención XSS** | `htmlspecialchars()` en todas las salidas de datos de usuario |
| **Protección de rutas** | Verificación de `$_SESSION['user_id']` en cada controlador |
| **Validación de formularios** | Validación del lado del servidor y atributos HTML5 (`required`, `minlength`) |
| **Sesiones seguras** | Regeneración implícita al hacer login, destrucción completa al logout |
| **Confirmación de eliminación** | `confirm()` en JavaScript antes de borrar registros |
| **Emulación de preparaciones desactivada** | `PDO::ATTR_EMULATE_PREPARES => false` para usar preparaciones nativas de MySQL |

---

## Instalación Local

### Requisitos previos

- PHP 7.4 o superior
- MySQL 5.7 / MariaDB 10 o superior
- Git

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/softcoder-sebas/todo-app.git
cd todo-app

# 2. Importar la base de datos
mysql -u root -p < sql/schema.sql

# 3. Configurar variables de entorno (opcional)
export DB_HOST=localhost
export DB_NAME=todo_app
export DB_USER=root
export DB_PASS=tu_password

# 4. Iniciar el servidor de desarrollo
php -S localhost:8000 -t public/

# 5. Abrir en el navegador
# http://localhost:8000
```

### Configuración alternativa sin variables de entorno

Editar `config/database.php` y cambiar los valores por defecto:

```php
$host = 'localhost';
$db   = 'todo_app';
$user = 'root';
$pass = 'tu_password';
```

---

## Despliegue en la Nube

La aplicación puede desplegarse en servicios gratuitos con soporte PHP + MySQL:

### Opción 1: InfinityFree (recomendado)

1. Crear cuenta en [InfinityFree](https://infinityfree.com)
2. Crear un nuevo hosting
3. Subir los archivos por FTP o usando el File Manager
4. Crear la base de datos MySQL desde el panel de control
5. Importar `sql/schema.sql` desde phpMyAdmin
6. Actualizar `config/database.php` con las credenciales de InfinityFree
7. El dominio será `tuaplicacion.epizy.com` o similar

### Opción 2: Render + PlanetScale

1. Crear cuenta en [Render](https://render.com) (Web Service)
2. Crear base de datos gratuita en [PlanetScale](https://planetscale.com)
3. Conectar el repositorio de GitHub para despliegue automático
4. Configurar variables de entorno en el dashboard de Render

---

## Control de Versiones

El proyecto utiliza **Git** con **GitHub** para el control de versiones.

### Historial de commits

El desarrollo se realizó de forma incremental con commits atómicos:

```
docs: agregar autores Sebastian Revelo y Jose Perez
docs: README con documentación del proyecto
feat: JS para interacción cliente y auto-dismiss de mensajes
feat: CSS con diseño Notion, Flexbox, responsive, colores y notas grid
feat: vista formulario editar nota con selector de color
feat: vista formulario crear nota con selector de color
feat: vista listado de notas tipo grid con colores
feat: vista formulario editar tarea
feat: vista formulario crear tarea
feat: vista listado de tareas con tabla y toggle completado
feat: vista dashboard con stats, recordatorios y tareas recientes
feat: vista de registro
feat: vista de login
feat: layout base con HTML5 semántico y navegación
feat: DashboardController con resumen de tareas, notas y recordatorios
feat: NoteController con CRUD completo
feat: TaskController con CRUD completo + toggle status
feat: AuthController con register, login, logout y validaciones
feat: modelo Note con CRUD y contador
feat: modelo Task con CRUD, toggleStatus, contadores y recordatorios
feat: modelo User con findByEmail, findById, create
feat: router y front controller con rutas para auth, tasks y notes
feat: conexión MySQL con PDO usando variables de entorno
feat: agregar schema SQL con tablas users, tasks, notes
chore: inicializar repo con .gitignore
```

**Repositorio:** [github.com/softcoder-sebas/todo-app](https://github.com/softcoder-sebas/todo-app)

---

## Capturas de Pantalla

> *Insertar aquí las capturas requeridas por la guía de laboratorio:*
>
> - [ ] Estructura semántica HTML5 en el navegador
> - [ ] Diseño responsivo en PC y móvil (Chrome DevTools)
> - [ ] Formulario de login y dashboard tras inicio de sesión
> - [ ] Conexión a base de datos y registros en phpMyAdmin
> - [ ] CRUD de tareas con tabla y botones Editar/Eliminar
> - [ ] Reporte de Lighthouse con puntuaciones
> - [ ] Repositorio en GitHub con README y commits
> - [ ] Sitio desplegado en la nube

---

## Autores

- **Sebastián Revelo**
- **José Pérez**

**Materia:** Ingeniería Web II  
**Universidad:** [Nombre de la universidad]  
**Docente:** Ing. John Hernández  
**Fecha:** Junio 2025
