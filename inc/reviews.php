<?php

/**
 * Reseñas de clientes (Reviews).
 *
 * Brief p. 6, 24 y 28: no publicar testimonios sin autorización ni estrellas inventadas.
 * Por eso una reseña solo se muestra en el sitio si:
 *   - está publicada, y
 *   - tiene marcada la casilla "Permission to publish confirmed".
 * La calificación (estrellas) es opcional y solo debe llenarse si viene de la reseña original.
 *
 * Campos: título = nombre del cliente tal como autorizó mostrarlo; contenido = texto de la reseña.
 */

function pcr_register_reviews() {
  register_post_type('pcr_review', array(
    'labels' => array(
      'name'          => 'Reviews',
      'singular_name' => 'Review',
      'add_new_item'  => 'Add New Review',
      'edit_item'     => 'Edit Review',
      'enter_title_here' => 'Client name (as authorized)',
    ),
    'public'              => false,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'menu_icon'           => 'dashicons-format-quote',
    'supports'            => array('title', 'editor'),
    'exclude_from_search' => true,
  ));
}

add_action('init', 'pcr_register_reviews');

/**
 * Las reseñas son texto plano: se usa el editor clásico.
 */
add_filter('use_block_editor_for_post_type', function ($use, $post_type) {
  return $post_type === 'pcr_review' ? false : $use;
}, 10, 2);

function pcr_review_fields() {
  return array(
    'pcr_review_location' => 'City (optional)',
    'pcr_review_type'     => 'Project type (optional, e.g. Residential Roof Replacement)',
    'pcr_review_source'   => 'Source (e.g. Google, Yelp, Direct)',
  );
}

add_action('add_meta_boxes', function () {
  add_meta_box('pcr_review_details', 'Review details', 'pcr_review_meta_box', 'pcr_review', 'side');
});

function pcr_review_meta_box($post) {
  wp_nonce_field('pcr_review_save', 'pcr_review_nonce');

  foreach (pcr_review_fields() as $key => $label) {
    printf(
      '<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" id="%1$s" name="%1$s" value="%3$s" class="widefat"></p>',
      esc_attr($key),
      esc_html($label),
      esc_attr(get_post_meta($post->ID, $key, true))
    );
  }

  $rating = (int) get_post_meta($post->ID, 'pcr_review_rating', true);
  echo '<p><label for="pcr_review_rating"><strong>Rating (only if stated in the original review)</strong></label><br><select id="pcr_review_rating" name="pcr_review_rating" class="widefat">';
  echo '<option value="0">No rating</option>';
  for ($i = 5; $i >= 1; $i--) {
    printf('<option value="%1$d" %2$s>%1$d / 5</option>', $i, selected($rating, $i, false));
  }
  echo '</select></p>';

  $consent = get_post_meta($post->ID, 'pcr_review_consent', true);
  printf(
    '<p style="padding:8px;background:#fff8e5;border-left:3px solid #dba617"><label><input type="checkbox" name="pcr_review_consent" value="1" %s> <strong>Permission to publish confirmed</strong></label><br><small>Required. The review is hidden on the site until this is checked.</small></p>',
    checked($consent, '1', false)
  );
}

add_action('save_post_pcr_review', function ($post_id) {
  if (!isset($_POST['pcr_review_nonce']) || !wp_verify_nonce($_POST['pcr_review_nonce'], 'pcr_review_save')) {
    return;
  }
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }
  if (!current_user_can('edit_post', $post_id)) {
    return;
  }

  foreach (array_keys(pcr_review_fields()) as $key) {
    update_post_meta($post_id, $key, isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '');
  }

  $rating = isset($_POST['pcr_review_rating']) ? (int) $_POST['pcr_review_rating'] : 0;
  update_post_meta($post_id, 'pcr_review_rating', max(0, min(5, $rating)));
  update_post_meta($post_id, 'pcr_review_consent', isset($_POST['pcr_review_consent']) ? '1' : '');
});

/**
 * Columna de autorización en el listado del admin.
 */
add_filter('manage_pcr_review_posts_columns', function ($cols) {
  $cols['pcr_consent'] = 'Permission';
  return $cols;
});

add_action('manage_pcr_review_posts_custom_column', function ($col, $post_id) {
  if ($col === 'pcr_consent') {
    echo get_post_meta($post_id, 'pcr_review_consent', true) === '1' ? '✅ Confirmed' : '⛔ Hidden on site';
  }
}, 10, 2);

/**
 * Reseñas publicables (publicadas + con autorización).
 */
function pcr_get_reviews($limit = 6) {
  $query = new WP_Query(array(
    'post_type'      => 'pcr_review',
    'post_status'    => 'publish',
    'posts_per_page' => $limit,
    'no_found_rows'  => true,
    'meta_query'     => array(
      array('key' => 'pcr_review_consent', 'value' => '1'),
    ),
  ));

  $reviews = array();
  foreach ($query->posts as $post) {
    $reviews[] = array(
      'name'     => get_the_title($post),
      'text'     => wp_strip_all_tags($post->post_content),
      'location' => get_post_meta($post->ID, 'pcr_review_location', true),
      'type'     => get_post_meta($post->ID, 'pcr_review_type', true),
      'source'   => get_post_meta($post->ID, 'pcr_review_source', true),
      'rating'   => (int) get_post_meta($post->ID, 'pcr_review_rating', true),
    );
  }

  return $reviews;
}
