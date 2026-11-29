<?php
/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creepystories</title>
    <link rel="stylesheet" href="<?= $link->asset('css/styles.css') ?>?v=5">
    <script defer src="<?= $link->asset('js/story-editor.js') ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="<?= $link->url('home.index') ?>" aria-label="Creepystories – domov"><span>CREEPY</span>STORIES</a>
        <nav class="nav-links" aria-label="Hlavná navigácia">
            <a href="<?= $link->url('story.index') ?>#najnovsie">Príbehy</a>
            <a href="<?= $link->url('story.add') ?>">Nový príbeh</a>
            <a href="<?= $link->url('home.index') ?>">O stránke</a>
        </nav>
        <div class="header-actions">
            <details class="search-details">
                <summary class="icon-button" aria-label="Otvoriť vyhľadávanie" title="Vyhľadávanie">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.7"/><path d="m16 16 5 5"/></svg>
                </summary>
                <div class="search-bar">
                    <form action="<?= $link->url('home.index') ?>" method="get" role="search">
                        <label for="story-search">Hľadať príbeh</label>
                        <div class="search-form-row">
                            <input id="story-search" name="q" type="search" placeholder="Názov príbehu alebo autor…" autocomplete="off">
                            <button class="btn btn-dark" type="submit">Hľadať</button>
                        </div>
                    </form>
                </div>
            </details>
            <div class="auth-guest">
                <button class="text-button" type="button">Prihlásiť sa</button>
                <button class="btn btn-dark btn-small" type="button">Registrovať sa</button>
            </div>
            <details class="mobile-menu">
                <summary class="icon-button mobile-menu-toggle" aria-label="Otvoriť navigáciu" title="Menu">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </summary>
                <nav class="mobile-nav" aria-label="Mobilná navigácia">
                    <a href="<?= $link->url('story.index') ?>">Príbehy</a>
                    <a href="<?= $link->url('story.add') ?>">Nový príbeh</a>
                    <a href="<?= $link->url('home.index') ?>">O stránke</a>
                    <button type="button">Prihlásiť sa</button>
                    <button type="button">Registrovať sa</button>
                </nav>
            </details>
        </div>
    </div>
</header>
<?= $contentHTML ?>
</body>
</html>
