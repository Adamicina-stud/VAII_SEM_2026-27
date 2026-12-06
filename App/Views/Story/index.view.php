<?php
/** @var \App\Models\Story[] $stories */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main">
    <section class="stories-section" id="najnovsie">

        <h2>Príbehy</h2>

        <div class="story-grid">

            <?php $cardContext = 'public'; ?>

            <?php foreach ($stories as $story): ?>

                <?php require __DIR__ . '/Partials/card.php'; ?>

            <?php endforeach; ?>

        </div>

    </section>
</main>