<?php
/** @var \App\Models\Story[] $stories */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main">
    <section class="stories-section" id="najnovsie">
        <h2>Príbehy</h2>

        <div class="story-grid">
            <?php foreach ($stories as $story): ?>
                <article class="story-card">
                    <h3><?= htmlspecialchars($story->title) ?></h3>

                    <p class="story-author">
                        <?= htmlspecialchars($story->author) ?>
                    </p>

                    <p class="story-preview">
                        <?= htmlspecialchars($story->content) ?>
                    </p>

                    <div class="story-meta">
                        <a class="btn btn-dark btn-small"
                           href="<?= $link->url('story.edit', ['id' => $story->id]) ?>">
                            Upraviť
                        </a>

                        <form method="post"
                              action="<?= $link->url('story.delete') ?>">
                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$story->id ?>">

                            <button type="submit" class="btn btn-danger btn-small">
                                Vymazať
                            </button>
                        </form>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
