<?php
/** @var \App\Models\Rating[] $ratings */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main">
    <div class="section-heading">
        <h1>Hodnotenia</h1>
        <a class="btn btn-dark" href="<?= $link->url('rating.add') ?>">Pridať hodnotenie</a>
    </div>
    <?php if ($ratings === []): ?>
        <p>Zatiaľ nebolo pridané žiadne hodnotenie.</p>
    <?php else: ?>
        <div class="story-grid">
            <?php foreach ($ratings as $rating): ?>
                <?php $story = $rating->getStory(); ?>
                <article class="story-card">
                    <h2><a href="<?= $link->url('story.detail', ['id' => $rating->story_id]) ?>"><?= e($story?->title ?? 'Príbeh') ?></a></h2>
                    <p>Hodnotenie #<?= (int)$rating->id ?>: <strong><?= (int)$rating->score ?>/10</strong></p>
                    <div class="story-meta">
                        <a class="btn btn-light btn-small" href="<?= $link->url('rating.edit', ['id' => $rating->id]) ?>">Upraviť</a>
                        <form method="post" action="<?= $link->url('rating.delete') ?>">
                            <input type="hidden" name="id" value="<?= (int)$rating->id ?>">
                            <button class="btn btn-danger btn-small" type="submit">Vymazať</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
