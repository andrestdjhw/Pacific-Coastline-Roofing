<?php

/**
 * Portafolio (brief p. 24): proyectos con filtros Commercial / Residential y System.
 * Los singles viven en /projects/{slug}/; el hub es la página /projects/.
 */
function pcr_register_post_types() {
  register_post_type('pcr_project', array(
    'labels' => array(
      'name'          => 'Projects',
      'singular_name' => 'Project',
      'add_new_item'  => 'Add New Project',
      'edit_item'     => 'Edit Project',
    ),
    'public'        => true,
    'has_archive'   => false,
    'menu_icon'     => 'dashicons-building',
    'rewrite'       => array('slug' => 'projects', 'with_front' => false),
    'supports'      => array('title', 'editor', 'excerpt', 'thumbnail'),
    'show_in_rest'  => true,
  ));

  register_taxonomy('project_division', 'pcr_project', array(
    'labels'            => array('name' => 'Divisions', 'singular_name' => 'Division'),
    'hierarchical'      => true,
    'public'            => true,
    'rewrite'           => false,
    'show_admin_column' => true,
    'show_in_rest'      => true,
  ));

  register_taxonomy('roof_system', 'pcr_project', array(
    'labels'            => array('name' => 'Roof Systems', 'singular_name' => 'Roof System'),
    'hierarchical'      => true,
    'public'            => true,
    'rewrite'           => false,
    'show_admin_column' => true,
    'show_in_rest'      => true,
  ));
}

add_action('init', 'pcr_register_post_types');

/**
 * Galería de obra (fotos reales migradas del sitio actual).
 * Las fotos viven en la Biblioteca de medios; una foto aparece en la galería de /projects/
 * cuando tiene al menos una "Gallery Category". Términos iniciales: Roofing, Deck Waterproofing,
 * Slate Repair, Roof Repair y Recent Work (todas las fotos migradas).
 */
add_action('init', function () {
  register_taxonomy('pcr_gallery', 'attachment', array(
    'labels'                => array('name' => 'Gallery Categories', 'singular_name' => 'Gallery Category', 'menu_name' => 'Gallery Categories'),
    'hierarchical'          => true,
    'public'                => false,
    'show_ui'               => true,
    'show_admin_column'     => true,
    'show_in_rest'          => true,
    'rewrite'               => false,
    'update_count_callback' => '_update_generic_term_count', // Necesario para adjuntos (estado "inherit")
  ));
});

/**
 * Fotos de la galería para el componente ProjectGallery (más recientes primero).
 */
function pcr_gallery_photos() {
  $terms = get_terms(array('taxonomy' => 'pcr_gallery', 'hide_empty' => true));
  if (is_wp_error($terms) || !$terms) {
    return array('categories' => array(), 'photos' => array());
  }

  $ids = get_posts(array(
    'post_type'      => 'attachment',
    'post_status'    => 'inherit',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
    'tax_query'      => array(array('taxonomy' => 'pcr_gallery', 'operator' => 'EXISTS')),
  ));

  $photos = array();
  foreach ($ids as $id) {
    $thumb = wp_get_attachment_image_src($id, 'medium_large');
    $full  = wp_get_attachment_image_src($id, 'full');
    if (!$thumb || !$full) {
      continue;
    }
    $photos[] = array(
      'id'    => $id,
      'thumb' => $thumb[0],
      'full'  => $full[0],
      'w'     => $full[1],
      'h'     => $full[2],
      'alt'   => get_post_meta($id, '_wp_attachment_image_alt', true),
      'cats'  => wp_get_object_terms($id, 'pcr_gallery', array('fields' => 'slugs')),
    );
  }

  $categories = array();
  foreach ($terms as $term) {
    if ($term->slug !== 'recent-work') { // "Recent Work" equivale a "All"
      $categories[] = array('slug' => $term->slug, 'name' => $term->name);
    }
  }

  return array('categories' => $categories, 'photos' => $photos);
}

/**
 * Datos de la ficha de proyecto (número, ciudad y alcance). El sistema sale de la taxonomía Roof Systems.
 */
function pcr_project_meta_fields() {
  return array('number' => 'Project no. (e.g. 2026-0142)', 'city' => 'City', 'scope' => 'Scope (short)');
}

add_action('add_meta_boxes', function () {
  add_meta_box('pcr_project_file', 'Project file', function ($post) {
    wp_nonce_field('pcr_project_file', 'pcr_project_file_nonce');
    foreach (pcr_project_meta_fields() as $key => $label) {
      printf(
        '<p><label for="pcr_project_%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="pcr_project_%1$s" name="pcr_project_%1$s" value="%3$s"></p>',
        esc_attr($key), esc_html($label), esc_attr(get_post_meta($post->ID, 'pcr_project_' . $key, true))
      );
    }
  }, 'pcr_project', 'side');
});

add_action('save_post_pcr_project', function ($post_id) {
  if (!isset($_POST['pcr_project_file_nonce']) || !wp_verify_nonce(sanitize_key($_POST['pcr_project_file_nonce']), 'pcr_project_file') || !current_user_can('edit_post', $post_id)) {
    return;
  }
  foreach (array_keys(pcr_project_meta_fields()) as $key) {
    if (isset($_POST['pcr_project_' . $key])) {
      update_post_meta($post_id, 'pcr_project_' . $key, sanitize_text_field(wp_unslash($_POST['pcr_project_' . $key])));
    }
  }
});

/**
 * Argumentos de la ficha (template-parts/project-file.php) para un proyecto.
 */
function pcr_project_file_args($post_id) {
  $terms = function ($tax) use ($post_id) {
    $t = get_the_terms($post_id, $tax);
    return $t && !is_wp_error($t) ? implode(', ', wp_list_pluck($t, 'name')) : '';
  };
  return array(
    'photo'    => get_the_post_thumbnail($post_id, 'large', array('class' => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-105')),
    'number'   => (string) get_post_meta($post_id, 'pcr_project_number', true),
    'title'    => get_the_title($post_id),
    'division' => $terms('project_division'),
    'city'     => (string) get_post_meta($post_id, 'pcr_project_city', true),
    'system'   => $terms('roof_system'),
    'scope'    => (string) get_post_meta($post_id, 'pcr_project_scope', true),
    'url'      => get_permalink($post_id),
  );
}
