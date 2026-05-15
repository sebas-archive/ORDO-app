<?php

require_once __DIR__ . '/../models/Note.php';
require_once __DIR__ . '/../../config/database.php';

class TemplateController
{
    private $noteModel;

    /** Plantillas predefinidas */
    public static function all(): array
    {
        return [
            'sprint' => [
                'icon'  => '🚀',
                'title' => 'Sprint Planning',
                'desc'  => 'Planeación de sprint con objetivos, tareas y métricas',
                'color' => '#dbeafe',
                'body'  => "# Sprint #1 — " . date('d/m/Y') . "\n\n## 🎯 Objetivo del sprint\n\nDescribe el objetivo principal del sprint en una frase.\n\n## 📋 Backlog del sprint\n\n- [ ] Tarea 1\n- [ ] Tarea 2\n- [ ] Tarea 3\n\n## ⚙️ Capacidad\n\n- **Story points totales:** 0\n- **Duración:** 2 semanas\n\n## 📊 Métricas\n\n- Velocidad histórica: \n- Bugs abiertos: \n- Tareas bloqueadas: \n\n---\n\n## 📝 Notas\n\nAgrega aquí cualquier observación importante.",
            ],
            'okrs' => [
                'icon'  => '🎯',
                'title' => 'OKRs Trimestrales',
                'desc'  => 'Objetivos y resultados clave para el trimestre',
                'color' => '#dcfce7',
                'body'  => "# OKRs — Q" . ceil(date('n')/3) . " " . date('Y') . "\n\n## Objetivo 1\n\n**Descripción:** _Aquí va la descripción del objetivo._\n\n### Resultados clave\n\n- [ ] KR 1: Métrica medible\n- [ ] KR 2: Métrica medible\n- [ ] KR 3: Métrica medible\n\n## Objetivo 2\n\n**Descripción:** _Aquí va la descripción del objetivo._\n\n### Resultados clave\n\n- [ ] KR 1\n- [ ] KR 2\n- [ ] KR 3\n\n---\n\n> Recuerda: los KRs deben ser medibles, accionables y con fecha límite.",
            ],
            'meeting' => [
                'icon'  => '📅',
                'title' => 'Meeting Notes',
                'desc'  => 'Notas de reunión con agenda, acuerdos y acciones',
                'color' => '#fef9c3',
                'body'  => "# Reunión — " . date('d/m/Y H:i') . "\n\n**Asistentes:** \n**Duración:** \n\n## 📌 Agenda\n\n1. Punto 1\n2. Punto 2\n3. Punto 3\n\n## 💬 Discusión\n\n_Resumen de los puntos tratados._\n\n## ✅ Acuerdos\n\n- Acuerdo 1\n- Acuerdo 2\n\n## 🎯 Action items\n\n- [ ] **@responsable** — Tarea — fecha\n- [ ] **@responsable** — Tarea — fecha\n\n---\n\n## 📝 Notas adicionales",
            ],
            'weekly' => [
                'icon'  => '📊',
                'title' => 'Weekly Review',
                'desc'  => 'Revisión semanal: logros, bloqueos y próxima semana',
                'color' => '#f3e8ff',
                'body'  => "# Weekly Review — Semana " . date('W') . "\n\n## ✅ Logros de la semana\n\n- Logro 1\n- Logro 2\n- Logro 3\n\n## 🚧 Bloqueos / Problemas\n\n- Problema 1 — _¿cómo se resolvió?_\n\n## 📚 Aprendizajes\n\n_¿Qué aprendí esta semana?_\n\n## 🎯 Foco de la próxima semana\n\n- [ ] Prioridad 1\n- [ ] Prioridad 2\n- [ ] Prioridad 3\n\n---\n\n> Reflexión: ¿qué haría diferente?",
            ],
            'bug' => [
                'icon'  => '🐛',
                'title' => 'Bug Report',
                'desc'  => 'Reporte de bug con pasos, contexto y solución',
                'color' => '#fce7f3',
                'body'  => "# Bug — Título descriptivo\n\n**Severidad:** Media\n**Reportado por:** " . date('d/m/Y') . "\n\n## 🔍 Descripción\n\nDescribe el comportamiento erróneo.\n\n## 🪜 Pasos para reproducir\n\n1. Ir a ...\n2. Hacer click en ...\n3. Observar ...\n\n## ✅ Resultado esperado\n\n_Lo que debería pasar._\n\n## ❌ Resultado actual\n\n_Lo que está pasando._\n\n## 💻 Contexto técnico\n\n- Navegador: \n- SO: \n- Versión: \n\n## 🔧 Solución propuesta\n\n```\ncódigo o detalle técnico\n```",
            ],
            'roadmap' => [
                'icon'  => '🗺️',
                'title' => 'Product Roadmap',
                'desc'  => 'Roadmap de producto trimestral con hitos',
                'color' => '#ffedd5',
                'body'  => "# Product Roadmap — " . date('Y') . "\n\n## 🌱 Now (próximas 2-4 semanas)\n\n- [ ] Feature A\n- [ ] Feature B\n\n## 🌿 Next (1-2 meses)\n\n- [ ] Feature C\n- [ ] Mejora D\n\n## 🌳 Later (3+ meses)\n\n- [ ] Visión a largo plazo 1\n- [ ] Visión a largo plazo 2\n\n---\n\n## 📈 Métricas clave\n\n- North star metric: \n- KPIs: \n\n## 🎯 Visión\n\n_¿Hacia dónde vamos?_",
            ],
            'goals' => [
                'icon'  => '⭐',
                'title' => 'Metas Personales',
                'desc'  => 'Seguimiento de metas personales con hitos',
                'color' => '#e5e7eb',
                'body'  => "# Mis Metas — " . date('Y') . "\n\n## 💪 Salud\n\n- [ ] Meta 1\n- [ ] Meta 2\n\n## 📚 Aprendizaje\n\n- [ ] Libro a leer\n- [ ] Curso a tomar\n\n## 💼 Profesional\n\n- [ ] Habilidad nueva\n- [ ] Proyecto personal\n\n## 💰 Financiero\n\n- [ ] Ahorro mensual: \n- [ ] Inversión: \n\n---\n\n> **Recordatorio:** revisar mensualmente y ajustar.",
            ],
        ];
    }

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->noteModel = new Note($conn);
    }

    public function index(): void
    {
        $templates = self::all();
        require_once __DIR__ . '/../views/templates/index.php';
    }

    public function use(string $key): void
    {
        $templates = self::all();
        if (!isset($templates[$key])) {
            header('Location: /templates');
            exit;
        }

        $tpl = $templates[$key];
        $this->noteModel->create([
            'title'   => $tpl['title'],
            'content' => $tpl['body'],
            'color'   => $tpl['color'],
        ], $_SESSION['user_id']);

        $_SESSION['message'] = "Plantilla \"{$tpl['title']}\" aplicada.";
        header('Location: /notes');
        exit;
    }
}
