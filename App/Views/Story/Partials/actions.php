<?php
/** @var \App\Models\Story $story */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="story-detail-actions">
    <a href="<?= $link->url('story.edit', ['id' => $story->id]) ?>">Upraviť</a>
    <form method="post" action="<?= $link->url('story.delete') ?>">
        <?php require __DIR__ . '/../../Partials/csrf.php'; ?>
        <input type="hidden" name="id" value="<?= (int) $story->id ?>">
        <button type="submit">Vymazať</button>
    </form>
</div>