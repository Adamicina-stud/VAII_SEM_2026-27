<?php
/** @var array $errors */
/** @var string $username */
/** @var string $email */
/** @var string $csrfToken */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main auth-main">
    <section class="auth-panel">

        <h1>Registrácia</h1>
        <p class="auth-description">
            Vytvorte si účet a zdieľajte svoje príbehy.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="auth-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="auth-form"
              method="post"
              action="<?= $link->url('auth.register') ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($csrfToken) ?>">

            <div class="auth-field">
                <label for="username">Používateľské meno</label>
                <input class="form-control"
                       type="text"
                       id="username"
                       name="username"
                       value="<?= e($username) ?>"
                       minlength="3"
                       maxlength="50"
                       pattern="[a-zA-Z0-9_]{3,50}"
                       autocomplete="username"
                       required>
            </div>

            <div class="auth-field">
                <label for="email">E-mail</label>
                <input class="form-control"
                       type="email"
                       id="email"
                       name="email"
                       value="<?= e($email) ?>"
                       maxlength="255"
                       autocomplete="email"
                       required>
            </div>

            <div class="auth-field">
                <label for="password">Heslo</label>
                <input class="form-control"
                       type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="auth-field">
                <label for="password_confirm">
                    Potvrdenie hesla
                </label>
                <input class="form-control"
                       type="password"
                       id="password_confirm"
                       name="password_confirm"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>
            </div>

            <button class="btn btn-dark" type="submit">
                Registrovať sa
            </button>

        </form>

        <p class="auth-switch">
            Už máte účet?
            <a href="<?= $link->url('auth.login') ?>">
                Prihlásiť sa
            </a>
        </p>

    </section>
</main>
