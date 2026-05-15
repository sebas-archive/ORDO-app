-- Migración v2: añadir labels, sub-tareas, comentarios y log de actividad
-- Ejecutar sobre la BD existente con: sudo mariadb todo_app < sql/migration_v2.sql

USE todo_app;

-- 1. Tabla de etiquetas/labels
CREATE TABLE IF NOT EXISTS labels (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  name       VARCHAR(50) NOT NULL,
  color      VARCHAR(7) DEFAULT '#3b82f6',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2. Relación tarea-etiqueta (muchos a muchos)
CREATE TABLE IF NOT EXISTS task_labels (
  task_id  INT NOT NULL,
  label_id INT NOT NULL,
  PRIMARY KEY (task_id, label_id),
  FOREIGN KEY (task_id)  REFERENCES tasks(id)  ON DELETE CASCADE,
  FOREIGN KEY (label_id) REFERENCES labels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Sub-tareas: parent_id en tareas
ALTER TABLE tasks
  ADD COLUMN IF NOT EXISTS parent_id INT DEFAULT NULL,
  ADD CONSTRAINT fk_task_parent
    FOREIGN KEY (parent_id) REFERENCES tasks(id) ON DELETE CASCADE;

-- 4. Comentarios por tarea
CREATE TABLE IF NOT EXISTS task_comments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  task_id    INT NOT NULL,
  user_id    INT NOT NULL,
  body       TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (task_id) REFERENCES tasks(id)  ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Log de actividad
CREATE TABLE IF NOT EXISTS activity_log (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  entity_type ENUM('task','note','label') NOT NULL,
  entity_id  INT NOT NULL,
  action     VARCHAR(30) NOT NULL,
  detail     VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Labels por defecto para usuarios existentes
INSERT IGNORE INTO labels (user_id, name, color)
SELECT id, 'Trabajo',  '#3b82f6' FROM users
UNION ALL
SELECT id, 'Personal', '#8b5cf6' FROM users
UNION ALL
SELECT id, 'Urgente',  '#ef4444' FROM users
UNION ALL
SELECT id, 'Ideas',    '#f59e0b' FROM users;
