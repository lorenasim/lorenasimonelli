<?php

function get_project_by_id(int $id): array {
    //collect data
    $title = get_the_title($id);
    $image_id = carbon_get_post_meta($id, 'image');
    $image = $image_id ? get_media_by_id($image_id, 'large') : false;

    // Hier holen wir die Video-ID und wandeln sie direkt in ein Media-Array um (wie bei den anderen Modulen)
    $video_id = carbon_get_post_meta($id, 'video');
    $video = $video_id ? get_media_by_id($video_id) : false;

    // Sekunde, die als Standbild gezeigt wird
    $standbild = (float) carbon_get_post_meta($id, 'standbild') ?: 0.1;

    $bereich_title = carbon_get_post_meta($id, 'bereich_title');
    $kategorien = wp_get_object_terms($id, 'kategorie', ['fields' => 'slugs']);
    $text_story = carbon_get_post_meta($id, 'text_story');
    $credits = carbon_get_post_meta($id, 'credits') ?: [];
    $galerie = array_map(function ($image_id) {
        $image = get_media_by_id($image_id, 'large');
        $image['src_gross'] = get_media_by_id($image_id, 'xl')['src'];
        return $image;
    }, carbon_get_post_meta($id, 'galerie') ?: []);
    $link = get_permalink($id);
    
    //return data
    return [
        'title' => $title,
        'image' => $image,
        'video' => $video, 
        'standbild' => $standbild,
        'bereich_title' => $bereich_title,
        'kategorien' => $kategorien,
        'text_story' => $text_story,
        'credits' => $credits,
        'galerie' => $galerie,
        'link' => $link
    ];
}
 