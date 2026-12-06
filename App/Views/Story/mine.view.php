<?php
/** @var \App\Models\Story[] $stories */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main">
    <section class="stories-section" id="najnovsie">

        <h2>Moje príbehy</h2>

        <?php if (empty($stories)): ?>
            <p>Zatiaľ nemáš žiadne príbehy.</p>
        <?php endif; ?>

        <div class="story-grid">

            <?php $cardContext = 'mine'; ?>

            <?php foreach ($stories as $story): ?>

                <?php require __DIR__ . '/Partials/card.php'; ?>

            <?php endforeach; ?>

        </div>

    </section>
</main>