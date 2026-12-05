<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creepystories</title>
    <link rel="stylesheet" href="<?= $link->asset('css/styles.css') ?>?v=10">
    <script defer src="<?= $link->asset('js/story-editor.js') ?>?v=2"></script>
</head>
<body data-user-id="<?= $user->isLoggedIn()
        ? (int)$user->getId()
        : '' ?>">
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="<?= $link->url('home.index') ?>" aria-label="Creepystories – domov"><span>CREEPY</span>STORIES</a>
        <nav class="nav-links" aria-label="Hlavná navigácia">
            <a href="<?= $link->url('story.index') ?>#najnovsie">Príbehy</a>
            <?php if ($user->isLoggedIn()): ?>
                <a href="<?= $link->url('story.add') ?>">
                    Nový príbeh
                </a>
                <a href="<?= $link->url('story.mine') ?>">
                    Moje príbehy
                </a>
            <?php endif; ?>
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

                <?php if ($user->isLoggedIn()): ?>

                    <span class="profile-label">
            <?= e($user->getName()) ?>
        </span>

                    <a class="text-button"
                       href="<?= $link->url('auth.logout') ?>">
                        Odhlásiť sa
                    </a>

                <?php else: ?>

                    <a class="text-button"
                       href="<?= $link->url('auth.login') ?>">
                        Prihlásiť sa
                    </a>

                    <a class="btn btn-dark btn-small"
                       href="<?= $link->url('auth.register') ?>">
                        Registrovať sa
                    </a>

                <?php endif; ?>

            </div>
            <details class="mobile-menu">
                <summary class="icon-button mobile-menu-toggle" aria-label="Otvoriť navigáciu" title="Menu">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </summary>
                <nav class="mobile-nav" aria-label="Mobilná navigácia">

                    <a href="<?= $link->url('story.index') ?>">Príbehy</a>
                    <?php if ($user->isLoggedIn()): ?>
                        <a href="<?= $link->url('story.add') ?>">
                            Nový príbeh
                        </a>
                        <a href="<?= $link->url('story.mine') ?>">
                            Moje príbehy
                        </a>
                    <?php endif; ?>
                    <a href="<?= $link->url('home.index') ?>">O stránke</a>

                    <?php if ($user->isLoggedIn()): ?>

                        <span class="mobile-profile-label">
                            <?= e($user->getName()) ?>
                        </span>

                        <a href="<?= $link->url('auth.logout') ?>">
                            Odhlásiť sa
                        </a>

                    <?php else: ?>

                        <a href="<?= $link->url('auth.login') ?>">
                            Prihlásiť sa
                        </a>

                        <a href="<?= $link->url('auth.register') ?>">
                                Registrovať sa
                        </a>

                    <?php endif; ?>

                </nav>
            </details>
        </div>
    </div>
</header>
<?= $contentHTML ?>
</body>
</html>
