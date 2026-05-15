-- Migración v8: Goals (anidadas: yearly → quarterly → monthly)
USE todo_app;

CREATE TABLE IF NOT EXISTS goals (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  parent_id   INT DEFAULT NULL,
  title       VARCHAR(200) NOT NULL,
  description TEXT,
  level       ENUM('yearly','quarterly','monthly','weekly') DEFAULT 'monthly',
  emoji       VARCHAR(10) DEFAULT '🎯',
  color       VARCHAR(7) DEFAULT '#8b5cf6',
  progress    INT DEFAULT 0,
  status      ENUM('active','done','dropped') DEFAULT 'active',
  deadline    DATE,
  linked_habit_id   INT DEFAULT NULL,
  linked_project_id INT DEFAULT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)           REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (parent_id)         REFERENCES goals(id)    ON DELETE CASCADE,
  FOREIGN KEY (linked_habit_id)   REFERENCES habits(id)   ON DELETE SET NULL,
  FOREIGN KEY (linked_project_id) REFERENCES projects(id) ON DELETE SET NULL
) ENGINE=InnoDB;
