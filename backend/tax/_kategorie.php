<?php
   // Kategorien für den Filter auf der Startseite
   register_taxonomy('kategorie', 'project', [
       'labels' => [
           'name' => 'Kategorien',
           'singular_name' => 'Kategorie',
           'all_items' => 'Alle Kategorien',
           'add_new_item' => 'Neue Kategorie hinzufügen',
           'edit_item' => 'Kategorie bearbeiten',
           'update_item' => 'Kategorie updaten',
           'search_items' => 'Kategorie suchen',
           'not_found' => 'Keine Kategorie gefunden',
       ],
       'hierarchical' => true,
       'public' => false,
       'show_ui' => true,
       'show_admin_column' => true,
       'show_in_rest' => false,
   ]);
