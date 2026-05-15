-- Migración v10: sistema de widgets configurables en Dashboard
USE todo_app;

CREATE TABLE IF NOT EXISTS user_widgets (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  widget_key VARCHAR(50) NOT NULL,
  position   INT NOT NULL DEFAULT 0,
  size       ENUM('small','medium','large','wide') DEFAULT 'medium',
  visible    TINYINT(1) DEFAULT 1,
  config     JSON DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_user_widget (user_id, widget_key),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
