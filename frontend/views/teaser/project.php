<?php 
$id = $args['id'];
$project = get_project_by_id($id);
?>

<a href="<?= $project['link'] ?>" target="_self" class="project-link" data-kategorien="<?= implode(' ', $project['kategorien']) ?>">
    <h3><?= with_dot($project['title']) ?></h3>
    <div class="media">
        <?php if ($project['video'] && !empty($project['video']['src'])) : ?>
            <video class="image" src="<?= esc_url($project['video']['src']) ?>#t=<?= $project['standbild'] ?>" preload="metadata" muted playsinline></video>
            <span class="play" aria-hidden="true"></span>
        <?php elseif ($project['image']) : ?>
            <img class="image" src="<?= $project['image']['src'] ?>" alt="<?= $project['image']['alt'] ?>" loading="lazy">
        <?php endif; ?>
    </div>
</a>
