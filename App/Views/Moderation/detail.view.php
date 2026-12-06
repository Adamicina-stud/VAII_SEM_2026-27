<?php
/** @var \App\Models\Story $story */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="site-main story-detail-main">

    <div class="story-detail-top">
        <a class="story-back-link"
           href="<?= $link->url('moderation.index') ?>">
            ← Príbehy na schválenie
        </a>
    </div>

    <article class="story-detail">

        <div class="story-detail-header">
            <?php require __DIR__ . '/../Story/Partials/heading.php'; ?>
        </div>

        <div class="moderation-panel">
            <h2>Moderovanie príbehu</h2>

            <p>Príbeh čaká na schválenie.</p>

            <form method="post"
                  action="<?= $link->url('moderation.decide') ?>">

                <?php require __DIR__ . '/../Partials/csrf.php'; ?>

                <input type="hidden"
                       name="id"
                       value="<?= (int)$story->id ?>">

                <input type="hidden"
                       name="reviewed_version"
                       value="<?= e(hash('sha256', serialize([
                           $story->title,
                           $story->content
                       ]))) ?>">

                <button type="submit"
                        class="btn btn-approve"
                        name="decision"
                        value="published">
                    Schváliť príbeh
                </button>

                <button type="submit"
                        class="btn btn-danger"
                        name="decision"
                        value="rejected">
                    Zamietnuť príbeh
                </button>

            </form>
        </div>

        <?php require __DIR__ . '/../Story/Partials/content.php'; ?>

    </article>

</main>