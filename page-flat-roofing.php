<?php
/**
 * Flat Roofing (brief p. 20). No enumerar PVC, EPDM u otros materiales hasta confirmación.
 * Ampliada por la auditoría de Eunice (2026-12-07, punto 8): ventajas, vida útil, costo y clima de la Bahía.
 * Sin precios ni años de garantía. Solo se nombran la membrana granulada (la de las fotos) y TPO (ficha propia).
 * Fotos: proyecto de techo plano que mandó Juan por WhatsApp (2026-12-07); el stock queda solo de respaldo.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'commercial-vents',
    'media'    => 'IMG_3371.',
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Flat Roofing in the Bay Area',
    'intro'    => 'Flat roofs are common on San Francisco homes and on commercial buildings. They are never truly flat: a good low-slope roof moves water to its drains, and its details around walls, vents and edges keep it watertight.',
    'sections' => array(
      array('image' => 'commercial-vent-glass', 'media' => 'IMG_3365.', 'title' => 'Plan for Drainage and Details', 'body' => array(
        'The condition of the existing roof and how water moves across it help inform the proposed scope.',
        'Standing water, soft spots, worn seams and old flashing at parapets and light wells are the first things we look for. Each one tells us something about what the new roof needs.',
      )),
      array('image' => 'commercial-vents', 'media' => 'IMG_3362.', 'title' => 'Walls, Parapets and Light Wells', 'body' => array(
        'On city buildings, a flat roof usually meets walls on several sides. The membrane has to turn up those walls and be flashed and sealed, because that is where many leaks begin.',
        'Every vent and flue that passes through the roof also gets its own flashing, sealed into the membrane.',
      )),
      array('image' => 'commercial-metal', 'media' => 'IMG_3366.', 'title' => 'What Shapes the Cost', 'body' => array(
        'The roof area, removal of the existing layers, repairs to the decking, the membrane system, the number of vents and flues, parapet and wall flashing, drainage work and access all affect the price.',
        'You get the scope and the cost in writing before any work starts, with each item explained.',
      )),
    ),
    'signs'    => array(
      'eyebrow' => 'what a flat roof needs',
      'title'   => 'Six things a flat roof gets right',
      'intro'   => 'Low-slope roofs forgive less than sloped ones. These are the points we check on every one.',
      'items'   => array(
        array('title' => 'Positive drainage', 'body' => 'Water moves to drains and scuppers instead of standing.'),
        array('title' => 'Sealed penetrations', 'body' => 'Every vent, flue and curb flashed into the membrane.'),
        array('title' => 'Wall flashing', 'body' => 'Membrane turned up and sealed at parapets and walls.'),
        array('title' => 'Finished edges', 'body' => 'Edge metal that holds the membrane and sheds water.'),
        array('title' => 'The right membrane', 'body' => 'A granulated membrane or TPO, chosen for the building.'),
        array('title' => 'Regular checks', 'body' => 'A look after the rainy season catches small problems early.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'Which flat roofing system should I choose?', 'a' => 'The choice depends on the building, existing conditions and project requirements. We explain the options that fit your roof before you decide.'),
      array('q' => 'Is standing water on a flat roof normal?', 'a' => 'Water that is still there a couple of days after the rain is a sign the drainage needs attention. Over time it wears the membrane and finds its way into seams.'),
      array('q' => 'How long does a flat roof last?', 'a' => 'It depends on the membrane, the drainage, the quality of the details and maintenance. A roof that drains well and is checked regularly lasts longer.'),
      array('q' => 'How often should a flat roof be inspected?', 'a' => 'A check after the rainy season, and after any major storm, catches most problems while they are still small.'),
      array('q' => 'What does the cost depend on?', 'a' => 'Roof area, tear-off, decking repairs, the membrane system, vents and flues, wall flashing, drainage work and access. You get the scope and the cost in writing before any work starts.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'TPO Roofing', 'url' => pcr_url('tpo-roofing')),
      array('label' => 'Roof Maintenance', 'url' => pcr_url('roof-maintenance')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
