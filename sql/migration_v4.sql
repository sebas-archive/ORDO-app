-- Migración v4: recordatorios como entidad propia
USE todo_app;

CREATE TABLE IF NOT EXISTS reminders (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  title       VARCHAR(200) NOT NULL,
  description TEXT,
  remind_at   DATETIME NOT NULL,
  fired       TINYINT(1) DEFAULT 0,
  acknowledged TINYINT(1) DEFAULT 0,
  sound       VARCHAR(30) DEFAULT 'bell',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_reminder_at (remind_at, fired)
) ENGINE=InnoDB;
