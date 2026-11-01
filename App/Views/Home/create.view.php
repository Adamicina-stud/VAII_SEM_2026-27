<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main editor-main">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a><span aria-hidden="true">›</span>
        <span>Môj profil</span><span aria-hidden="true">›</span>
        <span aria-current="page">Nový príbeh</span>
    </nav>
    <h1 class="page-title">Vytvoriť nový príbeh</h1>

    <form id="story-form">
        <div class="form-row-title">
            <label for="story-title" class="field-label">Názov príbehu</label>
            <p class="story-status">Stav: <strong>Koncept</strong></p>
        </div>
        <input id="story-title" name="title" class="form-control" type="text" maxlength="120" placeholder="Zadaj názov príbehu...">
        <label for="story-content" class="field-label field-label-content">Obsah</label>
        <textarea id="story-content" name="content" class="form-control story-textarea" placeholder="Napíš svoj príbeh..."></textarea>
        <div class="form-footer">
            <button class="btn btn-light" type="button">Uložiť</button>
            <button class="btn btn-light" type="button">Odoslať na schválenie</button>
        </div>
    </form>
</main>
