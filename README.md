# ORDO — Sistema de Productividad Personal

> **"Tu espacio para ordenar todo."**

Aplicación web full-stack tipo Notion / Linear / Life OS que reúne tareas, proyectos, notas, hábitos, metas, finanzas y recordatorios en un dashboard configurable con widgets arrastrables. Desarrollada en PHP + MySQL con arquitectura MVC.

![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)
![Commits](https://img.shields.io/badge/commits-90+-blue)

---

## ⚡ Quick Start

### 💻 Local

```bash
git clone https://github.com/softcoder-sebas/ORDO-app.git
cd ORDO-app
bash start.sh
```

Un solo comando. Si MySQL no está corriendo, te pide sudo una vez y lo inicia. Luego:

1. ✅ Crea base de datos y usuario
2. ✅ Corre schema + 11 migraciones
3. ✅ Pregunta si cargar usuario demo
4. ✅ Levanta servidor en `http://localhost:8000`

**Demo:** `demo@ordo.app` / `demo1234`

> Si no tienes acceso a sudo, inicia MySQL manualmente y corre `bash start.sh --quick`.

### 🌐 Web hosting (InfinityFree, etc.)

Sube los archivos por FTP y visita `http://tusitio.com/setup.php` — asistente web paso a paso.

---

## Índice

1. [Descripción general](#descripción-general)
2. [Capturas y demo](#capturas-y-demo)
3. [Características principales](#características-principales)
4. [Tecnologías](#tecnologías)
5. [Estructura del proyecto](#estructura-del-proyecto)
6. [Arquitectura MVC](#arquitectura-mvc)
7. [Base de datos](#base-de-datos)
8. [Sistema de Widgets](#sistema-de-widgets)
9. [Seguridad](#seguridad)
10. [Atajos de teclado](#atajos-de-teclado)
11. [Instalación local](#instalación-local)
12. [Despliegue en la nube](#despliegue-en-la-nube)
13. [Control de versiones](#control-de-versiones)
14. [Roadmap futuro](#roadmap-futuro)
15. [Autores](#autores)

---

## Descripción general

ORDO es un **Life OS personal** que centraliza la productividad del usuario en un solo lugar:

| Módulo | Qué hace |
|---|---|
| 📊 **Dashboard** | Widgets arrastrables y redimensionables con info en tiempo real |
| ✅ **Tareas** | CRUD con prioridades, etiquetas, sub-tareas, comentarios. 3 vistas (Lista / Kanban con drag-and-drop / Calendario) |
| 📁 **Proyectos** | Agrupan tareas, calculan progreso automático, deadlines y estados |
| 📝 **Notas** | Editor WYSIWYG tipo Notion con checkboxes interactivos, embeds de YouTube/Vimeo, imágenes, color de portada y emoji por nota |
| 🔔 **Recordatorios** | Sistema independiente con notificación sonora (5 sonidos generados con Web Audio API) y notificación nativa del navegador |
| 💪 **Hábitos** | Tracker con **heatmap GitHub-style** de 12 semanas, streaks 🔥 y toggle diario |
| 🎯 **Metas** | Anidadas por nivel (Anual / Trimestral / Mensual / Semanal) con progreso ajustable y vinculación a hábitos / proyectos |
| 💰 **Finanzas** | Ingresos / Gastos por categoría, balance mensual, gráfico SVG de 6 meses. Moneda **COP** |
| 🏷️ **Etiquetas** | Sistema de labels personalizables con color para clasificar tareas |
| 👤 **Perfil** | Edición de datos, foto (upload o URL), cambio de contraseña |

Desarrollado como proyecto final de **Ingeniería Web II** (UMB, 2025).

---

## Capturas y demo

### Usuario de prueba pre-cargado

```
📧  demo@ordo.app
🔑  demo1234
```

El usuario demo viene con **27 movimientos financieros (COP)**, **14 tareas + 7 sub-tareas**, **4 proyectos**, **5 notas con markdown rico**, **5 hábitos con 60 días de logs**, **6 metas** y **5 recordatorios** programados.

Para recargar la demo:
```bash
DB_USER=todoapp DB_PASS=todoapp123 php sql/seed_demo.php
```

---

## Características principales

### 🎨 UI / UX
- **Dark mode** con toggle persistente (cookie)
- **Sidebar colapsable** con auto-guardado
- **Diseño minimalista** tipo Notion / Linear / Arc
- **Animaciones suaves** (fadeIn, slideUp, scaleIn, pulse, glow)
- **Login tipo landing** (tarjeta morada con ilustración vectorial)
- **Responsive** desktop / tablet / mobile

### 🧱 Sistema de Widgets en Dashboard
- **14 widgets** disponibles
- **Drag libre** entre celdas del grid con swap y resolución de colisiones
- **Resize** ciclando small → medium → large → wide
- **Contenido adaptativo** — listas, fuentes y layouts se ajustan según el tamaño
- **Edición con toggl** — botones resize/remove solo visibles en modo "Editar layout"
- **Ghost preview** mientras arrastras
- **Modal de catálogo** para añadir/quitar widgets

### 📝 Editor de Notas tipo Notion
- **Inline WYSIWYG**: clic y escribes directo, sin botón "Editar"
- **Checkboxes interactivos** — clic y se marca, auto-guarda
- **Toolbar fija** con H1/H2/H3, B/I/U/S, listas, citas, código, divisor
- **Embeds**: pegar URL de YouTube o Vimeo → se renderiza como iframe responsive
- **Imágenes** con sintaxis Markdown `![](url)`
- **Color de portada** + **emoji** por página (picker de 26)
- **Master-detail**: lista lateral + página activa
- **Auto-save** con debounce de 900ms

### 🔔 Recordatorios con sonido
- 5 sonidos generados con **Web Audio API** (sin archivos MP3): bell, chime, ding, pop, beep
- Polling cada 20s al endpoint `/reminders/api/due`
- **Toast** animado en esquina superior derecha
- **Notification API** del navegador si el usuario otorga permiso
- Auto-ack: tras sonar, marca como visto en BD

### 💪 Hábitos con heatmap
- Heatmap de **12 semanas** (84 días) estilo GitHub
- **Streak** actual (días consecutivos hasta hoy)
- **Toggle de log** con un clic (insert/delete del log del día)
- Conteo semanal vs meta

### 🎯 Metas anidadas
- 4 niveles: **Anual → Trimestral → Mensual → Semanal**
- Progreso 0-100% ajustable con botones `+10` / `-10` o input directo
- Vinculación opcional a un **hábito** o **proyecto**
- Estados: activa / completada / abandonada

### 💰 Finanzas (COP)
- Tarjetas de Ingresos / Gastos / Balance del mes
- Gráfico SVG de **6 meses** (barras paralelas)
- **Gastos por categoría** con barras de progreso
- 10 categorías predeterminadas con emojis
- Movimientos con descripción, fecha y eliminación rápida

### ⚡ Búsqueda Global
- Atajo **Ctrl+K** abre modal de búsqueda
- Búsqueda en tareas + notas vía endpoint AJAX
- Resultados con tipo y título, navegación con click

### 👤 Perfil y autenticación
- Registro / login con `password_hash` (bcrypt)
- Sesiones PHP
- Edición de perfil con **upload de avatar** (JPG/PNG/WEBP máx 2MB) o URL
- Cambio de contraseña con verificación de la actual
- Bio opcional

---

## Tecnologías

| Capa | Tecnología |
|---|---|
| **Backend** | PHP 8.4+ (POO, tipado estricto) |
| **Base de datos** | MySQL 8 / MariaDB 12 con PDO + prepared statements |
| **Frontend** | HTML5 semántico, CSS3 (Grid, Flexbox, Custom Properties, animaciones), JavaScript vanilla |
| **Autenticación** | Sesiones PHP + bcrypt |
| **Audio** | Web Audio API (sin librerías externas) |
| **Notificaciones** | Notification API nativa del navegador |
| **Clima** | Open-Meteo (sin API key) |
| **Spotify** | Embed oficial de open.spotify.com |
| **Tipografía** | Inter (Google Fonts) |
| **Control de versiones** | Git + GitHub |
| **Herramientas** | Visual Studio Code, Chrome DevTools, Lighthouse, phpMyAdmin |

**Sin frameworks ni librerías de JS / CSS externas.** Todo construido desde cero.

---

## Estructura del proyecto

```
ordo/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php          # Login, register, logout
│   │   ├── DashboardController.php     # Carga widgets activos + data
│   │   ├── TaskController.php          # CRUD tareas + Kanban + Calendar
│   │   ├── ProjectController.php       # CRUD proyectos
│   │   ├── NoteController.php          # CRUD notas + API auto-save
│   │   ├── ReminderController.php      # CRUD recordatorios + API dueNow
│   │   ├── HabitController.php         # CRUD hábitos + toggle log
│   │   ├── GoalController.php          # CRUD metas
│   │   ├── FinanceController.php       # Movimientos + summary
│   │   ├── LabelController.php         # CRUD etiquetas
│   │   ├── UserController.php          # Perfil + upload avatar
│   │   ├── SearchController.php        # API búsqueda global
│   │   └── WidgetController.php        # API widgets (reorder, resize, etc.)
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Task.php           # incluye sub-tareas
│   │   ├── Project.php
│   │   ├── Note.php
│   │   ├── Reminder.php
│   │   ├── Habit.php          # con streak + heatmap
│   │   ├── Goal.php           # anidadas
│   │   ├── Finance.php
│   │   ├── Label.php
│   │   ├── Comment.php
│   │   ├── Activity.php       # log de eventos
│   │   ├── Markdown.php       # parser MD → HTML
│   │   ├── UserWidget.php     # widgets del dashboard
│   │   └── WidgetRegistry.php # catálogo de 14 widgets
│   │
│   └── views/
│       ├── layout.php                   # layout con sidebar colapsable
│       ├── login.php / register.php     # landing split-screen
│       ├── dashboard.php                # grid de widgets
│       ├── profile.php
│       ├── widgets/                     # 14 partials, uno por widget
│       │   ├── summary.php
│       │   ├── priority_tasks.php
│       │   ├── habits_today.php
│       │   ├── goals_progress.php
│       │   ├── calendar.php
│       │   ├── finance.php
│       │   ├── recent_notes.php
│       │   ├── activity.php
│       │   ├── pomodoro.php
│       │   ├── quote.php
│       │   ├── clock.php
│       │   ├── weather.php
│       │   ├── spotify.php
│       │   └── weekly_stats.php
│       ├── tasks/      (index, board, calendar, create, edit)
│       ├── projects/   (index, show, create, edit, _form)
│       ├── notes/      (index, create, edit)
│       ├── reminders/  (index, create, edit)
│       ├── habits/     (index, create)
│       ├── goals/      (index, _form)
│       ├── finance/    (index, create)
│       └── labels/     (index, create)
│
├── config/
│   └── database.php                     # PDO con env vars
│
├── public/
│   ├── index.php                        # Front controller
│   ├── router.php                       # Router del PHP built-in server
│   ├── setup.php                        # Asistente web de instalación
│   ├── css/style.css                    # ~4500 líneas, dark mode, animaciones
│   ├── js/app.js                        # ~1200 líneas: drag-drop, search, sounds, WYSIWYG
│   └── uploads/                         # avatares subidos
│
├── sql/
│   ├── schema.sql                       # esquema completo
│   ├── migration_v2.sql                 # labels, sub-tareas, comentarios, activity
│   ├── migration_v3.sql                 # avatar y bio
│   ├── migration_v4.sql                 # reminders
│   ├── migration_v5.sql                 # emoji en notas
│   ├── migration_v6.sql                 # projects + task.project_id
│   ├── migration_v7.sql                 # habits + habit_logs
│   ├── migration_v8.sql                 # goals anidadas
│   ├── migration_v9.sql                 # finance
│   ├── migration_v10.sql                # user_widgets
│   ├── migration_v11.sql                # grid_col / grid_row para drag libre
│   └── seed_demo.php                    # crea usuario demo completo
│
├── router.php                           # router principal de la app
├── start.sh                             # setup + servidor en un comando
├── login.png                            # mockup de referencia para el login
├── .gitignore
└── README.md
```

---

## Arquitectura MVC

```
                  ┌──────────────────┐
   Petición ────▶ │ public/router.php│  (servidor de desarrollo)
                  └─────────┬────────┘
                            │
                  ┌─────────▼────────┐
                  │ public/index.php │  (front controller)
                  └─────────┬────────┘
                            │
                  ┌─────────▼────────┐
                  │   router.php     │  (switch por $_GET['url'])
                  └─────────┬────────┘
                            │
            ┌───────────────┼───────────────┐
            ▼               ▼               ▼
       Controller     Controller     Controller
       (Task)         (Habit)        (Widget)
            │               │               │
            ▼               ▼               ▼
          Model           Model           Model
            │               │               │
            └───────────────┼───────────────┘
                            ▼
                  ┌─────────────────┐
                  │  MySQL via PDO  │
                  └─────────────────┘
                            │
                            ▼
                  View (HTML5 + CSS3 + JS)
```

### Flujo típico

1. El usuario va a `/habits`
2. `public/router.php` redirige a `index.php` con `url=habits`
3. `router.php` invoca `HabitController::index()`
4. El controller usa `Habit` model para cargar datos del usuario en sesión
5. Calcula streaks y logs del heatmap
6. Pasa todo a `views/habits/index.php` que extiende `layout.php`
7. La vista renderiza con CSS Grid + animaciones CSS

---

## Base de datos

**14 tablas relacionadas:**

| Tabla | Propósito |
|---|---|
| `users` | Cuentas con avatar, bio, password hasheada |
| `tasks` | Tareas con prioridad, estado, fechas, parent_id (sub-tareas), project_id |
| `projects` | Proyectos con emoji, color, deadline, estado |
| `notes` | Notas con emoji, color, content (markdown) |
| `reminders` | Recordatorios con remind_at, sound, fired/acknowledged |
| `habits` | Hábitos con emoji, color, target_per_week |
| `habit_logs` | Registros diarios por hábito (UNIQUE habit + date) |
| `goals` | Metas anidadas con level, progress, linked_habit_id, linked_project_id |
| `finance_entries` | Movimientos con tipo (income/expense), amount, category, fecha |
| `finance_categories` | Categorías con emoji, color, tipo |
| `labels` | Etiquetas personalizables con color |
| `task_labels` | Tabla puente tarea ↔ etiqueta |
| `task_comments` | Comentarios por tarea con user_id |
| `activity_log` | Auditoría de acciones (created/updated/deleted/commented) |
| `user_widgets` | Layout del dashboard por usuario (key, size, grid_col, grid_row, config JSON) |

### Migraciones aplicadas

| Versión | Cambio |
|---|---|
| `schema.sql` | Tablas base |
| `v2` | Labels + task_labels + sub-tareas (parent_id) + comentarios + activity_log |
| `v3` | Avatar y bio en users |
| `v4` | Reminders como entidad propia |
| `v5` | Emoji por nota |
| `v6` | Projects + tasks.project_id |
| `v7` | Habits + habit_logs |
| `v8` | Goals anidadas con linked_habit/project |
| `v9` | Finance (categorías + entradas) |
| `v10` | User_widgets para Dashboard configurable |
| `v11` | grid_col / grid_row para drag-and-drop libre |

---

## Sistema de Widgets

El Dashboard es **100 % configurable por usuario**. Cada widget se persiste en la tabla `user_widgets` con:

- `widget_key` — identificador (`summary`, `priority_tasks`, etc.)
- `size` — `small` (1×1), `medium` (2×1), `large` (2×2), `wide` (4×1)
- `grid_col` (1-4), `grid_row` (1+) — posición explícita en el grid
- `visible` — mostrar / ocultar
- `config` — JSON para datos extra (ej. URL de Spotify, lat/lon del clima)

### Widgets disponibles (14)

| Widget | Función |
|---|---|
| ☀️ Resumen del día | Contadores globales |
| 🔥 Tareas prioritarias | Alta prioridad o vence en ≤ 2 días |
| 💪 Hábitos de hoy | Toggle directo desde el dashboard |
| 🎯 Progreso de metas | Barras de % |
| 📅 Calendario rápido | Mes actual con días marcados |
| 💰 Finanzas rápidas | Balance mensual (COP) |
| 📝 Últimas notas | Top 5 editadas |
| 📊 Actividad reciente | Log de acciones |
| 🍅 Pomodoro | Timer 25/5/15 con anillo SVG + beep |
| 💭 Frase del día | Rotativa diaria |
| 🕐 Reloj | Hora + fecha en vivo (JS) |
| 🌤️ Clima | Open-Meteo (sin API key), configurable |
| 🎵 Spotify | Embed de playlist/álbum/track |
| 📈 Stats semanales | Bar chart tareas completadas 7 días |

### Cómo funciona el drag libre

1. Click en **Editar layout** → botones resize/remove aparecen, widgets se vuelven draggable
2. Mientras arrastras, un **ghost naranja** muestra la celda destino
3. Al soltar, el servidor ejecuta **relayout()** — un solver tipo tetris que recoloca todos los widgets sin solapamientos y devuelve las posiciones finales al cliente
4. Swap directo solo cuando dos widgets del mismo tamaño intercambian lugar; cualquier otra colisión la resuelve el servidor empujando widgets al siguiente hueco libre

---

## Seguridad

| Medida | Implementación |
|---|---|
| Contraseñas hasheadas | `password_hash` con `PASSWORD_DEFAULT` (bcrypt actualmente) |
| SQL Injection | 100 % prepared statements con PDO + `ATTR_EMULATE_PREPARES => false` |
| XSS | `htmlspecialchars` en toda salida; `contenteditable` con sanitización en server |
| Protección de rutas | Verificación de `$_SESSION['user_id']` en cada controller |
| Validación | Server-side (PHP) + client-side (HTML5 `required`, `minlength`, `type=email`) |
| Subida de archivos | Validación de mime-type real (`mime_content_type`), límite de 2 MB |
| Sesiones | `session_destroy` completo en logout |
| Autorización | Cada query incluye `user_id = ?` para evitar acceso cruzado |
| CSRF | Confirmación nativa antes de borrar (mejora pendiente: tokens CSRF) |

---

## Atajos de teclado

| Atajo | Acción |
|---|---|
| `Ctrl + K` | Búsqueda global |
| `Ctrl + N` | Nueva tarea |
| `Ctrl + S` | Forzar guardar nota |
| `Ctrl + B` / `I` / `U` | Bold / Italic / Underline (en editor de notas) |
| `?` | Panel de atajos |
| `[` | Toggle sidebar |
| `T` | Toggle tema dark/light |
| `Esc` | Cerrar modal |
| `G` luego `D / T / N / K / C / L` | Ir a Dashboard / Tareas / Notas / Kanban / Calendar / Labels |

---

## Instalación local

La forma más fácil es con `start.sh`, pero aquí están los pasos manuales si prefieres:

### Requisitos

- PHP 8.1+ (recomendado 8.4)
- MySQL 8 o MariaDB 10.5+
- Git

### Pasos manuales

```bash
# 1. Clonar
git clone https://github.com/softcoder-sebas/ORDO-app.git
cd ORDO-app

# 2. Crear DB y usuario
sudo mariadb -e "
CREATE DATABASE todo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'todoapp'@'localhost' IDENTIFIED BY 'todoapp123';
GRANT ALL PRIVILEGES ON todo_app.* TO 'todoapp'@'localhost';
FLUSH PRIVILEGES;
"

# 3. Schema + migraciones (todas de una)
for f in sql/schema.sql sql/migration_v*.sql; do
  mariadb -u todoapp -ptodoapp123 todo_app < "$f"
done

# 4. (opcional) Usuario demo
DB_USER=todoapp DB_PASS=todoapp123 php sql/seed_demo.php

# 5. Servidor
php -S localhost:8000 -t public/ public/router.php
```

O simplemente:
```bash
bash start.sh --quick   # si ya tienes la DB lista
```

---

## Despliegue en la nube

### Opción 1: InfinityFree (gratuito, recomendado para entrega académica)

1. Crear cuenta en [infinityfree.com](https://infinityfree.com)
2. Crear hosting + base de datos MySQL desde el panel
3. Subir archivos por FTP a `htdocs/`
4. Visitar `http://tusitio.epizy.com/setup.php` — el asistente web guía la instalación
5. O manual: importar `sql/schema.sql` + migraciones desde phpMyAdmin
6. Editar `config/database.php` con credenciales de InfinityFree

### Opción 2: Render + PlanetScale / Clever Cloud MySQL

1. Crear Web Service en [render.com](https://render.com) conectado al repo
2. Crear MySQL gratuito en PlanetScale o Clever Cloud
3. Configurar variables de entorno: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
4. Build command: ninguno; Start command: `php -S 0.0.0.0:$PORT -t public/ public/router.php`

---

## Control de versiones

**Repositorio:** [github.com/softcoder-sebas/ORDO-app](https://github.com/softcoder-sebas/ORDO-app)

**90+ commits** atómicos siguiendo convenciones de Conventional Commits:

- `feat:` nueva funcionalidad
- `fix:` corrección de bugs
- `feat(ui):` cambios visuales
- `feat(db):` migraciones de BD
- `chore:` mantenimiento
- `docs:` documentación

### Fases del desarrollo

| Fase | Funcionalidades |
|---|---|
| **1. Base MVC** | Auth, sesiones, schema inicial, layout |
| **2. CRUDs core** | Tasks, Notes, Reminders, Labels |
| **3. UI/UX** | Sidebar, dark mode, búsqueda global Ctrl+K, atajos de teclado |
| **4. Notes WYSIWYG** | Editor inline tipo Notion, emoji picker, embeds |
| **5. Productividad** | Projects, Habits con heatmap, Goals anidadas, Finance (COP) |
| **6. Dashboard widgets** | 14 widgets configurables con drag-and-drop libre |
| **7. Demo seed** | Usuario de prueba completo |

---

## Roadmap futuro

Decididos a NO implementar en esta versión (fuera de scope para el lab):

- IA para sugerir prioridades / generar resúmenes
- Colaboración multi-usuario en tiempo real (WebSockets)
- Sincronización offline (Service Workers + IndexedDB)
- Marketplace de widgets de terceros
- CRM y módulo de contactos
- Automatizaciones tipo Zapier

---

## Autores

| Nombre | Rol |
|---|---|
| **Sebastián Revelo** ([@softcoder-sebas](https://github.com/softcoder-sebas)) | Full-stack — backend, BD, integraciones |
| **José Pérez** | Full-stack — frontend, UI, testing |

**Materia:** Ingeniería Web II
**Universidad:** Universidad Manuela Beltrán (UMB)
**Docente:** Ing. John Hernández
**Año:** 2025

---

## Licencia

MIT — Libre uso académico y personal. Si lo usas como base para algo, una mención en el README sería genial.

---

<p align="center">
  Hecho con ☕ y mucho <code>htmlspecialchars()</code>
</p>
