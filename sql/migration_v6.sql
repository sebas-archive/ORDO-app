-- Migración v6: Projects + linked tasks
USE todo_app;

CREATE TABLE IF NOT EXISTS projects (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  name        VARCHAR(150) NOT NULL,
  emoji       VARCHAR(10) DEFAULT '📁',
  description TEXT,
  color       VARCHAR(7) DEFAULT '#3b82f6',
  status      ENUM('active','paused','done','archived') DEFAULT 'active',
  deadline    DATE,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE tasks
  ADD COLUMN IF NOT EXISTS project_id INT DEFAULT NULL,
  ADD CONSTRAINT fk_task_project
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL;
