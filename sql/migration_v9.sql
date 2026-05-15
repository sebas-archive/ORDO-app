-- Migración v9: Finance (ingresos / gastos / categorías)
USE todo_app;

CREATE TABLE IF NOT EXISTS finance_categories (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name    VARCHAR(80) NOT NULL,
  color   VARCHAR(7) DEFAULT '#3b82f6',
  emoji   VARCHAR(10) DEFAULT '💰',
  type    ENUM('income','expense') DEFAULT 'expense',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS finance_entries (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  category_id INT DEFAULT NULL,
  type        ENUM('income','expense') NOT NULL,
  amount      DECIMAL(12,2) NOT NULL,
  description VARCHAR(255),
  entry_date  DATE NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)     REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES finance_categories(id) ON DELETE SET NULL,
  INDEX idx_entry_date (entry_date)
) ENGINE=InnoDB;

-- Categorías por defecto al crear cuenta (seed)
INSERT IGNORE INTO finance_categories (user_id, name, color, emoji, type)
SELECT id, 'Salario',      '#10b981', '💼', 'income'  FROM users UNION ALL
SELECT id, 'Freelance',    '#3b82f6', '💻', 'income'  FROM users UNION ALL
SELECT id, 'Inversiones',  '#8b5cf6', '📈', 'income'  FROM users UNION ALL
SELECT id, 'Comida',       '#f59e0b', '🍕', 'expense' FROM users UNION ALL
SELECT id, 'Transporte',   '#06b6d4', '🚌', 'expense' FROM users UNION ALL
SELECT id, 'Vivienda',     '#ef4444', '🏠', 'expense' FROM users UNION ALL
SELECT id, 'Entretenimiento','#ec4899','🎮','expense' FROM users UNION ALL
SELECT id, 'Salud',        '#14b8a6', '💊', 'expense' FROM users UNION ALL
SELECT id, 'Suscripciones','#a855f7', '📺', 'expense' FROM users UNION ALL
SELECT id, 'Otros',        '#6b7280', '📦', 'expense' FROM users;
