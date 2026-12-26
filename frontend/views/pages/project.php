<?php 
$project = get_project_by_id(get_the_ID());
?>

<main data-page="project">
    <!-- Titel links, Credits rechts -->
    <div class="project-head">
        <div>
            <h1 class="title"><?= with_dot($project['title']) ?></h1>
            <p class="bereich_title"><?= $project['bereich_title'] ?></p>
        </div>

        <?php if ($project['credits']) : ?>
            <dl class="credits">
                <?php foreach ($project['credits'] as $credit) : ?>
                    <div class="credit">
                        <dt><?= $credit['rolle'] ?></dt>
                        <dd><?= nl2br($credit['person']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </div>

    <section class="project-hero">
        <?php if ($project['video'] && !empty($project['video']['src'])) : ?>
            <!-- Video: zuerst Standbild mit Play-Button, beim Klick startet das Video mit Ton -->
            <div class="project-player" data-player>
                <video class="hero-media" preload="metadata" playsinline>
                    <source src="<?= esc_url($project['video']['src']) ?>#t=<?= $project['standbild'] ?>" type="video/mp4">
                </video>
                <button class="play-button" type="button" aria-label="Video abspielen">
                    <span aria-hidden="true"></span>
                </button>
            </div>
        <?php elseif ($project['image']) : ?>
            <img class="hero-media" src="<?= esc_url($project['image']['src']) ?>" alt="<?= esc_attr($project['image']['alt']) ?>">
        <?php endif; ?>
    </section>

    <span class="divider" aria-hidden="true"></span>

    <h2 class="behind-title">Behind the project.</h2>

    <div class="project-content">
        <?= wpautop($project['text_story']) ?>
    </div>

    <?php if ($project['galerie']) : ?>
        <div class="project-gallery">
            <?php foreach ($project['galerie'] as $image) : ?>
                <a href="<?= $image['src_gross'] ?>">
                    <img src="<?= $image['src'] ?>" alt="<?= $image['alt'] ?>">
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Grossansicht, öffnet sich beim Klick auf ein Bild -->
        <dialog class="lightbox">
            <img src="" alt="">
            <button type="button" aria-label="Schliessen">×</button>
        </dialog>
    <?php endif; ?>
</main>
