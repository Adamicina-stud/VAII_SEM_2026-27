<?php
/** @var \App\Models\Story[] $stories */
/** @var \App\Models\Story[] $topStories */
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="site-main">
    <section class="hero" aria-labelledby="welcome-title">
        <div class="hero-art" aria-hidden="true">
            <svg viewBox="0 0 440 210"><circle cx="105" cy="53" r="18" fill="#b9b9b9"/><path d="M14 180 110 83l64 62 76-85 158 120Z" fill="#b9b9b9"/></svg>
        </div>
        <div class="hero-copy">
            <h1 id="welcome-title">VITAJTE</h1>
            <p>Miesto pre vaše najtemnejšie túžby.</p>
            <button class="btn btn-dark" type="button">Náhodný príbeh</button>
        </div>
    </section>


    <section class="stories-section" id="najnovsie"
             aria-labelledby="newest-heading">

        <div class="section-heading">
            <h2 id="newest-heading">Najnovšie príbehy</h2>

            <a href="<?= $link->url('story.index') ?>">
                Všetky príbehy →
            </a>
        </div>

        <?php if (empty($stories)): ?>
            <p>Zatiaľ tu nie sú žiadne príbehy.</p>
        <?php else: ?>
            <div class="story-grid">

                <?php $cardContext = 'home'; ?>

                <?php foreach ($stories as $story): ?>

                    <?php require __DIR__ . '/../Story/Partials/card.php'; ?>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>
    </section>


    <section class="stories-section" id="najlepsie"
             aria-labelledby="top-heading">
        <div class="section-heading">
            <h2 id="top-heading">Najobľúbenejšie príbehy</h2>
        </div>

        <?php if (empty($topStories)): ?>
            <p>Zatiaľ tu nie sú žiadne príbehy.</p>
        <?php else: ?>
            <div class="story-grid">

                <?php $cardContext = 'home'; ?>

                <?php foreach ($topStories as $story): ?>

                    <?php require __DIR__ . '/../Story/Partials/card.php'; ?>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>
    </section>

</main>
