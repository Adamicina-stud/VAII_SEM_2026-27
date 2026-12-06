<?php
/** @var \App\Models\Story $story */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main story-detail-main">

    <div class="story-detail-top">

        <a class="story-back-link"
           href="<?= $link->url('story.index') ?>">
            ← Všetky príbehy
        </a>

        <?php if ($user->isLoggedIn()
        && (
                $user->isAdmin()
                || $story->userId === $user->getId()
        )): ?>
        <?php require __DIR__ . '/Partials/actions.php'; ?>
        <?php endif; ?>

    </div>

    <article class="story-detail">

        <div class="story-detail-header">

            <?php require __DIR__ . '/Partials/heading.php'; ?>

            <?php require __DIR__ . '/Partials/rating.php'; ?>

        </div>

        <?php require __DIR__ . '/Partials/content.php'; ?>

    </article>

</main>