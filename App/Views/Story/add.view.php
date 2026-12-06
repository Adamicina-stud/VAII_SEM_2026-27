<?php
/** @var \App\Models\Story $story */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main editor-main">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span aria-hidden="true">›</span>

        <a href="<?= $link->url('story.mine') ?>">Moje príbehy</a>
        <span aria-hidden="true">›</span>

        <span aria-current="page">
        <?= $story->id ? 'Upraviť príbeh' : 'Nový príbeh' ?>
    </span>
    </nav>
    <h1>
        <?= $story->id
                ? 'Upraviť príbeh'
                : 'Vytvoriť nový príbeh' ?>
    </h1>

    <form id="story-form" data-story-editor method="post" action="<?= $link->url('story.save') ?>">
        <?php require __DIR__ . '/../Partials/csrf.php'; ?>
        <input type="hidden"
               name="id"
               value="<?= (int)($story->id ?? 0) ?>">
        <div class="form-row-title">
            <label for="story-title" class="field-label">Názov príbehu</label>
            <span class="story-status story-status-<?= e($story->status) ?>">
                <?= e($story->getStatusLabel()) ?>
            </span>
        </div>
        <input id="story-title" name="title" class="form-control" type="text" maxlength="120" required placeholder="Zadaj názov príbehu..." value="<?= htmlspecialchars($story->title, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-field">
            <span class="field-label field-label-content">
                Autor
            </span>
            <p class="story-author">
                <?= e($story->author) ?>
            </p>
        </div>
        <label for="story-content" class="field-label field-label-content">Obsah</label>
        <?php if (!empty($error)): ?>
            <p role="alert"><?= e($error) ?></p>
        <?php endif; ?>
        <div class="editor-toolbar" data-editor-controls hidden>
            <div class="editor-tools" aria-label="Formátovanie">
                <button type="button" data-format="bold" title="Tučné"><strong>B</strong></button>
                <button type="button" data-format="italic" title="Kurzíva"><em>I</em></button>
                <button type="button" data-format="heading">Nadpis</button>
                <button type="button" data-format="quote">Citácia</button>
                <button type="button" data-format="list">Zoznam</button>
                <button type="button" data-format="numbered">1. Zoznam</button>
                <button type="button" data-format="link">Odkaz</button>
            </div>
            <div class="editor-tools" aria-label="Režim editora">
                <button type="button" data-mode="edit">Editor</button>
                <button type="button" data-mode="both">Oboje</button>
                <button type="button" data-mode="preview">Náhľad</button>
            </div>
        </div>
        <div class="editor-panes" data-editor-panes>
        <textarea id="story-content" name="content" class="form-control story-textarea" required placeholder="Napíš svoj príbeh..."><?= htmlspecialchars($story->content, ENT_QUOTES, 'UTF-8') ?></textarea>
            <div class="editor-preview markdown-content" data-preview hidden aria-label="Náhľad príbehu"></div>
        </div>
        <div class="editor-meta" data-editor-controls hidden>
            <span data-stats></span>
            <span data-draft-status role="status"></span>
            <button type="button" data-restore hidden>Obnoviť koncept</button>
            <button type="button" data-discard hidden>Zahodiť koncept</button>
        </div>

        <div class="form-footer">
            <button class="btn btn-light"
                    type="submit"
                    name="story_action"
                    value="draft">
                Uložiť
            </button>

            <button class="btn btn-light"
                    type="submit"
                    name="story_action"
                    value="pending">
                Odoslať na schválenie
            </button>
        </div>

    </form>
</main>
