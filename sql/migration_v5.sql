-- Migración v5: emoji por nota (estilo Notion)
USE todo_app;

ALTER TABLE notes
  ADD COLUMN IF NOT EXISTS emoji VARCHAR(10) DEFAULT '📝' AFTER title;
