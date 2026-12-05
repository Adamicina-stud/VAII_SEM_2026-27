<?php
/** @var \App\Models\Story $story */
/** @var \App\Models\Rating[] $ratings */
/** @var \App\Models\Rating|null $myRating */
/** @var \Framework\Auth\AppUser $user */
/** @var float|null $average */
/** @var string $csrfToken */
/** @var string|null $ratingError */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main story-detail-main">
    <div class="story-detail-top">
        <a class="story-back-link" href="<?= $link->url('story.index') ?>">← Všetky príbehy</a>
        <?php if ($user->isLoggedIn()
        && (
                $user->isAdmin()
                || $story->userId === $user->getId()
        )): ?>
        <div class="story-detail-actions">
            <a href="<?= $link->url('story.edit', ['id' => $story->id]) ?>">Upraviť</a>
            <form method="post" action="<?= $link->url('story.delete') ?>">
                <input type="hidden" name="id" value="<?= (int) $story->id ?>">
                <button type="submit">Vymazať</button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <article class="story-detail">
        <div class="story-detail-header">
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
            <div class="story-detail-rating-controls">
                <div class="story-detail-average" aria-label="Priemerné hodnotenie">
                    <strong>☆ <?= $average === null ? '0' : number_format($average, 1, ',', '') ?>/10</strong>
                    <span>(<?= count($ratings) ?> <?= count($ratings) === 1 ? 'hodnotenie' : (count($ratings) >= 2 && count($ratings) <= 4 ? 'hodnotenia' : 'hodnotení') ?>)</span>
                </div>
                <?php if ($user->isLoggedIn()
                && $story->status === 'published'): ?>
                    <details class="story-rating-details" id="hodnotenie" <?= $ratingError ? 'open' : '' ?>>
                        <summary class="story-rating-summary">
                            <span aria-hidden="true">
                                <?= $myRating !== null ? '★' : '☆' ?>
                            </span>

                                                        <span class="story-rating-label">
                                <?= $myRating !== null
                                        ? 'Upraviť hodnotenie'
                                        : 'Ohodnotiť príbeh' ?>
                            </span>
                            <span aria-hidden="true" class="story-rating-chevron"></span>
                        </summary>
                        <div class="story-rating-panel">
                            <h2>
                                <?= $myRating !== null
                                        ? 'Upraviť hodnotenie'
                                        : 'Ohodnotiť príbeh' ?>
                            </h2>
                            <?php if ($ratingError): ?>
                                <p class="rating-errors" role="alert"><?= e($ratingError) ?></p>
                            <?php endif; ?>
                            <form method="post" action="<?= $link->url('rating.saveInline') ?>">
                                <input type="hidden" name="story_id" value="<?= (int) $story->id ?>">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <fieldset class="story-rating-fieldset">
                                    <legend>Vyber hodnotenie od 1 do 10</legend>
                                    <div class="story-rating-stars">
                                        <?php for ($score = 10; $score >= 1; $score--): ?>
                                            <input class="visually-hidden"
                                                   type="radio"
                                                   id="score-<?= $score ?>"
                                                   name="score"
                                                   value="<?= $score ?>"
                                                    <?= $myRating?->score === $score ? 'checked' : '' ?>
                                                   required
                                                   aria-label="<?= $score ?> z 10">
                                            <label for="score-<?= $score ?>" title="<?= $score ?>/10"><span class="visually-hidden"><?= $score ?>/10</span></label>
                                        <?php endfor; ?>
                                    </div>
                                </fieldset>
                                <button class="btn btn-dark story-rating-save" type="submit">Uložiť hodnotenie</button>
                            </form>
                        </div>
                    </details>
                    <?php if ($myRating !== null): ?>
                        <span class="story-my-rating">
                            Tvoje hodnotenie: <?= (int)$myRating->score ?>/10
                        </span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="story-full-content markdown-content" data-markdown><?= e($story->content) ?></div>
    </article>
</main>
