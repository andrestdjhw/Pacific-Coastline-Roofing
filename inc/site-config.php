<?php

/**
 * Configuración compartida con los componentes de React (window.pcrSite).
 * Navegación según el brief: Navegación principal y footer.
 */
function pcr_site_config() {
  return array(
    'name'    => 'Pacific Coastline Roofing',
    'homeUrl' => pcr_url(),

    'primaryNav' => array(
      array('label' => 'Home', 'url' => pcr_url()),
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array(
        'label'    => 'Services',
        'url'      => pcr_url('roofing-services'),
        'children' => array(
          pcr_nav_item('Installation', 'roof-installation', 'roofer-work'),
          pcr_nav_item('Replacement', 'roof-replacement', 'shingles-remove'),
          pcr_nav_item('Repair', 'roof-repair', 'flashing'),
          pcr_nav_item('Maintenance', 'roof-maintenance', 'tiles-red'),
          pcr_nav_item('Gutters', 'gutters', 'tiles-plant'),
          pcr_nav_item('Roofing Systems', 'roofing-systems', 'metal-seam'),
        ),
      ),
      array('label' => 'Our Work', 'url' => pcr_url('projects')),
      array('label' => 'About', 'url' => pcr_url('about')),
    ),

    'cta' => array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),

    'footerNav' => array(
      array('label' => 'Process', 'url' => pcr_url('our-process')),
      array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
      array('label' => 'Service Areas', 'url' => pcr_url('service-areas')),
      array('label' => 'Resources', 'url' => pcr_url('resources')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
      array('label' => 'Privacy Policy', 'url' => pcr_url('privacy-policy')),
    ),

    // PENDIENTE DE VALIDACIÓN (brief p. 27 y 29): teléfono, email, horario, dirección y licencia.
    // Los componentes (Topbar, Footer, Chatbot) solo muestran los datos que tengan valor.
    'contact' => array(
      // ⚠ Teléfono de intake citado en el brief (p. 27): VALIDAR con el cliente antes del lanzamiento.
      'phone'      => '(415) 715-4042',
      // ⚠ DEMO: correo de muestra (dominio reservado example.com). Sustituir antes del lanzamiento.
      'email'      => 'info@example.com',
      // Dirección pública. Brief: no publicar la dirección de facturación incompleta.
      // ⚠ DEMO: dirección ficticia de muestra. Sustituir por la dirección pública real antes del lanzamiento.
      'address'    => '123 Example Street, San Francisco, CA',
      // Enlace opcional a Google Maps para la dirección.
      'addressUrl' => '',
      'license'    => '',
    ),

    // Perfiles sociales oficiales (URL completas). Solo se muestran los que tengan valor.
    // Claves admitidas: facebook, instagram, linkedin, youtube, x, google (Google Business Profile).
    // ⚠ DEMO: '#' es un enlace de muestra que no lleva a ningún lado. Sustituir por las URL reales
    //   (o dejar '' para ocultar el ícono) antes del lanzamiento.
    'social' => array_filter(array(
      'facebook'  => '#',
      'instagram' => '#',
      'linkedin'  => '#',
      'youtube'   => '#',
      'x'         => '',
      'google'    => '#',
    )),

    'privacyUrl' => pcr_url('privacy-policy'),
    'restUrl'    => esc_url_raw(rest_url('pcr/v1/')),
    'nonce'      => wp_create_nonce('wp_rest'),
  );
}

/**
 * Ítem del menú Services con imagen (versión 800px; foto de stock, ver inc/images.php).
 */
function pcr_nav_item($label, $slug, $image) {
  return array(
    'label' => $label,
    'url'   => pcr_url($slug),
    'image' => pcr_img_url($image, true),
  );
}

/**
 * Enlaces de respaldo en HTML para que la navegación sea rastreable antes de que React monte.
 */
function pcr_fallback_links($links) {
  echo '<ul class="sr-only">';
  foreach ($links as $link) {
    echo '<li><a href="' . esc_url($link['url']) . '">' . esc_html($link['label']) . '</a>';
    if (!empty($link['children'])) {
      pcr_fallback_links($link['children']);
    }
    echo '</li>';
  }
  echo '</ul>';
}
