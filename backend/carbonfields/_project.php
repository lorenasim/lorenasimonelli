
<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', 'Projekt')
    ->where('post_type', '=', 'project')
    ->add_fields([
        Field::make('image', 'image', 'Bild (für Projekte ohne Video)'),

        Field::make('file', 'video', 'Video (optional – wird auf der Projektseite per Klick abgespielt)')
            ->set_type('video'),

        // Standbild: Video im Backend anhalten, die Sekunde wird übernommen (backend/scripts/standbild.js)
        Field::make('html', 'standbild_auswahl')
            ->set_html('<button type="button" class="button" id="standbild-button">Standbild auswählen</button>
                <video id="standbild-video" controls muted style="display: none; max-width: 500px; margin-top: 10px;"></video>'),

        Field::make('text', 'standbild', 'Standbild bei Sekunde')
            ->set_attribute('type', 'number')
            ->set_attribute('min', 0)
            ->set_attribute('step', '0.1')
            ->set_default_value(0.1),

        Field::make('text', 'title', 'Titel')
            ->set_required(),

        Field::make('text', 'bereich_title', 'Bereich')
            ->set_required(),

        Field::make('text', 'behind_title', 'Titel Behind the project')
            ->set_required(),

        Field::make('rich_text', 'text_story', 'Text Story')
            ->set_required(),

        // Wer hat welche Rolle übernommen (Tabelle neben dem Titel)
        Field::make('complex', 'credits', 'Credits')
            ->add_fields([
                Field::make('text', 'rolle', 'Rolle')->set_required()->set_width(50),
                Field::make('text', 'person', 'Name')->set_required()->set_width(50),
            ])
            ->set_header_template('<% if (rolle) { %><%- rolle %><% } %>'),

        Field::make('media_gallery', 'galerie', 'Galerie (unter der Story)')
            ->set_type('image'),
    ]);
