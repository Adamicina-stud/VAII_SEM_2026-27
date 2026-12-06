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
                    <?php require __DIR__ . '/../../Partials/csrf.php'; ?>
                    <input type="hidden" name="story_id" value="<?= (int) $story->id ?>">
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