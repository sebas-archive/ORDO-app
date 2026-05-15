<?php
require_once __DIR__ . '/../../models/Markdown.php';
ob_start();
?>

<div class="notion-workspace">
    <!-- Sidebar de notas -->
    <aside class="notes-sidebar">
        <div class="notes-sidebar-head">
            <span class="notes-sidebar-label">Notas</span>
            <a href="/notes/create" class="btn-icon" title="Nueva nota">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </a>
        </div>

        <?php if (empty($notes)): ?>
            <p class="notes-empty">Aún no tienes notas.</p>
        <?php else: ?>
            <ul class="notes-list">
                <?php foreach ($notes as $n): ?>
                    <li>
                        <a href="/notes?id=<?= $n['id'] ?>"
                           class="notes-list-item <?= ($activeNote && $activeNote['id'] == $n['id']) ? 'is-active' : '' ?>">
                            <span class="notes-list-emoji"><?= $n['emoji'] ?: '📝' ?></span>
                            <span class="notes-list-title"><?= htmlspecialchars($n['title']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <!-- Página activa (edición inline) -->
    <article class="notion-page" <?= $activeNote ? 'data-id="' . $activeNote['id'] . '"' : '' ?>>
        <?php if (!$activeNote): ?>
            <div class="notion-empty">
                <h2>Tus notas</h2>
                <p>Selecciona una nota en la izquierda o <a href="/notes/create">crea una nueva</a>.</p>
            </div>
        <?php else: ?>
            <header class="notion-page-head">
                <div class="notion-page-cover" id="coverEl" style="background-color: <?= htmlspecialchars($activeNote['color']) ?>">
                    <div class="cover-actions">
                        <button type="button" class="cover-btn" id="changeColorBtn" title="Cambiar color de portada">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
                            <span>Color</span>
                        </button>
                    </div>
                    <div class="color-picker-floating" id="colorPickerFloat" hidden>
                        <?php
                        $colors = ['#ffffff','#fef9c3','#dbeafe','#dcfce7','#fce7f3','#f3e8ff','#ffedd5','#e5e7eb'];
                        foreach ($colors as $c): ?>
                            <button type="button" class="color-dot" data-color="<?= $c ?>"
                                    style="background: <?= $c ?>"
                                    <?= $activeNote['color'] === $c ? 'data-active="1"' : '' ?>></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="notion-page-emoji-wrap">
                    <button type="button" class="notion-page-emoji emoji-btn" id="emojiBtn" data-emoji="<?= $activeNote['emoji'] ?: '📝' ?>"><?= $activeNote['emoji'] ?: '📝' ?></button>
                    <div class="emoji-picker" id="emojiPicker" hidden>
                        <?php
                        $emojis = ['📝','📌','💡','✅','🚀','🎯','📊','🐛','🌟','📅','💻','📚','🔥','⚡','🎨','🎵','🍕','☕','🌙','🏠','💼','📖','✏️','🗒️','📁','🔖'];
                        foreach ($emojis as $e): ?>
                            <button type="button" class="emoji-cell" data-emoji="<?= $e ?>"><?= $e ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <h1 class="notion-page-title"
                    contenteditable="true"
                    spellcheck="false"
                    data-field="title"
                    data-placeholder="Sin título"><?= htmlspecialchars($activeNote['title']) ?></h1>

                <div class="notion-page-meta">
                    <span class="save-status" id="saveStatus">Guardado</span>
                    <span class="meta-sep">·</span>
                    <span id="updatedAt">Actualizado <?= date('d/m/Y H:i', strtotime($activeNote['updated_at'])) ?></span>
                </div>

                <div class="notion-page-actions">
                    <button type="button" class="btn-sm" id="toggleEdit">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        <span id="toggleEditLabel">Editar contenido</span>
                    </button>
                    <a href="/notes/delete?id=<?= $activeNote['id'] ?>"
                       class="btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar nota?')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/></svg>
                        Eliminar
                    </a>
                </div>
            </header>

            <div class="notion-page-body">
                <!-- Vista renderizada (default) -->
                <div id="renderedContent" class="notion-rendered" data-raw="<?= htmlspecialchars($activeNote['content'] ?? '') ?>">
                    <?php if (trim($activeNote['content'] ?? '') === ''): ?>
                        <p class="notion-placeholder">Esta nota está vacía. Click en <strong>Editar contenido</strong> para empezar a escribir.</p>
                    <?php else: ?>
                        <?= Markdown::toHtml($activeNote['content']) ?>
                    <?php endif; ?>
                </div>

                <!-- Editor inline (oculto por default) -->
                <div id="editContent" class="notion-editor" hidden>
                    <div class="editor-toolbar" data-target="contentArea">
                        <button type="button" data-md="h1"        title="H1"><strong>H1</strong></button>
                        <button type="button" data-md="h2"        title="H2"><strong>H2</strong></button>
                        <button type="button" data-md="h3"        title="H3"><strong>H3</strong></button>
                        <span class="toolbar-sep"></span>
                        <button type="button" data-md="bold"      title="Negrita"><b>B</b></button>
                        <button type="button" data-md="italic"    title="Cursiva"><i>I</i></button>
                        <button type="button" data-md="strike"    title="Tachado"><s>S</s></button>
                        <button type="button" data-md="code"      title="Código">{ }</button>
                        <span class="toolbar-sep"></span>
                        <button type="button" data-md="ul"        title="Lista">•</button>
                        <button type="button" data-md="ol"        title="Numerada">1.</button>
                        <button type="button" data-md="check"     title="Checklist">☑</button>
                        <span class="toolbar-sep"></span>
                        <button type="button" data-md="quote"     title="Cita">"</button>
                        <button type="button" data-md="codeblock" title="Bloque código">⌗</button>
                        <button type="button" data-md="hr"        title="Divisor">―</button>
                        <button type="button" data-md="link"      title="Enlace">🔗</button>
                    </div>

                    <textarea id="contentArea"
                              class="notion-textarea"
                              data-field="content"
                              placeholder="Empieza a escribir..."><?= htmlspecialchars($activeNote['content'] ?? '') ?></textarea>
                </div>
            </div>
        <?php endif; ?>
    </article>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
