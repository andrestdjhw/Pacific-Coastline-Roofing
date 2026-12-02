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
          array('label' => 'Installation', 'url' => pcr_url('roof-installation')),
          array('label' => 'Replacement', 'url' => pcr_url('roof-replacement')),
          array('label' => 'Repair', 'url' => pcr_url('roof-repair')),
          array('label' => 'Maintenance', 'url' => pcr_url('roof-maintenance')),
          array('label' => 'Gutters', 'url' => pcr_url('gutters')),
          array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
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
    // Dejar vacío hasta confirmar; los componentes solo muestran los datos que tengan valor.
    'contact' => array(
      'phone'   => '',
      'email'   => '',
      'license' => '',
    ),

    'privacyUrl' => pcr_url('privacy-policy'),
    'restUrl'    => esc_url_raw(rest_url('pcr/v1/')),
    'nonce'      => wp_create_nonce('wp_rest'),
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
