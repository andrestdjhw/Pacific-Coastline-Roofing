<?php

/**
 * Meta title y description por página (brief, sección "SEO y estructura" de cada página).
 * Clave '' = homepage.
 */
function pcr_seo_map() {
  return array(
    // Auditoría de Eunice (2026-12-07, punto 20): título de la home en menos de 60 caracteres.
    '' => array('Bay Area Roofing Contractor | Pacific Coastline Roofing', 'Clear answers, protected properties and one project lead, from the first visit to the final walkthrough. Formerly J.O. Roofing.'),
    'commercial-roofing' => array('Commercial Roofing in the Bay Area | Pacific Coastline Roofing', 'Discuss commercial roof installation, replacement, repair and maintenance with a team focused on scope, communication and project coordination.'),
    'residential-roofing' => array('Residential Roofing in the Bay Area | Pacific Coastline Roofing', 'Explore residential roof replacement, repair and material options with clear communication and respect for your home.'),
    'roofing-services' => array('Roofing Services in the Bay Area | Pacific Coastline Roofing', 'Explore roof installation, replacement, repair, maintenance and gutter services for your property.'),
    'roof-installation' => array('Roof Installation in the Bay Area | Pacific Coastline Roofing', 'Plan a roof installation around your building, materials and project requirements.'),
    'roof-replacement' => array('Roof Replacement in the Bay Area | Pacific Coastline Roofing', 'Understand your roof condition, replacement options and what to expect during the project.'),
    'roof-repair' => array('Roof Repair in the Bay Area | Pacific Coastline Roofing', 'Discuss roofing damage, leaks and repair options based on the condition of your property.'),
    'roof-maintenance' => array('Roof Maintenance in the Bay Area | Pacific Coastline Roofing', 'Discuss roof care and maintenance needs based on the condition and system of your property.'),
    'gutters' => array('Gutter Services in the Bay Area | Pacific Coastline Roofing', 'Discuss gutter and roof drainage needs in relation to your property and roofing system.'),
    'roofing-systems' => array('Roofing Systems & Materials | Pacific Coastline Roofing', 'Explore shingles, metal, tile, TPO and flat roofing options and discuss what fits your building.'),
    // Sistemas: meta descriptions ampliadas (auditoría, punto 8).
    'asphalt-shingle-roofing' => array('Asphalt Shingle Roofing in the Bay Area | Pacific Coastline Roofing', 'Asphalt shingle roofs for Bay Area homes: profiles and colors, what affects cost and lifespan, and how we plan the underlayment, flashing and ventilation.'),
    'metal-roofing' => array('Metal Roofing in the Bay Area | Pacific Coastline Roofing', 'Standing seam metal roofing for Bay Area homes and buildings: service life, coastal conditions, the details that matter and what shapes the cost.'),
    'tile-roofing' => array('Tile Roofing in the Bay Area | Pacific Coastline Roofing', 'Clay and concrete tile roofing in the Bay Area: underlayment replacement, reusing tiles, matching broken tiles, structure and what shapes the cost.'),
    'tpo-roofing' => array('TPO Roofing in the Bay Area | Pacific Coastline Roofing', 'TPO membrane roofing for low-slope homes and commercial buildings in the Bay Area: welded seams, drainage, cool roof benefits and what shapes the cost.'),
    'flat-roofing' => array('Flat Roofing in the Bay Area | Pacific Coastline Roofing', 'Flat and low-slope roofing for San Francisco homes and Bay Area buildings: drainage, parapets and light wells, membrane options and what shapes the cost.'),
    'about' => array('About Pacific Coastline Roofing | Formerly J.O. Roofing', 'Same family. Same crew. A new name. The story of Juan Osorio and Pacific Coastline Roofing, formerly J.O. Roofing.'),
    'our-process' => array('How We Work | Pacific Coastline Roofing', 'Protect it. Explain it. Leave it better. Our five-step process, site log and the Roof Record you receive at the end of every project.'),
    'quality-and-safety' => array('Roofing Quality & Property Care | Pacific Coastline Roofing', 'Learn how clear communication, property protection and attention to workmanship shape our roofing approach.'),
    'projects' => array('Roofing Projects | Pacific Coastline Roofing', 'Explore real roofing projects, property types and roofing systems from Pacific Coastline Roofing.'),
    'service-areas' => array('Bay Area Roofing Service Areas | Pacific Coastline Roofing', 'Contact Pacific Coastline Roofing to discuss roofing services and project availability in your area.'),
    'resources' => array('Roofing Resources & FAQs | Pacific Coastline Roofing', 'Find answers about roofing estimates, materials, repairs and what to expect during your project.'),
    'contact' => array('Schedule a Roof Inspection | Pacific Coastline Roofing', 'Tell us about your residential or commercial roofing project and request an estimate.'),
    // Auditoría (punto 9): faltaban en Blog, Privacy Policy y Terms.
    'blog' => array('Roofing Blog | Pacific Coastline Roofing', 'Roofing articles for Bay Area homeowners and property managers: repairs, replacement, materials, maintenance and what to expect during a project.'),
    'privacy-policy' => array('Privacy Policy | Pacific Coastline Roofing', 'How Pacific Coastline Roofing collects, uses and protects the information you share through this website, our forms and our chat.'),
    'terms-and-conditions' => array('Terms and Conditions | Pacific Coastline Roofing', 'The terms that apply when you use the Pacific Coastline Roofing website, its forms, its chat and the information published on it.'),
  );
}

function pcr_current_seo() {
  $map = pcr_seo_map();

  if (is_front_page()) {
    return $map[''];
  }

  // Página de entradas (Blog): is_page() es falso, pero tiene su propia entrada en el mapa.
  if (is_home()) {
    return $map['blog'];
  }

  if (is_page()) {
    $slug = get_post_field('post_name', get_queried_object_id());
    return isset($map[$slug]) ? $map[$slug] : null;
  }

  return null;
}

add_filter('pre_get_document_title', function ($title) {
  $seo = pcr_current_seo();
  return $seo ? $seo[0] : $title;
});

add_action('wp_head', function () {
  $seo = pcr_current_seo();
  $description = $seo ? $seo[1] : '';

  if (!$description && is_singular() && has_excerpt()) {
    $description = wp_strip_all_tags(get_the_excerpt());
  }

  if ($description) {
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  }

  // Open Graph con el nombre completo (CLAUDE_PCR.md §11).
  printf('<meta property="og:site_name" content="Pacific Coastline Roofing">' . "\n");
  printf('<meta property="og:type" content="%s">' . "\n", is_singular('post') ? 'article' : 'website');
  printf('<meta property="og:title" content="%s">' . "\n", esc_attr($seo ? $seo[0] : wp_get_document_title()));
  if ($description) {
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($description));
  }
  printf('<meta property="og:url" content="%s">' . "\n", esc_url(is_singular() ? get_permalink() : home_url(add_query_arg(array()))));

  // Imagen para compartir y Twitter card (auditoría, punto 12). Imagen destacada si la entrada tiene;
  // si no, assets/og/og-default.jpg (1200×630, foto real de obra con el logo).
  $og_img = array(get_theme_file_uri('/assets/og/og-default.jpg'), 1200, 630);
  if (is_singular() && has_post_thumbnail()) {
    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
    if ($thumb) {
      $og_img = array($thumb[0], $thumb[1], $thumb[2]);
    }
  }
  printf('<meta property="og:image" content="%s">' . "\n", esc_url($og_img[0]));
  printf('<meta property="og:image:width" content="%d">' . "\n", (int) $og_img[1]);
  printf('<meta property="og:image:height" content="%d">' . "\n", (int) $og_img[2]);
  echo '<meta property="og:image:alt" content="Pacific Coastline Roofing logo over a finished flat roof in the Bay Area">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
  printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($seo ? $seo[0] : wp_get_document_title()));
  if ($description) {
    printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($description));
  }
  printf('<meta name="twitter:image" content="%s">' . "\n", esc_url($og_img[0]));

  // Canonical de la página del Blog (auditoría, punto 9): WordPress solo lo pone en entradas y páginas sueltas.
  if (is_home() && !is_front_page() && get_option('page_for_posts')) {
    $paged = max(1, (int) get_query_var('paged'));
    $url   = get_permalink((int) get_option('page_for_posts'));
    printf('<link rel="canonical" href="%s">' . "\n", esc_url($paged > 1 ? trailingslashit($url) . 'page/' . $paged . '/' : $url));
  }
}, 1);

/**
 * Schema RoofingContractor (prompt de 828, "SEO y técnico"): nombre completo, alternateName del nombre anterior,
 * sin ratings ni estrellas. areaServed solo con lo confirmado (región + ciudades de pcr_service_areas()).
 * El correo sale de site-config (se mantiene el actual hasta que el cliente decida el nuevo buzón).
 */
function pcr_business_schema() {
  $config  = pcr_site_config();
  $contact = $config['contact'];
  $schema  = array(
    '@context'      => 'https://schema.org',
    '@type'         => 'RoofingContractor',
    'name'          => 'Pacific Coastline Roofing',
    'alternateName' => 'J.O. Roofing',
    'url'           => home_url('/'),
    'image'         => get_theme_file_uri('/assets/favicon/pcr-192.png'),
    'areaServed'    => array_merge(
      array(array('@type' => 'Place', 'name' => 'San Francisco Bay Area')),
      array_map(function ($city) { return array('@type' => 'City', 'name' => is_array($city) ? $city['name'] : $city); }, pcr_service_areas())
    ),
  );
  if (!empty($contact['phone'])) {
    $schema['telephone'] = '+1-' . implode('-', array_slice(preg_split('/\D+/', $contact['phone'], -1, PREG_SPLIT_NO_EMPTY), 0, 3));
  }
  if (!empty($contact['email'])) {
    $schema['email'] = $contact['email'];
  }
  if (!empty($contact['address']) && preg_match('/^(.+),\s*(.+),\s*([A-Z]{2})\s+(\d{5})$/', $contact['address'], $m)) {
    $schema['address'] = array('@type' => 'PostalAddress', 'streetAddress' => $m[1], 'addressLocality' => $m[2], 'addressRegion' => $m[3], 'postalCode' => $m[4], 'addressCountry' => 'US');
  }
  $schema['sameAs'] = array_values(array_filter($config['social'], function ($url, $key) { return $key !== 'google'; }, ARRAY_FILTER_USE_BOTH));
  return $schema;
}

/**
 * Servicios con schema Service (auditoría, punto 16): slug → nombre del servicio.
 */
function pcr_service_schema_map() {
  return array(
    'residential-roofing'     => 'Residential roofing',
    'commercial-roofing'      => 'Commercial roofing',
    'roof-installation'       => 'Roof installation',
    'roof-replacement'        => 'Roof replacement',
    'roof-repair'             => 'Roof repair',
    'roof-maintenance'        => 'Roof maintenance',
    'gutters'                 => 'Gutter installation and repair',
    'asphalt-shingle-roofing' => 'Asphalt shingle roofing',
    'metal-roofing'           => 'Metal roofing',
    'tile-roofing'            => 'Tile roofing',
    'tpo-roofing'             => 'TPO roofing',
    'flat-roofing'            => 'Flat roofing',
  );
}

add_action('wp_head', function () {
  $out = null;

  // Home: RoofingContractor completo. Contact: el mismo negocio con su página de contacto (LocalBusiness).
  if (is_front_page()) {
    $out = pcr_business_schema();
  } elseif (is_page('contact')) {
    $out = pcr_business_schema();
    $out['@type'] = array('RoofingContractor', 'LocalBusiness');
    $out['@id']   = home_url('/#business');
    $hours = pcr_site_config()['contact']['hours'] ?? '';
    // Horario solo si coincide con el formato publicado (lunes a viernes, hora de inicio y fin).
    if ($hours && preg_match('/Mon\W+Fri,\s*(\d{1,2}):(\d{2})\s*(AM|PM)\W+(\d{1,2}):(\d{2})\s*(AM|PM)/i', $hours, $h)) {
      $to24 = function ($hh, $mm, $ap) { $hh = (int) $hh % 12 + (strtoupper($ap) === 'PM' ? 12 : 0); return sprintf('%02d:%s', $hh, $mm); };
      $out['openingHoursSpecification'] = array(array(
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
        'opens'     => $to24($h[1], $h[2], $h[3]),
        'closes'    => $to24($h[4], $h[5], $h[6]),
      ));
    }
  } elseif (is_page()) {
    $slug = get_post_field('post_name', get_queried_object_id());
    $map  = pcr_service_schema_map();
    if (isset($map[$slug])) {
      $seo      = pcr_current_seo();
      $business = pcr_business_schema();
      $out = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'serviceType' => $map[$slug],
        'name'        => $map[$slug] . ' in the San Francisco Bay Area',
        'url'         => get_permalink(),
        'areaServed'  => $business['areaServed'],
        'provider'    => array_diff_key($business, array('@context' => 1, 'areaServed' => 1)),
      );
      if ($seo) {
        $out['description'] = $seo[1];
      }
    }
  }

  if ($out) {
    echo '<script type="application/ld+json">' . wp_json_encode($out, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
  }
}, 5);

/**
 * Sitemap de WordPress (auditoría, puntos 2 y 3): sin la página del Blog mientras no tenga artículos
 * y sin la página de ejemplo de WordPress, aunque alguien la vuelva a publicar.
 */
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type !== 'page') {
    return $args;
  }
  $exclude = array();
  $sample  = get_page_by_path('sample-page');
  if ($sample) {
    $exclude[] = $sample->ID;
  }
  if (!pcr_blog_ready() && get_option('page_for_posts')) {
    $exclude[] = (int) get_option('page_for_posts');
  }
  if ($exclude) {
    $args['post__not_in'] = array_merge(isset($args['post__not_in']) ? (array) $args['post__not_in'] : array(), $exclude);
  }
  return $args;
}, 10, 2);
