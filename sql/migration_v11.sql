-- Migración v11: posiciones explícitas en el grid de widgets
USE todo_app;

ALTER TABLE user_widgets
  ADD COLUMN IF NOT EXISTS grid_col INT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS grid_row INT DEFAULT NULL;
