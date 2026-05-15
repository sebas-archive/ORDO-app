-- Migración v7: Habits tracker
USE todo_app;

CREATE TABLE IF NOT EXISTS habits (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  name        VARCHAR(150) NOT NULL,
  emoji       VARCHAR(10) DEFAULT '✅',
  color       VARCHAR(7) DEFAULT '#10b981',
  frequency   ENUM('daily','weekly') DEFAULT 'daily',
  target_per_week INT DEFAULT 7,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habit_logs (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  habit_id   INT NOT NULL,
  log_date   DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_habit_date (habit_id, log_date),
  FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE
) ENGINE=InnoDB;
