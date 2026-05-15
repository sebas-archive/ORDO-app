<?php
$quotes = [
    ['No esperes a estar listo. Empieza y aprende.',                 '— Anónimo'],
    ['La productividad no es hacer más, es enfocar mejor.',          '— Cal Newport'],
    ['El éxito es la suma de pequeños esfuerzos repetidos día a día.','— Robert Collier'],
    ['Hecho es mejor que perfecto.',                                 '— Sheryl Sandberg'],
    ['La disciplina es elegir entre lo que quieres ahora y lo que quieres más.','— Abraham Lincoln'],
    ['No te compares con otros, compárate con quien eras ayer.',     '— Jordan Peterson'],
    ['La calidad no es un acto, es un hábito.',                      '— Aristóteles'],
    ['Si tienes que comer una rana, hazlo a primera hora.',          '— Mark Twain'],
    ['El que mucho abarca, poco aprieta.',                           '— Refrán'],
    ['Empezar es la mitad del trabajo.',                             '— Anónimo'],
];
$pick = $quotes[(int)date('z') % count($quotes)];
?>
<div class="widget-quote">
    <p class="wq-text">"<?= htmlspecialchars($pick[0]) ?>"</p>
    <small class="wq-author"><?= htmlspecialchars($pick[1]) ?></small>
</div>
