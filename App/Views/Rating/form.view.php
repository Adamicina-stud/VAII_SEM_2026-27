<?php
/** @var \App\Models\Rating $rating */
/** @var \App\Models\Story[] $stories */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main editor-main">
    <h1><?= $rating->id ? 'Upraviť hodnotenie' : 'Pridať hodnotenie' ?></h1>
    <?php if ($errors !== []): ?>
        <div class="rating-errors" role="alert">
            <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($stories === []): ?>
        <p>Najprv vytvor príbeh, ktorý bude možné ohodnotiť.</p>
        <a href="<?= $link->url('story.add') ?>">Vytvoriť príbeh</a>
    <?php else: ?>
        <form method="post" action="<?= $link->url('rating.save') ?>">
            <input type="hidden" name="id" value="<?= (int)$rating->id ?>">
            <label class="field-label" for="rating-story">Príbeh</label>
            <select class="form-control" id="rating-story" name="story_id" required>
                <option value="">Vyber príbeh</option>
                <?php foreach ($stories as $story): ?>
                    <option value="<?= (int)$story->id ?>" <?= $rating->story_id === $story->id ? 'selected' : '' ?>><?= e($story->title) ?> — <?= e($story->author) ?> (#<?= (int)$story->id ?>)</option>
                <?php endforeach; ?>
            </select>
            <label class="field-label field-label-content" for="rating-score">Hodnotenie (1–10)</label>
            <select class="form-control" id="rating-score" name="score" required>
                <option value="">Vyber hodnotenie</option>
                <?php for ($score = 1; $score <= 10; $score++): ?>
                    <option value="<?= $score ?>" <?= $rating->score === $score ? 'selected' : '' ?>><?= $score ?>/10</option>
                <?php endfor; ?>
            </select>
            <div class="form-footer">
                <button class="btn btn-dark" type="submit">Uložiť hodnotenie</button>
                <a class="btn btn-light" href="<?= $link->url('rating.index') ?>">Zrušiť</a>
            </div>
        </form>
    <?php endif; ?>
</main>
