<?php
/**
 * Seed: Usuario demo con todos los datos
 *
 *   sudo php sql/seed_demo.php
 *
 * Credenciales:
 *   email:    demo@ordo.app
 *   password: demo1234
 */

require_once __DIR__ . '/../config/database.php';

$EMAIL = 'demo@ordo.app';
$PASS  = 'demo1234';
$NAME  = 'Demo ORDO';

echo "─── Seed ORDO Demo ─────────────────────────────────────\n";

// ─── 1. Usuario (recrear desde cero) ──────────────────────
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$EMAIL]);
$existing = $stmt->fetch();

if ($existing) {
    echo "⚠  Usuario demo ya existe, lo elimino para recrear...\n";
    $conn->prepare('DELETE FROM users WHERE id = ?')->execute([$existing['id']]);
}

$ins = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
$ins->execute([$NAME, $EMAIL, password_hash($PASS, PASSWORD_DEFAULT)]);
$UID = (int) $conn->lastInsertId();
echo "✓ Usuario creado (id=$UID)\n";

// ─── 2. Labels (4 por defecto vienen del migration_v2) ────
$conn->prepare('DELETE FROM labels WHERE user_id = ?')->execute([$UID]);
$labels = [
    ['Trabajo',  '#3b82f6'],
    ['Personal', '#8b5cf6'],
    ['Urgente',  '#ef4444'],
    ['Ideas',    '#f59e0b'],
    ['Estudio',  '#10b981'],
];
$lblIds = [];
foreach ($labels as [$n, $c]) {
    $conn->prepare('INSERT INTO labels (user_id, name, color) VALUES (?,?,?)')->execute([$UID, $n, $c]);
    $lblIds[$n] = (int) $conn->lastInsertId();
}
echo "✓ " . count($labels) . " etiquetas\n";

// ─── 3. Categorías de finanzas ────────────────────────────
$conn->prepare('DELETE FROM finance_categories WHERE user_id = ?')->execute([$UID]);
$cats = [
    ['Salario',       '#10b981', '💼', 'income'],
    ['Freelance',     '#3b82f6', '💻', 'income'],
    ['Comida',        '#f59e0b', '🍕', 'expense'],
    ['Transporte',    '#06b6d4', '🚌', 'expense'],
    ['Vivienda',      '#ef4444', '🏠', 'expense'],
    ['Suscripciones', '#a855f7', '📺', 'expense'],
    ['Salud',         '#14b8a6', '💊', 'expense'],
    ['Entretenimiento','#ec4899','🎮', 'expense'],
];
$catIds = [];
foreach ($cats as [$n, $c, $e, $t]) {
    $conn->prepare('INSERT INTO finance_categories (user_id, name, color, emoji, type) VALUES (?,?,?,?,?)')
         ->execute([$UID, $n, $c, $e, $t]);
    $catIds[$n] = (int) $conn->lastInsertId();
}
echo "✓ " . count($cats) . " categorías financieras\n";

// ─── 4. Proyectos ─────────────────────────────────────────
$projects = [
    ['Lanzar v2 de ORDO',  '🚀', '#3b82f6', 'active',  'Versión 2.0 con AI features y mobile app', '+45 days'],
    ['Rediseño portfolio', '🎨', '#ec4899', 'active',  'Refresh completo del sitio personal',      '+30 days'],
    ['Aprender alemán',    '🇩🇪', '#f59e0b', 'active',  'Llegar a A2 antes de fin de año',          '+90 days'],
    ['Mudanza',            '📦', '#10b981', 'done',    'Caja por caja a la nueva casa',            '-15 days'],
];
$projIds = [];
foreach ($projects as [$n, $em, $col, $st, $desc, $dl]) {
    $stmt = $conn->prepare(
        'INSERT INTO projects (user_id, name, emoji, color, status, description, deadline)
         VALUES (?,?,?,?,?,?,?)'
    );
    $stmt->execute([$UID, $n, $em, $col, $st, $desc, date('Y-m-d', strtotime($dl))]);
    $projIds[$n] = (int) $conn->lastInsertId();
}
echo "✓ " . count($projects) . " proyectos\n";

// ─── 5. Tareas (con sub-tasks, labels, fechas) ────────────
$tasks = [
    // [title, status, priority, due_offset_days, project, parent, label, description]
    ['Diseñar nueva landing page',       'in_progress','high',   2,  'Lanzar v2 de ORDO',  null, 'Trabajo',  'Hero con animación, features grid y CTA'],
    ['Migrar backend a PHP 8.5',         'pending',    'high',   7,  'Lanzar v2 de ORDO',  null, 'Trabajo',  'Aprovechar property hooks'],
    ['Implementar tests E2E con Cypress','pending',    'medium', 14, 'Lanzar v2 de ORDO',  null, 'Trabajo',  null],
    ['Configurar pipeline CI/CD',        'completed',  'high',   -3, 'Lanzar v2 de ORDO',  null, 'Trabajo',  'GitHub Actions con deploy a Render'],
    ['Definir mood board',               'completed',  'medium', -10,'Rediseño portfolio', null, 'Ideas',    null],
    ['Hacer wireframes en Figma',        'in_progress','high',   5,  'Rediseño portfolio', null, 'Personal', '3 versiones: home, sobre mí, blog'],
    ['Lección 12 (Akkusativ)',           'in_progress','medium', 1,  'Aprender alemán',    null, 'Estudio',  null],
    ['50 flashcards Anki',               'pending',    'low',    1,  'Aprender alemán',    null, 'Estudio',  null],
    ['Reservar examen Goethe A2',        'pending',    'high',   60, 'Aprender alemán',    null, 'Urgente',  null],
    // standalone
    ['Comprar regalo cumple Sofía',      'pending',    'high',   3,  null, null, 'Personal', 'Pensar entre libro o experiencia'],
    ['Llamar al dentista',               'pending',    'medium', 0,  null, null, 'Personal', null],
    ['Revisar facturas del mes',         'pending',    'low',    4,  null, null, null,       null],
    ['Renovar pasaporte',                'pending',    'high',   30, null, null, 'Urgente',  null],
    ['Leer cap. 4 de Clean Architecture','in_progress','low',    null,null,null, 'Estudio',  null],
];

$taskIds = [];
foreach ($tasks as $t) {
    [$title, $st, $pri, $dueOff, $projName, $parentName, $lblName, $desc] = $t;
    $due = $dueOff !== null ? date('Y-m-d', strtotime("$dueOff days")) : null;
    $projId = $projName ? $projIds[$projName] : null;
    $parId  = $parentName && isset($taskIds[$parentName]) ? $taskIds[$parentName] : null;

    $stmt = $conn->prepare(
        'INSERT INTO tasks (user_id, parent_id, project_id, title, description, status, priority, due_date, created_at)
         VALUES (?,?,?,?,?,?,?,?, NOW() - INTERVAL ? DAY)'
    );
    $stmt->execute([$UID, $parId, $projId, $title, $desc, $st, $pri, $due, rand(0, 20)]);
    $tid = (int) $conn->lastInsertId();
    $taskIds[$title] = $tid;

    if ($lblName && isset($lblIds[$lblName])) {
        $conn->prepare('INSERT INTO task_labels (task_id, label_id) VALUES (?,?)')
             ->execute([$tid, $lblIds[$lblName]]);
    }
}

// Sub-tareas
$subtasks = [
    ['Hero section',          'completed','Diseñar nueva landing page', 'Trabajo'],
    ['Features grid',         'in_progress','Diseñar nueva landing page', 'Trabajo'],
    ['Sección de testimonios','pending', 'Diseñar nueva landing page', null],
    ['Footer responsive',     'pending', 'Diseñar nueva landing page', null],
    ['Instalar Cypress',      'completed','Implementar tests E2E con Cypress', null],
    ['Test de login',         'pending', 'Implementar tests E2E con Cypress', null],
    ['Test de CRUD tareas',   'pending', 'Implementar tests E2E con Cypress', null],
];
foreach ($subtasks as [$title, $st, $parent, $lbl]) {
    $stmt = $conn->prepare(
        'INSERT INTO tasks (user_id, parent_id, title, status, priority) VALUES (?,?,?,?,?)'
    );
    $stmt->execute([$UID, $taskIds[$parent] ?? null, $title, $st, 'medium']);
}
echo "✓ " . count($tasks) . " tareas + " . count($subtasks) . " sub-tareas\n";

// ─── 6. Comentarios en tareas ─────────────────────────────
$comments = [
    ['Diseñar nueva landing page', 'Buena primera versión, falta animar el hero'],
    ['Diseñar nueva landing page', 'Cambié el CTA por uno más directo'],
    ['Hacer wireframes en Figma',  'Subí v1 a Figma, link en el canal #design'],
];
foreach ($comments as [$t, $body]) {
    if (!isset($taskIds[$t])) continue;
    $conn->prepare('INSERT INTO task_comments (task_id, user_id, body) VALUES (?,?,?)')
         ->execute([$taskIds[$t], $UID, $body]);
}
echo "✓ " . count($comments) . " comentarios\n";

// ─── 7. Recordatorios ─────────────────────────────────────
$reminders = [
    ['Reunión con Camila',  'Repasar el contrato y enviar PDF', '+2 hours',  'bell'],
    ['Gimnasio',            'No olvides la rodillera',           '+1 day 7 hours','chime'],
    ['Cumpleaños de mamá',  'Llamar antes de las 10am',          '+3 days 10 hours','ding'],
    ['Llamar al banco',     'Consultar comisión de la tarjeta',  '+30 minutes', 'pop'],
    ['Pagar internet',      null,                                 '+5 days',    'beep'],
];
foreach ($reminders as [$t, $d, $when, $snd]) {
    $conn->prepare(
        'INSERT INTO reminders (user_id, title, description, remind_at, sound) VALUES (?,?,?,?,?)'
    )->execute([$UID, $t, $d, date('Y-m-d H:i:s', strtotime($when)), $snd]);
}
echo "✓ " . count($reminders) . " recordatorios\n";

// ─── 8. Notas con markdown rico ───────────────────────────
$notes = [
    [
        '💡', 'Ideas para v2 de ORDO', '#dbeafe',
        "# Ideas para v2\n\n## 🔥 Top prioridad\n\n- [ ] AI para sugerir prioridades de tareas\n- [ ] Atajos slash `/` en notas\n- [x] Dark mode persistente\n- [ ] Pomodoro integrado\n- [ ] Widget de progreso semanal\n\n## 🎨 UI mejoras\n\n- Animaciones más sutiles\n- Más emojis disponibles\n- Cover images de Unsplash\n\n## 📊 Métricas a trackear\n\n1. Tareas completadas / semana\n2. Streak más largo de hábitos\n3. Tiempo en cada vista\n\n---\n\n> La clave es no agregar features, sino quitar fricción."
    ],
    [
        '📚', 'Aprendiendo PHP 8.5', '#dcfce7',
        "# PHP 8.5 — notas del curso\n\n## Property hooks\n\nUna feature **súper esperada** que llega en 8.4+.\n\n```\nclass User {\n  public string \$email {\n    set => strtolower(\$value);\n    get => \$this->email;\n  }\n}\n```\n\n## Enums con métodos\n\n- Útiles para estados\n- Reemplazan constantes de clase\n- Tipados automáticamente\n\n## Recursos\n\n- [PHP.watch](https://php.watch)\n- [Stitcher.io](https://stitcher.io)"
    ],
    [
        '🎯', 'Objetivos 2025', '#f3e8ff',
        "# Mis objetivos 2025\n\n## Profesional\n\n- [ ] Llegar a Senior Developer\n- [ ] Publicar 1 paquete open source\n- [x] Aprender Rust básico\n- [ ] Dar una charla en una meetup\n\n## Personal\n\n- [ ] Correr una media maratón\n- [ ] Leer 24 libros (2 por mes)\n- [ ] Aprender alemán hasta B1\n\n## Financiero\n\n- [ ] Ahorrar 6 meses de gastos\n- [ ] Empezar a invertir mensual\n\n> _\"Las metas son sueños con deadline.\"_ — Napoleon Hill"
    ],
    [
        '🍕', 'Recetas favoritas', '#fef9c3',
        "# Recetas que tengo que repetir\n\n## 🍝 Pasta carbonara real\n\n**Ingredientes:**\n- 200g spaghetti\n- 100g guanciale\n- 2 yemas + 1 huevo\n- Pecorino romano\n- Pimienta negra\n\n**Pasos:**\n\n1. Cortar el guanciale en tiritas y dorar sin aceite\n2. Cocer la pasta al dente\n3. Mezclar huevos + queso fuera del fuego\n4. Combinar todo con un poco de agua de cocción\n\n## 🥘 Curry tailandés rojo\n\nReceta de mamá, sale espectacular.\n\n---\n\n## 🍪 Cookies con chocolate\n\nVer video:\n\nhttps://www.youtube.com/watch?v=dQw4w9WgXcQ"
    ],
    [
        '📅', 'Agenda semanal', '#ffedd5',
        "# Semana actual\n\n## Lunes\n- [x] Standup 9am\n- [x] Revisar PRs\n- [ ] Diseñar landing\n\n## Martes\n- [ ] 1on1 con jefe\n- [ ] Demo del feature\n\n## Miércoles\n- [ ] Día de profundizar (sin reuniones)\n\n## Jueves\n- [ ] Retrospectiva del sprint\n\n## Viernes\n- [ ] Cierre del sprint\n- [ ] Beer time 🍺"
    ],
];
foreach ($notes as [$em, $title, $color, $content]) {
    $conn->prepare('INSERT INTO notes (user_id, emoji, title, color, content) VALUES (?,?,?,?,?)')
         ->execute([$UID, $em, $title, $color, $content]);
}
echo "✓ " . count($notes) . " notas\n";

// ─── 9. Hábitos + logs aleatorios ─────────────────────────
$habits = [
    ['Beber 2L de agua',    '💧', '#06b6d4', 7],
    ['Ejercicio 30 min',    '🏃', '#ef4444', 5],
    ['Leer 30 min',         '📚', '#8b5cf6', 7],
    ['Meditar',             '🧘', '#10b981', 5],
    ['Codear proyecto personal', '💻', '#3b82f6', 5],
];
foreach ($habits as [$name, $em, $col, $target]) {
    $conn->prepare(
        'INSERT INTO habits (user_id, name, emoji, color, target_per_week) VALUES (?,?,?,?,?)'
    )->execute([$UID, $name, $em, $col, $target]);
    $hid = (int) $conn->lastInsertId();

    // Logs aleatorios de los últimos 60 días con probabilidad ~70%
    for ($i = 0; $i < 60; $i++) {
        if (rand(0, 100) < 70) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $conn->prepare('INSERT IGNORE INTO habit_logs (habit_id, log_date) VALUES (?,?)')
                 ->execute([$hid, $date]);
        }
    }
}
echo "✓ " . count($habits) . " hábitos con logs de 60 días\n";

// ─── 10. Metas ────────────────────────────────────────────
$goals = [
    ['Aprender alemán hasta B1', 'Construir bases sólidas en gramática y vocabulario', 'yearly',    '🇩🇪', '#f59e0b', 35, '+9 months'],
    ['Lanzar ORDO v2',           'Versión sólida con AI y mobile',                      'quarterly', '🚀', '#3b82f6', 60, '+45 days'],
    ['Leer 4 libros',            'Mix de ficción y técnico',                            'monthly',   '📚', '#8b5cf6', 50, '+15 days'],
    ['Correr 3 veces',           'Mantener consistencia este mes',                       'monthly',   '🏃', '#ef4444', 75, '+5 days'],
    ['Codear 5 días seguidos',   null,                                                   'weekly',    '⚡', '#10b981', 80, '+2 days'],
    ['Mudanza completa',         'Todas las cajas vacías',                               'monthly',   '📦', '#10b981', 100,'-5 days'],
];
foreach ($goals as [$t, $d, $lvl, $em, $c, $p, $dl]) {
    $stmt = $conn->prepare(
        'INSERT INTO goals (user_id, title, description, level, emoji, color, progress, status, deadline)
         VALUES (?,?,?,?,?,?,?,?,?)'
    );
    $status = $p >= 100 ? 'done' : 'active';
    $stmt->execute([$UID, $t, $d, $lvl, $em, $c, $p, $status, date('Y-m-d', strtotime($dl))]);
}
echo "✓ " . count($goals) . " metas\n";

// ─── 11. Movimientos financieros (todo en COP) ────────────
$entries = [
    // este mes
    ['Salario mensual',         'Salario',       3500000, 'income',  '-5 days'],
    ['Proyecto freelance',      'Freelance',     1500000, 'income',  '-12 days'],
    ['Reembolso Devolución',    'Freelance',      120000, 'income',  '-3 days'],
    ['Renta apartamento',       'Vivienda',      1800000, 'expense', '-2 days'],
    ['Servicios públicos',      'Vivienda',       180000, 'expense', '-3 days'],
    ['Mercado semana 1',        'Comida',         280000, 'expense', '-20 days'],
    ['Mercado semana 2',        'Comida',         310000, 'expense', '-13 days'],
    ['Almuerzos del mes',       'Comida',         220000, 'expense', '-8 days'],
    ['Restaurante con amigos',  'Comida',         145000, 'expense', '-7 days'],
    ['Uber al aeropuerto',      'Transporte',      45000, 'expense', '-4 days'],
    ['TransMilenio mensual',    'Transporte',     108000, 'expense', '-15 days'],
    ['Gasolina',                'Transporte',     130000, 'expense', '-9 days'],
    ['Spotify Premium',         'Suscripciones',   16900, 'expense', '-10 days'],
    ['Netflix',                 'Suscripciones',   38900, 'expense', '-10 days'],
    ['YouTube Premium',         'Suscripciones',   17900, 'expense', '-10 days'],
    ['Farmacia',                'Salud',           85000, 'expense', '-8 days'],
    ['Gimnasio',                'Salud',           95000, 'expense', '-15 days'],
    ['Cine',                    'Entretenimiento', 48000, 'expense', '-6 days'],
    ['Concierto',               'Entretenimiento',280000, 'expense', '-18 days'],
    ['Café con amigos',         'Entretenimiento', 32000, 'expense', '-2 days'],

    // mes pasado
    ['Salario mes pasado',      'Salario',       3500000, 'income',  '-35 days'],
    ['Bono trimestral',         'Salario',        800000, 'income',  '-30 days'],
    ['Renta mes pasado',        'Vivienda',      1800000, 'expense', '-32 days'],
    ['Mercado',                 'Comida',         620000, 'expense', '-40 days'],
    ['Transporte',              'Transporte',     180000, 'expense', '-38 days'],
    ['Suscripciones',           'Suscripciones',   73700, 'expense', '-40 days'],
    ['Doctor',                  'Salud',          150000, 'expense', '-42 days'],
];
foreach ($entries as [$desc, $cat, $amt, $type, $when]) {
    $catId = $catIds[$cat] ?? null;
    $conn->prepare(
        'INSERT INTO finance_entries (user_id, category_id, type, amount, description, entry_date)
         VALUES (?,?,?,?,?,?)'
    )->execute([$UID, $catId, $type, $amt, $desc, date('Y-m-d', strtotime($when))]);
}
echo "✓ " . count($entries) . " movimientos financieros\n";

// ─── 12. Log de actividad ─────────────────────────────────
$actions = [
    ['task', 'created', 'Comprar regalo cumple Sofía'],
    ['task', 'status_changed', 'completed'],
    ['note', 'created', 'Ideas para v2 de ORDO'],
    ['note', 'updated', 'Objetivos 2025'],
    ['task', 'commented', 'Subí v1 a Figma'],
    ['note', 'created', 'Recetas favoritas'],
];
foreach ($actions as [$type, $action, $detail]) {
    $conn->prepare(
        'INSERT INTO activity_log (user_id, entity_type, entity_id, action, detail, created_at)
         VALUES (?,?,?,?,?, NOW() - INTERVAL ? HOUR)'
    )->execute([$UID, $type, 1, $action, $detail, rand(1, 96)]);
}
echo "✓ " . count($actions) . " entradas en log de actividad\n";

echo "\n─────────────────────────────────────────────────────────\n";
echo "✓ LISTO. Inicia sesión con:\n\n";
echo "   📧  $EMAIL\n";
echo "   🔑  $PASS\n\n";
