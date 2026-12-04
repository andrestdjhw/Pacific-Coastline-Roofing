<?php
/**
 * Roof Maintenance (brief p. 13). No presentar programas o contratos recurrentes no confirmados.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'tiles-red',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Maintenance in the Bay Area',
    'intro'    => 'Regular attention to roof condition can help identify concerns before they become more disruptive. We discuss maintenance needs according to the system and property.',
    'sections' => array(
      array('image' => 'commercial-metal', 'title' => 'Care for the Existing System', 'body' => 'Roofing materials, drainage and exposed details can require different types of attention over time.'),
      array('title' => 'Plan the Next Steps', 'body' => 'We discuss observed concerns and potential next steps based on the agreed scope.'),
      array('image' => 'commercial-vents', 'title' => 'Small Details, Big Consequences', 'body' => 'Most leaks start at the details: flashing, sealants, penetrations and drainage. Maintenance focuses on those points before they let water in.'),
    ),
    'signs'    => array(
      'eyebrow' => 'what we look at',
      'title'   => 'What a maintenance visit covers.',
      'intro'   => 'The surface you see is only part of the roof. These are the points that usually need attention first.',
      'items'   => array(
        array('title' => 'Flashing and sealants', 'body' => 'Walls, chimneys and valleys, where movement and weather open small gaps.'),
        array('title' => 'Penetrations', 'body' => 'Vents, skylights and solar mounts, each sealed to the roof in its own way.'),
        array('title' => 'Drainage', 'body' => 'Gutters, downspouts, drains and scuppers, so water leaves the roof without backing up.'),
        array('title' => 'Surface condition', 'body' => 'Shingles, tiles, membrane or panels, checked for wear, cracks and loose pieces.'),
        array('title' => 'Debris and growth', 'body' => 'Leaves, needles and moss that hold moisture against the roof.'),
        array('title' => 'After a storm', 'body' => 'Wind and heavy rain are a good reason for a check, even when nothing shows inside.'),
      ),
    ),
    'steps'    => array(
      'eyebrow' => 'how it works',
      'title'   => 'A maintenance visit, step by step.',
      'items'   => array(
        array('title' => 'Visit and inspect', 'body' => 'We look at the roof, its details and its drainage.'),
        array('title' => 'Report with photos', 'body' => 'What we observed, with photos, and what we recommend, if anything.'),
        array('title' => 'Agree on the scope', 'body' => 'You decide what to address now and what to keep an eye on.'),
        array('title' => 'Work and clean up', 'body' => 'The agreed work is done and the site is left clean.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'How often should a roof be maintained?', 'a' => 'It depends on the system, its age and its exposure, such as nearby trees or coastal wind. Many owners have the roof checked once a year and after major storms.'),
      array('q' => 'Is maintenance worth it on a newer roof?', 'a' => 'Yes. Catching a loose flashing or a clogged drain early is simpler than repairing the damage it causes.'),
      array('q' => 'What do I receive after a maintenance visit?', 'a' => 'A clear summary of what we observed, with photos, and the next steps we recommend, if any.'),
      array('q' => 'Can maintenance extend the life of my roof?', 'a' => 'Addressing small issues early helps the roof perform as intended. How long it lasts still depends on the system, the installation and the exposure.'),
      array('q' => 'What if you find a bigger problem?', 'a' => 'We document it and explain the options, from a targeted repair to planning a replacement. Nothing happens without your approval.'),
      array('q' => 'Do you maintain commercial roofs?', 'a' => 'Yes. We discuss maintenance needs for residential and commercial properties, including TPO, flat and metal roofs.'),
      array('q' => 'Should I clean my roof or gutters myself?', 'a' => 'We recommend staying off the roof. Ladders and wet surfaces are a real risk. Tell us what you see and we’ll take a look.'),
      array('q' => 'Do I need maintenance if nothing is leaking?', 'a' => 'That’s the best time. Maintenance is about finding wear before water does.'),
    ),
    'form'     => true,
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair')),
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
    ),
  ));
  ?>
</main>

<?php get_footer();
