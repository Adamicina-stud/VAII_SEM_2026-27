<?php
/** @var \App\Models\Story[] $stories */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main">
    <section class="stories-section" id="najnovsie">

        <h2>Príbehy na schválenie</h2>

        <?php if (empty($stories)): ?>
            <p>Momentálne žiadne príbehy nečakajú na schválenie.</p>
        <?php endif; ?>

        <div class="story-grid">

            <?php $cardContext = 'moderation'; ?>

            <?php foreach ($stories as $story): ?>

                <?php require __DIR__ . '/../Story/Partials/card.php'; ?>

            <?php endforeach; ?>

        </div>

    </section>
</main>