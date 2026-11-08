<?php
/** @var \App\Models\Story[] $stories */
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
                <?php foreach ($stories as $story): ?>
                    <article class="story-card">
                        <h3>
                            <?= htmlspecialchars($story->title) ?>
                        </h3>

                        <p class="story-author">
                            <?= htmlspecialchars($story->author) ?>
                        </p>

                        <p class="story-preview">
                            <?= htmlspecialchars($story->content) ?>
                        </p>

                        <div class="story-meta">
                            <?php if ($story->createdAt): ?>
                                <time datetime="<?= htmlspecialchars(substr($story->createdAt, 0, 10)) ?>">
                                    <?= date('d. m. Y', strtotime($story->createdAt)) ?>
                                </time>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>


    <section class="stories-section" id="najlepsie"
             aria-labelledby="top-heading">

        <div class="section-heading">
            <h2 id="top-heading">Najobľúbenejšie príbehy</h2>
        </div>

        <div class="story-grid">
            <article class="story-card">
                <h3>Niečo pod posteľou</h3>
                <p class="story-author">DarkFox</p>
                <p class="story-preview">
                    Každú noc počúvala, ako niekto dýcha pod jej posteľou.
                </p>
                <div class="story-meta">
                    <span aria-label="Hodnotenia">☆ 42</span>
                    <span aria-label="Komentáre">● 13</span>
                    <time datetime="2026-09-28">28. 9. 2026</time>
                </div>
            </article>

            <article class="story-card">
                <h3>Na druhej strane zrkadla</h3>
                <p class="story-author">Raven</p>
                <p class="story-preview">
                    Odraz sa usmial o sekundu neskôr ako ona.
                </p>
                <div class="story-meta">
                    <span aria-label="Hodnotenia">☆ 36</span>
                    <span aria-label="Komentáre">● 9</span>
                    <time datetime="2026-09-12">12. 9. 2026</time>
                </div>
            </article>

            <article class="story-card">
                <h3>Vlak bez konečnej</h3>
                <p class="story-author">Vlk</p>
                <p class="story-preview">
                    Nastúpil na posledný spoj.
                    Žiadna stanica už neprichádzala.
                </p>
                <div class="story-meta">
                    <span aria-label="Hodnotenia">☆ 31</span>
                    <span aria-label="Komentáre">● 7</span>
                    <time datetime="2026-08-30">30. 8. 2026</time>
                </div>
            </article>
        </div>
    </section>


</main>
