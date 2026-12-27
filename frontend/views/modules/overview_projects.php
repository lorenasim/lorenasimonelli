<?php
$data = $args['data'] ?? [];

// Nur Kategorien anzeigen, zu denen es Projekte gibt
$kategorien = wp_get_object_terms($data['selection'], 'kategorie');
?>

<section data-module="overview_projects" id="work">
    <div class="intro">
        <img class="title_section" src="<?= $data['title_section']['src'] ?>" alt="<?= $data['title_section']['alt'] ?>">
        <?php if (!empty($data['subline'])) : ?>
            <p class="subline"><?= $data['subline'] ?></p>
        <?php endif; ?>
    </div>

    <div class="content">
        <?php if ($kategorien) : ?>
            <div class="filter">
                <button type="button" class="active" data-filter="">Alle.</button>
                <?php foreach ($kategorien as $kategorie) : ?>
                    <button type="button" data-filter="<?= $kategorie->slug ?>"><?= with_dot($kategorie->name) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="projects">
            <?php foreach ($data['selection'] as $project_id) : ?>
                <?php get_template_part('frontend/views/teaser/project', null, ['id' => $project_id]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
