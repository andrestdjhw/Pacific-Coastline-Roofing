<?php
/**
 * Roof Repair (brief p. 12). No prometer servicio 24/7, reparación inmediata ni diagnóstico remoto.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'flashing',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Repair in the Bay Area',
    'intro'    => 'A visible roof concern may have more than one cause. We help assess the reported issue and discuss repair options based on the condition of the roof.',
    'sections' => array(
      array('image' => 'roofer-standing', 'title' => 'Address the Concern, Not Just the Symptom', 'body' => 'Water entry, damaged roofing materials and deteriorated details may require different approaches. The condition of the affected area helps guide the recommended work.'),
      array('title' => 'Understand the Repair Scope', 'body' => 'We explain the proposed work and any relevant limitations before proceeding.'),
      array('image' => 'tiles-dark', 'title' => 'Documented, So You Can See It', 'body' => 'Photos of the affected area before and after the work, with a short explanation of what we found and what we did.'),
    ),
    'signs'    => array(
      'eyebrow' => 'common reasons to call',
      'title'   => 'What usually brings people to us.',
      'intro'   => 'A leak inside doesn’t always start right above it. These are the places we check first.',
      'items'   => array(
        array('title' => 'Stains on ceilings or walls', 'body' => 'Water travels along rafters and decking before it shows, so the source is often somewhere else.'),
        array('title' => 'Wind or storm damage', 'body' => 'Missing, lifted or broken shingles and tiles leave the layers below exposed.'),
        array('title' => 'Leaks around penetrations', 'body' => 'Chimneys, vents and skylights depend on flashing that wears out over time.'),
        array('title' => 'Walls and valleys', 'body' => 'Where the roof meets a wall or two slopes meet, water concentrates and details matter most.'),
        array('title' => 'Overflowing gutters', 'body' => 'Water backing up at the edge can reach the decking and the fascia.'),
        array('title' => 'Moss and debris', 'body' => 'Anything that holds moisture on the roof speeds up wear on the materials.'),
      ),
    ),
    'steps'    => array(
      'eyebrow' => 'how it works',
      'title'   => 'From the first call to a closed repair.',
      'items'   => array(
        array('title' => 'Tell us what you see', 'body' => 'Where the water shows, when it happens and any photos you have.'),
        array('title' => 'We inspect on site', 'body' => 'We trace the source of the problem on the roof, not just the stain inside.'),
        array('title' => 'Options and limits', 'body' => 'What the repair covers, what it doesn’t and whether the rest of the roof needs attention.'),
        array('title' => 'Repair and document', 'body' => 'The work is done, photographed and explained, and the area is cleaned before we leave.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'Can every leak be fixed with a small repair?', 'a' => 'Not necessarily. The source and extent of the problem need to be evaluated on site before defining a repair.'),
      array('q' => 'Can you tell me what’s wrong from photos?', 'a' => 'Photos help us prepare, but we don’t diagnose a roof remotely. The source of a leak is confirmed on site.'),
      array('q' => 'What should I do while I wait for the inspection?', 'a' => 'Move valuables away from the wet area, place a container under drips and take photos of stains and damage. Please don’t go up on the roof yourself.'),
      array('q' => 'Will the repair match my existing roof?', 'a' => 'We match material and color as closely as possible. With older or discontinued materials, we explain the options before the work.'),
      array('q' => 'Is a repair a temporary fix?', 'a' => 'A repair addresses a specific area. If the rest of the roof is near the end of its life, we tell you so you can plan ahead.'),
      array('q' => 'Do you repair flashing?', 'a' => 'Yes. Flashing at walls, chimneys, vents and valleys is one of the most common sources of leaks, and many repairs focus there.'),
      array('q' => 'Will you document the repair?', 'a' => 'Yes. You get photos of the area before and after the work, with an explanation of what was done.'),
      array('q' => 'Will you tell me if I don’t need a repair?', 'a' => 'Yes. We tell you what your roof needs, and what it doesn’t.'),
    ),
    'form'     => true,
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement')),
      array('label' => 'Roof Maintenance', 'url' => pcr_url('roof-maintenance')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
