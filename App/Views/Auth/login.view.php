<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('root');
?>

<main class="site-main auth-main">
    <section class="auth-panel">

        <h1>Prihlásenie</h1>
        <p class="auth-description">
            Prihláste sa do svojho účtu.
        </p>

        <?php if (!empty($message)): ?>
            <div class="auth-error" role="alert">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <form class="auth-form"
              method="post"
              action="<?= $link->url('auth.login') ?>">
            <?php require __DIR__ . '/../Partials/csrf.php'; ?>

            <div class="auth-field">
                <label for="username">
                    Používateľské meno
                </label>

                <input class="form-control"
                       type="text"
                       name="username"
                       id="username"
                       autocomplete="username"
                       placeholder="Používateľské meno"
                       required autofocus>
            </div>

            <div class="auth-field">
                <label for="password">Heslo</label>

                <input class="form-control"
                       type="password"
                       name="password"
                       id="password"
                       autocomplete="current-password"
                       placeholder="Heslo"
                       required>
            </div>

            <button class="btn btn-dark"
                    type="submit"
                    name="submit"
                    value="1">
                Prihlásiť sa
            </button>

        </form>
        <p class="auth-switch">
            Nemáte účet?
            <a href="<?= $link->url('auth.register') ?>">
                Registrovať sa
            </a>
        </p>

    </section>
</main>
