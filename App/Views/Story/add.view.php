<?php
/** @var \App\Models\Story[] $story */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main editor-main">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a><span aria-hidden="true">›</span>
        <span>Môj profil</span><span aria-hidden="true">›</span>
        <span aria-current="page">Nový príbeh</span>
    </nav>
    <h1>
        <?= $story->id
                ? 'Upraviť príbeh'
                : 'Vytvoriť nový príbeh' ?>
    </h1>

    <form id="story-form" method="post" action="<?= $link->url('story.save') ?>">
        <input type="hidden"
               name="id"
               value="<?= (int)($story->id ?? 0) ?>">
        <div class="form-row-title">
            <label for="story-title" class="field-label">Názov príbehu</label>
            <p class="story-status">Stav: <strong>Koncept</strong></p>
        </div>
        <input id="story-title" name="title" class="form-control" type="text" maxlength="120" required placeholder="Zadaj názov príbehu..." value="<?= htmlspecialchars($story->title, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-field">
            <label for="story-author" class="field-label field-label-content">
                Autor
            </label>
            <input id="story-author"
                   name="author"
                   class="form-control"
                   type="text"
                   maxlength="100"
                   required
                   placeholder="Meno autora..."
                   value="<?= htmlspecialchars($story->author, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <label for="story-content" class="field-label field-label-content">Obsah</label>
        <textarea id="story-content" name="content" class="form-control story-textarea" required placeholder="Napíš svoj príbeh..."><?= htmlspecialchars($story->content, ENT_QUOTES, 'UTF-8') ?></textarea>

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
