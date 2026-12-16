<?php

/**
 * Configuración compartida con los componentes de React (window.pcrSite).
 * Navegación según el brief: Navegación principal y footer.
 */
function pcr_site_config() {
  return array(
    'name'    => 'Pacific Coastline Roofing',
    'homeUrl' => pcr_url(),

    // Navegación del header (CLAUDE_PCR.md §5.0): services · how we work · projects · commercial · about.
    // Se muestra en Plex Mono minúsculas. Residential se alcanza desde el home (dos puertas), Services y el footer.
    'primaryNav' => array(
      array(
        'label'    => 'services',
        'url'      => pcr_url('roofing-services'),
        'children' => array(
          pcr_nav_item('Installation', 'roof-installation', 'roofer-work', 'New roofing systems, planned around your property.'),
          pcr_nav_item('Replacement', 'roof-replacement', 'shingles-remove', 'When repair is no longer enough. A clear plan first.'),
          pcr_nav_item('Repair', 'roof-repair', 'flashing', 'Address the concern, not just the symptom.'),
          pcr_nav_item('Maintenance', 'roof-maintenance', 'tiles-red', 'Care for the existing system over time.'),
          pcr_nav_item('Gutters', 'gutters', 'tiles-plant', 'Roofing and drainage, working together.'),
          pcr_nav_item('Roofing Systems', 'roofing-systems', 'metal-seam', 'Shingles, metal, tile, TPO and flat roofing.'),
        ),
      ),
      array('label' => 'how we work', 'url' => pcr_url('our-process')),
      array('label' => 'projects', 'url' => pcr_url('projects')),
      array('label' => 'commercial', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'about', 'url' => pcr_url('about')),
    ),

    // Descriptor del logotipo (propuesta de marca: "Formerly J.O. Roofing" en Plex Mono).
    'descriptor' => 'Formerly J.O. Roofing',

    'cta' => array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),

    // Logos oficiales de 828 (assets/logos/, PNG de una tinta usados como máscara CSS: toman el color del texto).
    // - logoHeader: horizontal con "Formerly J.O. Roofing" (cabecera).
    // - logoStacked: principal de tres renglones (footer y About).
    // - logoMonogram: PCR (chatbot; el favicon sale del mismo archivo).
    'logoHeader'   => get_theme_file_uri('/assets/logos/logo-horizontal-formerly.png'),
    // - logoHeaderMobile: horizontal sin bajada (en móvil "Formerly J.O. Roofing" quedaría ilegible; va en el menú).
    'logoHeaderMobile' => get_theme_file_uri('/assets/logos/logo-horizontal.png'),
    'logoStacked'  => get_theme_file_uri('/assets/logos/logo-primary.png'),
    'logoMonogram' => get_theme_file_uri('/assets/logos/monogram.png'),
    // - logoExtended: logo pequeño + línea con muescas a todo el ancho (firma al final del footer).
    'logoExtended' => get_theme_file_uri('/assets/logos/logo-extended.png'),
    // - logoLegacy: logo anterior de J.O. Roofing Inc. (pedido de Juan, 2026-12-16), solo como referencia de
    //   transición junto a "Formerly J.O. Roofing" para que los clientes de siempre reconozcan la empresa.
    'logoLegacy'   => get_theme_file_uri('/assets/logos/jo-roofing-legacy.webp'),

    // Columnas del footer (CLAUDE_PCR.md §5.11): Services, Systems, Company, Resources.
    'footerColumns' => array(
      array('title' => 'Services', 'links' => array(
        array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
        array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
        array('label' => 'Installation', 'url' => pcr_url('roof-installation')),
        array('label' => 'Replacement', 'url' => pcr_url('roof-replacement')),
        array('label' => 'Repair', 'url' => pcr_url('roof-repair')),
        array('label' => 'Maintenance', 'url' => pcr_url('roof-maintenance')),
        array('label' => 'Gutters', 'url' => pcr_url('gutters')),
      )),
      array('title' => 'Systems', 'links' => array(
        array('label' => 'Asphalt Shingle', 'url' => pcr_url('asphalt-shingle-roofing')),
        array('label' => 'Metal', 'url' => pcr_url('metal-roofing')),
        array('label' => 'Tile', 'url' => pcr_url('tile-roofing')),
        array('label' => 'TPO', 'url' => pcr_url('tpo-roofing')),
        array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing')),
      )),
      array('title' => 'Company', 'links' => array(
        array('label' => 'About', 'url' => pcr_url('about')),
        array('label' => 'How We Work', 'url' => pcr_url('our-process')),
        array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
        array('label' => 'Projects', 'url' => pcr_url('projects')),
        array('label' => 'Service Areas', 'url' => pcr_url('service-areas')),
        array('label' => 'Contact', 'url' => pcr_url('contact')),
      )),
      array('title' => 'Resources', 'links' => array_values(array_filter(array(
        array('label' => 'Resources & FAQs', 'url' => pcr_url('resources')),
        // Auditoría (punto 3): el Blog solo se enlaza cuando tiene artículos (pcr_blog_ready()).
        pcr_blog_ready() ? array('label' => 'Blog', 'url' => pcr_url('blog')) : null,
        array('label' => 'Leave a review', 'url' => 'https://g.page/r/CR1GOpiRHNPXEBM/review', 'external' => true),
        array('label' => 'Privacy Policy', 'url' => pcr_url('privacy-policy')),
        array('label' => 'Terms and Conditions', 'url' => pcr_url('terms-and-conditions')),
        // Abre el panel de template-parts/cookie-settings.php (src/scripts/consent.js)
        array('label' => 'Cookie Settings', 'url' => '#cookie-settings', 'action' => 'cookie-settings'),
      )))),
    ),

    // Datos de contacto tomados del sitio actual (joroofinginc.com, revisado 2026-12-03).
    // ⚠ VALIDAR con el cliente antes del lanzamiento (brief p. 27 y 29; propuesta de marca p. 57-58):
    //   dirección y teléfonos ya confirmados por Juan (2026-12-11); el correo sigue con el dominio de J.O. Roofing.
    // Los componentes (Topbar, Footer, Chatbot) solo muestran los datos que tengan valor.
    'contact' => array(
      // Teléfono principal: el que el sitio actual usa en "Call Us Now" y en sus CTA (prompt de 828).
      // Va en header, footer, botón de llamada, formulario, chatbot y schema.
      'phone'      => '(415) 629-8604',
      'phones'     => array(
        array('label' => '', 'number' => '(415) 629-8604'),
      ),
      // Correo de Juan (2026-12-11) + decisión de Danny (2026-12-15): (415) 629-8604 sigue como número principal
      // en todo el sitio (auditoría, punto 5: un solo número en header, footer y schema) y las demás líneas
      // solo se listan en la página de Contact (template-parts/contact-details.php).
      // Ojo: la oficina ahora es 715-4240 (el sitio anterior decía 715-4042).
      'phonesSecondary' => array(
        array('label' => 'Juan direct', 'number' => '(415) 368-8942'),
        array('label' => 'Office', 'number' => '(415) 715-4240'),
        array('label' => 'AI receptionist', 'number' => '(415) 289-5889'),
      ),
      'email'      => 'info@joroofinginc.com',
      // Dirección principal confirmada por Juan (correo del 2026-12-11). Antes: 1059 Santa Clara Ave, Alameda.
      'address'    => '197 Desmond St, San Francisco, CA 94134',
      'addressUrl' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('197 Desmond St, San Francisco, CA 94134'),
      // Pedido de Juan (2026-12-16): la barra superior muestra también la oficina y la segunda dirección.
      // La principal (address) sigue siendo la del schema y el mapa.
      'phoneOffice' => '(415) 715-4240',
      'addresses'  => array(
        array('address' => '197 Desmond St, San Francisco, CA 94134', 'url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('197 Desmond St, San Francisco, CA 94134')),
        array('address' => '1059 Santa Clara Ave, Alameda, CA 94501', 'url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('1059 Santa Clara Ave, Alameda, CA 94501')),
      ),
      'hours'      => 'Mon – Fri, 8:00 AM – 5:00 PM',
      // Licencia CSLB publicada en el sitio actual (a nombre de J.O. Roofing Inc).
      'license'    => 'CSLB Lic. #1091379',
      // Pedido de Juan (2026-12-07). CLAUDE_PCR.md §8: solo como dato junto a la licencia, nunca como titular.
      'bonded'     => 'Bonded and insured',
      // WhatsApp (el sitio actual tiene botón de WhatsApp). Solo dígitos con código de país.
      'whatsapp'   => '14156298604',
      // Enlace para dejar una reseña en Google (perfil de Google Business del sitio actual).
      'reviewUrl'  => 'https://g.page/r/CR1GOpiRHNPXEBM/review',
      // Mapa con la dirección principal (antes: embed genérico de San Francisco del sitio anterior).
      'mapEmbed'   => 'https://www.google.com/maps?output=embed&q=' . rawurlencode('197 Desmond St, San Francisco, CA 94134'),
    ),

    // Perfiles oficiales del sitio actual. Solo se muestran los que tengan valor.
    // Claves admitidas: facebook, instagram, linkedin, youtube, x, tiktok, pinterest, yelp, houzz, google.
    'social' => array_filter(array(
      'facebook'  => 'https://www.facebook.com/joroofinginc/',
      'x'         => 'https://twitter.com/JORoofingInc1',
      'youtube'   => 'https://www.youtube.com/channel/UC8kffwajiyg4dBU3yk8-JdA',
      'tiktok'    => 'https://www.tiktok.com/@www.joroofinginc.com',
      'pinterest' => 'https://www.pinterest.de/joroofingcompany/',
      'yelp'      => 'https://www.yelp.com/biz/jo-roofing-san-francisco-2',
      'houzz'     => 'https://www.houzz.com/pro/joroofinginc/__public',
      'google'    => 'https://g.page/r/CR1GOpiRHNPXEBM/review',
      'instagram' => '', // ⚠ VALIDAR: Juan pidió Instagram en la barra superior; falta la URL (sin URL no se muestra)
      'linkedin'  => '',
    )),

    'privacyUrl' => pcr_url('privacy-policy'),
    'restUrl'    => esc_url_raw(rest_url('pcr/v1/')),
    'nonce'      => wp_create_nonce('wp_rest'),
  );
}

/**
 * Ítem del menú Services con imagen (versión 800px; foto de stock, ver inc/images.php).
 */
function pcr_nav_item($label, $slug, $image, $desc = '') {
  return array(
    'label' => $label,
    'url'   => pcr_url($slug),
    'image' => pcr_img_url($image, true),
    'desc'  => $desc,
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
