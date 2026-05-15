# NotionApp — Proyecto Final Ingeniería Web II

Aplicación web tipo Notion con gestión de tareas, notas y recordatorios.

## Tecnologías

- **Frontend:** HTML5 semántico, CSS3 Flexbox, diseño responsivo
- **Backend:** PHP (arquitectura MVC)
- **Base de datos:** MySQL con PDO
- **Autenticación:** Sesiones PHP + password_hash
- **Control de versiones:** Git + GitHub
- **Despliegue:** InfinityFree / Render

## Estructura del proyecto

```
todo-app/
├── app/
│   ├── controllers/     # Lógica de negocio
│   ├── models/          # Modelos de datos
│   └── views/           # Vistas (HTML)
├── public/
│   ├── css/             # Estilos
│   ├── js/              # JavaScript
│   └── index.php        # Front controller
├── config/
│   └── database.php     # Conexión MySQL PDO
├── sql/
│   └── schema.sql       # Esquema de base de datos
├── router.php           # Enrutador
└── .gitignore
```

## Funcionalidades

- Registro e inicio de sesión con sesiones seguras
- Dashboard con resumen de tareas y recordatorios próximos
- CRUD completo de tareas (título, descripción, prioridad, fecha límite, recordatorio)
- CRUD completo de notas con selector de color
- Toggle de estado de tareas (pendiente/completado)
- Diseño responsivo adaptable a móvil y desktop

## Instalación

1. Clonar el repositorio
2. Importar `sql/schema.sql` en MySQL
3. Configurar las variables de entorno:
   - `DB_HOST` (default: localhost)
   - `DB_NAME` (default: todo_app)
   - `DB_USER` (default: root)
   - `DB_PASS` (default: vacío)
4. Ejecutar con `php -S localhost:8000 -t public/`

## Autores

- Sebastián Revelo
- José Pérez

Ingeniería Web II, 2025
