<?php
/** @var \App\Models\Story[] $stories */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main">
    <section class="stories-section" id="najnovsie">
        <h2>Moje príbehy</h2>

        <?php if (empty($stories)): ?>
            <p>Zatiaľ nemáš žiadne príbehy.</p>
        <?php endif; ?>

        <div class="story-grid">
            <?php foreach ($stories as $story): ?>
                <article class="story-card">
                    <div class="story-card-heading">
                        <h3>
                            <a href="<?= $link->url('story.detail', ['id' => $story->id]) ?>">
                                <?= e($story->title) ?>
                            </a>
                        </h3>

                        <span class="story-status story-status-<?= e($story->status) ?>">
                            <?= match ($story->status) {
                                'draft' => 'Koncept',
                                'pending' => 'Čaká na schválenie',
                                'published' => 'Publikovaný',
                                'rejected' => 'Zamietnutý',
                                default => 'Neznámy stav'
                            } ?>
                        </span>
                    </div>

                    <p class="story-author">
                        <?= htmlspecialchars($story->author) ?>
                    </p>

                    <p class="story-preview">
                        <?= htmlspecialchars($story->content) ?>
                    </p>

                    <div class="story-actions">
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

                    <?php $average = $story->getAverageRating(); ?>
                    <div class="story-meta">
                        <span aria-label="Priemerné hodnotenie" title="Počet hodnotení: <?= count($story->getRatings()) ?>">☆ <?= $average === null ? '0' : number_format($average, 1, ',', '') ?></span>
                        <span aria-label="Komentáre" title="Počet komentárov (zatiaľ statický)">● 0</span>
                        <?php if ($story->createdAt): ?>
                            <time datetime="<?= htmlspecialchars(substr($story->createdAt, 0, 10)) ?>">
                                <?= date('d. m. Y', strtotime($story->createdAt)) ?>
                            </time>
                        <?php endif; ?>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
