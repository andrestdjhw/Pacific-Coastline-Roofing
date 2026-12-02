<?php

/**
 * Meta title y description por página (brief, sección "SEO y estructura" de cada página).
 * Clave '' = homepage.
 */
function pcr_seo_map() {
  return array(
    '' => array('Bay Area Roofing Contractor | Pacific Coastline Roofing', 'Explore commercial and residential roofing solutions built around clear communication, careful workmanship, and your property’s needs.'),
    'commercial-roofing' => array('Commercial Roofing in the Bay Area | PCR', 'Discuss commercial roof installation, replacement, repair and maintenance with a team focused on scope, communication and project coordination.'),
    'residential-roofing' => array('Residential Roofing in the Bay Area | PCR', 'Explore residential roof replacement, repair and material options with clear communication and respect for your home.'),
    'roofing-services' => array('Roofing Services in the Bay Area | PCR', 'Explore roof installation, replacement, repair, maintenance and gutter services for your property.'),
    'roof-installation' => array('Roof Installation in the Bay Area | PCR', 'Plan a roof installation around your building, materials and project requirements.'),
    'roof-replacement' => array('Roof Replacement in the Bay Area | PCR', 'Understand your roof condition, replacement options and what to expect during the project.'),
    'roof-repair' => array('Roof Repair in the Bay Area | PCR', 'Discuss roofing damage, leaks and repair options based on the condition of your property.'),
    'roof-maintenance' => array('Roof Maintenance in the Bay Area | PCR', 'Discuss roof care and maintenance needs based on the condition and system of your property.'),
    'gutters' => array('Gutter Services in the Bay Area | PCR', 'Discuss gutter and roof drainage needs in relation to your property and roofing system.'),
    'roofing-systems' => array('Roofing Systems & Materials | Pacific Coastline Roofing', 'Explore shingles, metal, tile, TPO and flat roofing options and discuss what fits your building.'),
    'asphalt-shingle-roofing' => array('Asphalt Shingles in the Bay Area | PCR', 'Shingle roofing options for suitable sloped roofs.'),
    'metal-roofing' => array('Metal Roofing in the Bay Area | PCR', 'Explore metal roofing options for your building.'),
    'tile-roofing' => array('Tile Roofing in the Bay Area | PCR', 'Explore tile roofing options and structural considerations.'),
    'tpo-roofing' => array('TPO Roofing in the Bay Area | PCR', 'Discuss TPO membrane options for low-slope roofing projects.'),
    'flat-roofing' => array('Flat Roofing in the Bay Area | PCR', 'Explore low-slope roofing solutions and drainage considerations.'),
    'about' => array('About Pacific Coastline Roofing | Our Story', 'Learn about the roots, values and approach behind Pacific Coastline Roofing.'),
    'our-process' => array('Our Roofing Process | Pacific Coastline Roofing', 'Understand what to expect from the initial roofing assessment through the final project details.'),
    'quality-and-safety' => array('Roofing Quality & Property Care | PCR', 'Learn how clear communication, property protection and attention to workmanship shape our roofing approach.'),
    'projects' => array('Roofing Projects | Pacific Coastline Roofing', 'Explore real roofing projects, property types and roofing systems from Pacific Coastline Roofing.'),
    'service-areas' => array('Bay Area Roofing Service Areas | Pacific Coastline Roofing', 'Contact Pacific Coastline Roofing to discuss roofing services and project availability in your area.'),
    'resources' => array('Roofing Resources & FAQs | Pacific Coastline Roofing', 'Find answers about roofing estimates, materials, repairs and what to expect during your project.'),
    'contact' => array('Request a Roofing Estimate | Pacific Coastline Roofing', 'Tell us about your residential or commercial roofing project and request an estimate.'),
  );
}

function pcr_current_seo() {
  $map = pcr_seo_map();

  if (is_front_page()) {
    return $map[''];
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
}, 1);
