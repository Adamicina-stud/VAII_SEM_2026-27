<?php
/** @var \App\Models\Story $story */
?>

<div class="story-detail-heading">
    <h1><?= e($story->title) ?></h1>

    <div class="story-detail-byline">
        <span><?= e($story->author) ?></span>

        <?php if ($story->createdAt): ?>
            <time datetime="<?= e(substr($story->createdAt, 0, 10)) ?>">
                <?= date('d. m. Y', strtotime($story->createdAt)) ?>
            </time>
        <?php endif; ?>
    </div>
</div>