<?php
/**
 * Residential Roofing — landing B2C (brief p. 8).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'photo'   => 155,
    'eyebrow' => 'Residential Roofing',
    'title'   => 'Your home, covered.',
    'body'    => 'Never think about your roof again. Every layer documented, every decision explained, and one project lead from the first visit to the final walkthrough.',
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact', array('type' => 'residential'))),
      array('label' => 'See how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Find a Solution That Fits Your Home',
    'photo'   => 189, // casa terminada con teja asfáltica (galería real)
    'body'  => 'Roof condition, architecture, material preferences, and the requirements of your property all influence the right approach. We discuss options with you before the work begins.',
    'ctas'  => array(
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement'), 'variant' => 'link'),
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair'), 'variant' => 'link'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Care Beyond the Roof',
    'photo'   => 243, // fachada y cochera cubiertas durante la obra (protección de la propiedad)
    'reverse' => true,
    'body'  => 'A roofing project affects the space around your home, too. Our approach emphasizes property protection, safe work practices, and cleanup as part of the project.',
    'tone'  => 'muted',
    'ctas'  => array(array('label' => 'Learn how we work', 'url' => pcr_url('our-process'), 'variant' => 'link')),
  ));


  get_template_part('template-parts/section', null, array(
    'title' => 'Materials That Complement Your Property',
    'photo'   => 167, // techo de teja de barro terminado
    'body'  => 'Explore shingle, metal and tile roofing options. We help you consider their appearance and suitability for your roof.',
    'ctas'  => array(
      array('label' => 'Asphalt Shingles', 'url' => pcr_url('asphalt-shingle-roofing'), 'variant' => 'link'),
      array('label' => 'Metal Roofing', 'url' => pcr_url('metal-roofing'), 'variant' => 'link'),
      array('label' => 'Tile Roofing', 'url' => pcr_url('tile-roofing'), 'variant' => 'link'),
    ),
  ));

  get_template_part('template-parts/faq', null, array(
    // Skyline de San Francisco (biblioteca de medios) como fondo de la sección
    'media' => 'san-francisco-skyline-2026-09',
    'title'  => 'Frequently Asked Questions',
    'schema' => true,
    // Respuestas basadas solo en lo que el sitio ya promete (sin plazos, precios, garantías ni financiamiento sin validar).
    'items'  => array(
      array('q' => 'Do I need to know which material I want?', 'a' => 'No. Start by telling us about your property and roofing concerns so we can discuss the options.'),
      array('q' => 'What happens during the first visit?', 'a' => 'We look at your roof, the attic when it’s accessible and the details where problems usually start. Then we walk you through what we found, including what your roof doesn’t need.'),
      array('q' => 'How do I know if I need a repair or a new roof?', 'a' => 'It depends on the condition of the roof and how far the problem goes. We explain both options with photos, so you can decide with the full picture.'),
      array('q' => 'Which roofing materials can I choose from for my home?', 'a' => 'Asphalt shingle, metal and tile are the most common choices for homes. We explain how each one looks, how it ages in Bay Area weather and whether it suits your roof.'),
      array('q' => 'Will I get the scope and cost in writing?', 'a' => 'Yes. The scope, the schedule and the cost are in writing before any work starts.'),
      array('q' => 'Do I need to be home during the work?', 'a' => 'Not necessarily. We agree on access before the start date, and your project lead keeps you updated on what was done each day.'),
      array('q' => 'How do you protect my garden, walkways and driveway?', 'a' => 'Your property gets covered before your roof gets opened. Gardens, walkways and facades first, and the site is cleaned every afternoon with a magnetic sweep for nails.'),
      array('q' => 'Will my neighbors be informed?', 'a' => 'Yes. The homes around your project get a note before we start, with who to call if they have questions.'),
      array('q' => 'What do I receive when the project is finished?', 'a' => 'The Roof Record: photos of each layer before it was covered, the materials we installed and the documents for your property.'),
    ),
  ));

  // Cierre de la página: formulario + mapa (sustituye al aviso para vecinos y al CTA final)
  get_template_part('template-parts/form-map');
  ?>
</main>

<?php get_footer();
