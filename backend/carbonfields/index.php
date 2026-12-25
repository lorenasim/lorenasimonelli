<?php
/**
 * Alles, was mit Carbon Fields zu tun hat, ist in diesem Ordner verwaltet.
 * Wenn ein neuer Post Type oder eine Taxonomie spezifische Carbon Fields
 * benötigen, kann eine neue Konfigurationsdatei in diesem Ordner erstellt
 * und in diese Datei importiert werden. Damit von Theme geladen wird, muss die Datei in der index.php dieses Ordners importiert werden.
 *
 * Dokumentation: https://docs.carbonfields.net/
 */

add_action('carbon_fields_register_fields', function () {
    require_once __DIR__ . '/_globals.php';
    require_once __DIR__ . '/_modules.php';
    require_once __DIR__ . '/_project.php';
});

// -> Script für die Standbild-Auswahl, nur beim Bearbeiten von Projekten
add_action('admin_enqueue_scripts', function () {
    if (get_current_screen()->id === 'project') {
        wp_enqueue_script('standbild', get_template_directory_uri() . '/backend/scripts/standbild.js', [], false, true);
    }
});
