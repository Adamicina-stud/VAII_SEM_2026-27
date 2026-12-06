<?php
/** @var \App\Models\Story $story */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $cardContext */

$showStatus = in_array(
    $cardContext,
    ['mine', 'moderation'],
    true
);

$isModeration = $cardContext === 'moderation';

$showActions = in_array(
        $cardContext,
        ['public', 'mine'],
        true
    ) && $user->isLoggedIn()
    && (
        $user->isAdmin()
        || $story->userId === $user->getId()
    );

$detailUrl = $link->url(
    $isModeration ? 'moderation.detail' : 'story.detail',
    ['id' => $story->id]
);

$average = $story->getAverageRating();
?>


<article class="story-card">

    <div class="<?= $showStatus
        ? 'story-card-heading'
        : 'story-card-title' ?>">

        <h3>
            <a href="<?= $detailUrl ?>">
                <?= e($story->title) ?>
            </a>
        </h3>

        <?php if ($showStatus): ?>

            <span class="story-status story-status-<?= e($story->status) ?>">
                <?= e($story->getStatusLabel()) ?>
            </span>

        <?php endif; ?>

    </div>

    <p class="story-author">
        <?= e($story->author) ?>
    </p>

    <p class="story-preview">
        <?= e($story->content) ?>
    </p>

    <?php if ($isModeration): ?>

        <div class="story-actions">
            <a class="btn btn-dark btn-small"
               href="<?= $detailUrl ?>">
                Skontrolovať príbeh
            </a>
        </div>

    <?php elseif ($showActions): ?>

        <div class="story-actions">

            <a class="btn btn-dark btn-small"
               href="<?= $link->url('story.edit', [
                   'id' => $story->id
               ]) ?>">
                Upraviť
            </a>

            <form method="post"
                  action="<?= $link->url('story.delete') ?>">
                <?php require __DIR__ . '/../../Partials/csrf.php'; ?>

                <input type="hidden"
                       name="id"
                       value="<?= (int)$story->id ?>">

                <button type="submit"
                        class="btn btn-danger btn-small">
                    Vymazať
                </button>

            </form>

        </div>

    <?php endif; ?>

    <div class="story-meta">

        <span aria-label="Priemerné hodnotenie"
              title="Počet hodnotení: <?= count($story->getRatings()) ?>">
            ☆ <?= $average === null
                ? '0'
                : number_format($average, 1, ',', '') ?>
        </span>

        <span aria-label="Komentáre"
              title="Počet komentárov (zatiaľ statický)">
            ● 0
        </span>

        <?php if ($story->createdAt): ?>

            <time datetime="<?= e(substr($story->createdAt, 0, 10)) ?>">
                <?= date('d. m. Y', strtotime($story->createdAt)) ?>
            </time>

        <?php endif; ?>

    </div>

</article>

