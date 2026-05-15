<?php
/** @var array $data */
$tasks = $data['priority_tasks'] ?? [];
?>
<?php if (empty($tasks)): ?>
    <p class="widget-empty">Sin tareas urgentes. 🎉</p>
<?php else: ?>
    <ul class="widget-task-list">
        <?php foreach ($tasks as $t): ?>
            <li class="widget-task-item">
                <a href="/tasks/edit?id=<?= $t['id'] ?>" class="wt-link">
                    <span class="badge <?= $t['priority'] ?>"><?= $t['priority'] ?></span>
                    <span class="wt-title <?= $t['status']==='completed'?'is-done':'' ?>"><?= htmlspecialchars($t['title']) ?></span>
                    <?php if ($t['due_date']): ?>
                        <span class="wt-date"><?= date('d/m', strtotime($t['due_date'])) ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<a href="/tasks" class="widget-footer-link">Ver todas →</a>
