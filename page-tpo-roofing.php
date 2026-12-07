<?php
/**
 * TPO Roofing (brief p. 19). Validar fabricantes, espesores, fijación y soldadura con el equipo técnico.
 * Ampliada por la auditoría de Eunice (2026-12-07, punto 8): ventajas, vida útil, costo y clima de la Bahía.
 * Sin precios, espesores, marcas ni años de garantía. Fotos reales de la galería (membrana blanca): 13 (hero), 64, 10, 11. Sin stock.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'photo'    => 13,
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'TPO Roofing in the Bay Area',
    'intro'    => 'TPO is a single-ply membrane for low-slope and flat roofs. Its seams are heat-welded into one continuous sheet, and its light surface reflects sunlight, which helps keep the building below cooler.',
    'sections' => array(
      array('photo' => 64, 'title' => 'Details Beyond the Membrane', 'body' => array(
        'Drainage, penetrations, seams and the existing roof assembly are important considerations when evaluating a membrane system.',
        'Most leaks on a membrane roof start at a detail: a vent, a skylight curb, a wall or an edge. We plan and weld those details with the same care as the open field of the roof.',
      )),
      array('photo' => 10, 'title' => 'Drainage Comes First', 'body' => array(
        'A low-slope roof should move water to its drains and scuppers without leaving it standing. Where the existing slope is not enough, tapered insulation can help create it.',
        'We look at how water moves across your roof today before we propose a system, so the new membrane solves the cause and not just the symptom.',
      )),
      array('photo' => 11, 'title' => 'What Shapes the Cost', 'body' => array(
        'The roof area, insulation, removal of the existing roof, the number of penetrations and curbs, edge metal and flashing, rooftop equipment and access all affect the price.',
        'You get the scope and the cost in writing before any work starts, with each item explained.',
      )),
    ),
    'signs'    => array(
      'eyebrow' => 'why owners choose tpo',
      'title'   => 'What TPO does well',
      'intro'   => 'A common choice for low-slope roofs on homes and commercial buildings.',
      'items'   => array(
        array('title' => 'Welded seams', 'body' => 'Seams are heat-welded, not glued, into one continuous membrane.'),
        array('title' => 'Reflective surface', 'body' => 'A light roof reflects sunlight and can help meet California cool roof rules where they apply.'),
        array('title' => 'Light weight', 'body' => 'Adds little load to the structure.'),
        array('title' => 'Works around equipment', 'body' => 'Adapts to vents, skylights, solar mounts and rooftop units.'),
        array('title' => 'Homes and buildings', 'body' => 'Used on residential and commercial low-slope roofs.'),
        array('title' => 'Repairable', 'body' => 'Damaged areas can be patched by welding new membrane in place.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'Is TPO the same as flat roofing?', 'a' => 'No. TPO is a type of membrane; flat roofing describes a roof configuration.'),
      array('q' => 'How long does a TPO roof last?', 'a' => 'It depends on the membrane, the drainage, the quality of the welded seams and details, and regular maintenance. We explain the ratings of the system we propose.'),
      array('q' => 'Can TPO go over my existing roof?', 'a' => 'Sometimes. It depends on the condition and number of existing layers, code requirements and moisture in the old roof. We check before we recommend it.'),
      array('q' => 'Is TPO only for commercial buildings?', 'a' => 'No. It is also used on the low-slope sections of homes, such as flat roofs and additions.'),
      array('q' => 'What does the cost depend on?', 'a' => 'Roof area, insulation, tear-off, penetrations and curbs, edge metal and flashing, rooftop equipment and access. You get the scope and the cost in writing before any work starts.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
