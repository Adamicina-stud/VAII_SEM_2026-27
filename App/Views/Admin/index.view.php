
<?php
/** @var \App\Models\User[] $users */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $csrfToken */

$roles = [
        'user' => 'Používateľ',
        'moderator' => 'Moderátor',
        'admin' => 'Administrátor'
];
?>

<main class="site-main">

    <h1>Administrácia</h1>

    <div class="admin-links">
        <a class="btn btn-dark"
           href="<?= $link->url('rating.index') ?>">
            Správa hodnotení
        </a>

        <a class="btn btn-dark"
           href="<?= $link->url('moderation.index') ?>">
            Moderácia príbehov
        </a>
    </div>

    <h2>Používatelia</h2>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Používateľské meno</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th>Akcia</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($users as $account): ?>

                <tr>
                    <td><?= (int)$account->id ?></td>

                    <td><?= e($account->username) ?></td>

                    <td><?= e($account->email) ?></td>

                    <?php if ($account->id === $user->getId()): ?>

                        <td><?= e($roles[$account->role]) ?></td>
                        <td>Vlastný účet</td>

                    <?php else: ?>

                        <td colspan="2">
                            <form class="admin-role-form"
                                  method="post"
                                  action="<?= $link->url('admin.changeRole') ?>">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int)$account->id ?>">

                                <?php require __DIR__ . '/../Partials/csrf.php'; ?>

                                <select class="form-control"
                                        name="role"
                                        aria-label="Rola používateľa">

                                    <?php foreach ($roles as $value => $label): ?>

                                        <option value="<?= e($value) ?>"
                                                <?= $account->role === $value
                                                        ? 'selected'
                                                        : '' ?>>

                                            <?= e($label) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <button class="btn btn-dark btn-small"
                                        type="submit">
                                    Uložiť
                                </button>

                            </form>
                        </td>

                    <?php endif; ?>

                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</main>
