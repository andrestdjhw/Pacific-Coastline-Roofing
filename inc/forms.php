<?php
/**
 * Envío de formularios (sustituye a los formularios que ya funcionan en el sitio actual):
 *
 * - POST pcr/v1/estimate: solicitud de estimado (ContactForm). Se guarda como "Lead" privado en el admin
 *   y se envía por correo al equipo. Cuando se defina el CRM, conectarlo en el action 'pcr_lead_created'.
 * - POST pcr/v1/review: reseña enviada por un cliente (ReviewForm). Entra como pcr_review PENDIENTE:
 *   solo se publica cuando alguien la revisa y la aprueba (brief: no publicar reseñas sin verificar).
 *
 * Antispam: campo trampa "website" (oculto) + límite de envíos por IP.
 */

/* ---------- Leads (privado, solo admin) ---------- */

add_action('init', function () {
  register_post_type('pcr_lead', array(
    'labels' => array(
      'name'          => 'Leads',
      'singular_name' => 'Lead',
      'all_items'     => 'All Leads',
      'edit_item'     => 'Lead',
      'search_items'  => 'Search Leads',
      'not_found'     => 'No leads yet.',
    ),
    'public'          => false,
    'show_ui'         => true,
    'show_in_rest'    => false,
    'menu_icon'       => 'dashicons-email-alt',
    'menu_position'   => 25,
    'supports'        => array('title'),
    'capability_type' => 'post',
    'capabilities'    => array('create_posts' => 'do_not_allow'), // Solo llegan desde el formulario
    'map_meta_cap'    => true,
  ));
});

function pcr_lead_fields() {
  return array(
    'projectType'  => 'Project type',
    'fullName'     => 'Full name',
    'email'        => 'Email',
    'phone'        => 'Phone',
    'location'     => 'Location / address',
    'service'      => 'Service needed',
    'company'      => 'Company',
    'role'         => 'Role',
    'propertyType' => 'Property type',
    'timeline'     => 'Timeline',
    'details'      => 'Project details',
    'file'         => 'Attached file',
  );
}

add_action('add_meta_boxes', function () {
  add_meta_box('pcr_lead_details', 'Request details', function ($post) {
    echo '<table class="widefat striped"><tbody>';
    foreach (pcr_lead_fields() as $key => $label) {
      $value = get_post_meta($post->ID, 'pcr_lead_' . $key, true);
      if ($value === '') {
        continue;
      }
      if ($key === 'file') {
        $value = sprintf('<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url($value), esc_html(basename($value)));
      } elseif ($key === 'email') {
        $value = sprintf('<a href="mailto:%1$s">%1$s</a>', esc_html($value));
      } elseif ($key === 'phone') {
        $value = sprintf('<a href="tel:%s">%s</a>', esc_attr(preg_replace('/[^\d+]/', '', $value)), esc_html($value));
      } else {
        $value = nl2br(esc_html($value));
      }
      printf('<tr><th style="width:160px">%s</th><td>%s</td></tr>', esc_html($label), $value);
    }
    echo '</tbody></table>';
  }, 'pcr_lead', 'normal', 'high');
});

add_filter('manage_pcr_lead_posts_columns', function ($cols) {
  return array(
    'cb'       => $cols['cb'],
    'title'    => 'Name',
    'pcr_type' => 'Type',
    'pcr_srv'  => 'Service',
    'pcr_loc'  => 'Location',
    'date'     => 'Received',
  );
});

add_action('manage_pcr_lead_posts_custom_column', function ($col, $post_id) {
  $map = array('pcr_type' => 'projectType', 'pcr_srv' => 'service', 'pcr_loc' => 'location');
  if (isset($map[$col])) {
    echo esc_html(ucfirst(get_post_meta($post_id, 'pcr_lead_' . $map[$col], true)));
  }
}, 10, 2);

/**
 * Destinatario de los avisos. Fuera de producción (Local, staging) siempre va al correo del admin
 * de WordPress, para no enviar pruebas al correo real del cliente.
 */
function pcr_form_recipient() {
  if (wp_get_environment_type() !== 'production') {
    return get_option('admin_email');
  }
  $contact = pcr_site_config()['contact'];
  return apply_filters('pcr_lead_recipient', !empty($contact['email']) ? $contact['email'] : get_option('admin_email'));
}

/* ---------- Rutas REST ---------- */

add_action('rest_api_init', function () {
  register_rest_route('pcr/v1', '/estimate', array(
    'methods'             => 'POST',
    'callback'            => 'pcr_handle_estimate',
    'permission_callback' => '__return_true',
  ));
  register_rest_route('pcr/v1', '/review', array(
    'methods'             => 'POST',
    'callback'            => 'pcr_handle_review',
    'permission_callback' => '__return_true',
  ));
});

/**
 * Antispam común: campo trampa y límite de 5 envíos por IP cada 10 minutos.
 */
function pcr_form_guard(WP_REST_Request $request, $bucket) {
  if (trim((string) $request->get_param('website')) !== '') {
    return new WP_Error('pcr_spam', 'Invalid submission.', array('status' => 400));
  }
  $ip  = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
  $key = 'pcr_rl_' . $bucket . '_' . md5($ip);
  $count = (int) get_transient($key);
  if ($count >= 5) {
    return new WP_Error('pcr_rate_limited', 'Too many submissions. Please try again later.', array('status' => 429));
  }
  set_transient($key, $count + 1, 10 * MINUTE_IN_SECONDS);
  return true;
}

function pcr_handle_estimate(WP_REST_Request $request) {
  $guard = pcr_form_guard($request, 'estimate');
  if (is_wp_error($guard)) {
    return $guard;
  }

  $data = array();
  foreach (array_keys(pcr_lead_fields()) as $key) {
    if ($key === 'file') {
      continue;
    }
    $raw = (string) $request->get_param($key);
    $data[$key] = $key === 'details' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
  }
  $data['projectType'] = in_array($data['projectType'], array('commercial', 'not-sure'), true) ? $data['projectType'] : 'residential';
  $data['email'] = sanitize_email($data['email']);

  // Formulario corto del hero ("Schedule an inspection"): sin servicio ni datos B2B obligatorios.
  $inspection = $request->get_param('form') === 'inspection';
  if ($inspection && $data['service'] === '') {
    $data['service'] = 'Inspection';
  }

  $required = array('fullName', 'email', 'phone', 'location', 'service', 'details');
  if ($data['projectType'] === 'commercial' && !$inspection) {
    $required = array_merge($required, array('company', 'role', 'propertyType'));
  }
  foreach ($required as $key) {
    if ($data[$key] === '') {
      return new WP_Error('pcr_missing', 'Please complete all required fields.', array('status' => 400));
    }
  }
  if (!is_email($data['email']) || !$request->get_param('consent')) {
    return new WP_Error('pcr_invalid', 'Please check your email and consent.', array('status' => 400));
  }

  // Archivo opcional (comercial): PDF/JPG/PNG hasta 10 MB, guardado en uploads con nombre aleatorio.
  $files = $request->get_file_params();
  if (!empty($files['specs']['name']) && empty($files['specs']['error'])) {
    if ($files['specs']['size'] > 10 * MB_IN_BYTES) {
      return new WP_Error('pcr_file', 'The file must be smaller than 10 MB.', array('status' => 400));
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    $files['specs']['name'] = wp_generate_password(12, false) . '-' . sanitize_file_name($files['specs']['name']);
    $upload = wp_handle_upload($files['specs'], array(
      'test_form' => false,
      'mimes'     => array('pdf' => 'application/pdf', 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png'),
    ));
    if (!empty($upload['error'])) {
      return new WP_Error('pcr_file', 'The file type is not allowed.', array('status' => 400));
    }
    $data['file'] = $upload['url'];
  }

  $lead_id = wp_insert_post(array(
    'post_type'   => 'pcr_lead',
    'post_status' => 'private',
    'post_title'  => $data['fullName'],
  ), true);
  if (is_wp_error($lead_id)) {
    return new WP_Error('pcr_save', 'We could not save your request.', array('status' => 500));
  }
  foreach ($data as $key => $value) {
    update_post_meta($lead_id, 'pcr_lead_' . $key, $value);
  }

  // Correo al equipo (ver pcr_form_recipient()).
  $to = pcr_form_recipient();
  $lines = array();
  foreach (pcr_lead_fields() as $key => $label) {
    if (!empty($data[$key])) {
      $lines[] = $label . ': ' . $data[$key];
    }
  }
  $lines[] = '';
  $lines[] = 'View in WordPress: ' . admin_url('post.php?post=' . $lead_id . '&action=edit');
  wp_mail(
    $to,
    sprintf('New %s estimate request: %s', $data['projectType'], $data['fullName']),
    implode("\n", $lines),
    array('Reply-To: ' . $data['fullName'] . ' <' . $data['email'] . '>')
  );

  do_action('pcr_lead_created', $lead_id, $data);

  return rest_ensure_response(array('ok' => true));
}

function pcr_handle_review(WP_REST_Request $request) {
  $guard = pcr_form_guard($request, 'review');
  if (is_wp_error($guard)) {
    return $guard;
  }

  $name   = sanitize_text_field((string) $request->get_param('name'));
  $text   = sanitize_textarea_field((string) $request->get_param('review'));
  $rating = max(1, min(5, (int) $request->get_param('rating')));
  if ($name === '' || mb_strlen($text) < 10) {
    return new WP_Error('pcr_missing', 'Please add your name and a short review.', array('status' => 400));
  }

  $review_id = wp_insert_post(array(
    'post_type'    => 'pcr_review',
    'post_status'  => 'pending', // Moderación obligatoria
    'post_title'   => $name,
    'post_content' => $text,
  ), true);
  if (is_wp_error($review_id)) {
    return new WP_Error('pcr_save', 'We could not save your review.', array('status' => 500));
  }

  update_post_meta($review_id, 'pcr_review_location', sanitize_text_field((string) $request->get_param('location')));
  update_post_meta($review_id, 'pcr_review_type', sanitize_text_field((string) $request->get_param('projectType')));
  update_post_meta($review_id, 'pcr_review_source', 'Website');
  update_post_meta($review_id, 'pcr_review_rating', $rating);
  // El cliente autoriza publicar su reseña; aun así queda pendiente hasta que el equipo la apruebe.
  update_post_meta($review_id, 'pcr_review_consent', $request->get_param('consent') ? '1' : '');

  wp_mail(
    pcr_form_recipient(),
    'New review pending approval: ' . $name,
    $rating . "/5\n\n" . $text . "\n\nReview: " . admin_url('post.php?post=' . $review_id . '&action=edit')
  );

  return rest_ensure_response(array('ok' => true));
}
