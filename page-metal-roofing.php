<?php
/**
 * Metal Roofing (brief p. 17). Validar standing seam, paneles, acabados y aplicaciones.
 * Ampliada por la auditoría de Eunice (2026-12-07, punto 8): ventajas, vida útil, costo y clima de la Bahía.
 * Sin precios, calibres, marcas ni años de garantía (pendientes de validar).
 * Fotos reales de la galería (standing seam): 151 (hero), 152, 147, 150.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'photo'    => 151,
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Metal Roofing in the Bay Area',
    'intro'    => 'Standing seam metal is a long-lasting, low-maintenance option for sloped roofs, with clean lines that suit modern and traditional homes alike. The panel layout, the details and the installation decide how well it performs.',
    'sections' => array(
      array('photo' => 152, 'title' => 'System Details Matter', 'body' => array(
        'A metal roof is only as good as its details. Panel layout, seams, valleys, the flashing around chimneys and skylights, and how the panels are allowed to expand and contract all shape the result.',
        'We plan those details before the first panel goes up and explain them to you in plain terms.',
      )),
      array('photo' => 147, 'title' => 'Bay Area Conditions', 'body' => array(
        'Near the water, salt air is harder on metal. The panel material and finish should match how close the building is to the bay or the ocean.',
        'Fog and cool nights can also form condensation under the panels, so the underlayment and ventilation beneath a metal roof matter as much as the metal itself.',
      )),
      array('photo' => 150, 'title' => 'What Shapes the Cost', 'body' => array(
        'The panel profile, material and finish, the size and complexity of the roof, tear-off of the existing roof, the amount of custom flashing, and access all affect the price.',
        'You get the scope and the cost in writing before any work starts, with each item explained.',
      )),
    ),
    'signs'    => array(
      'eyebrow' => 'why owners consider metal',
      'title'   => 'What metal does well',
      'intro'   => 'A higher upfront investment that many owners choose for its long service life and low upkeep.',
      'items'   => array(
        array('title' => 'Long service life', 'body' => 'Well installed, a metal roof can serve for decades.'),
        array('title' => 'Sheds water fast', 'body' => 'Smooth panels shed rain, leaves and debris easily.'),
        array('title' => 'Low maintenance', 'body' => 'Periodic checks of seams, fasteners and flashing are usually enough.'),
        array('title' => 'Clean lines', 'body' => 'A crisp, modern profile that also suits traditional homes.'),
        array('title' => 'Noncombustible', 'body' => 'The panels do not burn; the fire rating depends on the full assembly.'),
        array('title' => 'Light weight', 'body' => 'Much lighter than tile, so it rarely needs structural changes.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'How long does a metal roof last?', 'a' => 'A well-installed standing seam roof can last for decades. The material, the finish, the exposure of the building and the quality of the details make the difference, and we explain the ratings of the system we propose.'),
      array('q' => 'Is a metal roof noisy in the rain?', 'a' => 'Installed over solid decking and underlayment, as on most homes, rain noise is usually similar to other roofs.'),
      array('q' => 'Is metal roofing suitable for every property?', 'a' => 'Not always. Suitability depends on the building, the roof configuration, the budget and how close the property is to the water.'),
      array('q' => 'Does metal work near the coast?', 'a' => 'Yes, with the right material and finish for salt air. We take the location of the building into account when we propose a system.'),
      array('q' => 'What does the cost depend on?', 'a' => 'Panel profile, material and finish, roof size and complexity, tear-off, custom flashing and access. You get the scope and the cost in writing before any work starts.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Installation', 'url' => pcr_url('roof-installation')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
