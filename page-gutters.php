<?php
/**
 * Gutter Services (brief p. 14). Confirmar alcance (instalación, reparación, limpieza, materiales) antes de enumerarlo.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'tiles-plant',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Gutter Services in the Bay Area',
    'intro'    => 'Gutters help direct water away from the roof and surrounding areas. We discuss gutter needs in the context of the roof and the property’s drainage requirements.',
    'sections' => array(
      array('image' => 'house-white', 'title' => 'Roofing and Drainage Work Together', 'body' => 'The roof configuration and drainage paths influence how water moves away from the building.'),
      array('title' => 'Evaluate Your Gutter Needs', 'body' => 'Share the concerns you are experiencing so we can discuss the scope that may be appropriate.'),
      array('image' => 'tiles-brown', 'title' => 'Where Roof Meets Gutter', 'body' => 'The roof edge, drip edge and gutter work as one detail. When they don’t, water can run behind the gutter and into the fascia or the wall below.'),
    ),
    'signs'    => array(
      'eyebrow' => 'signs to look for',
      'title'   => 'When your gutters need attention.',
      'intro'   => 'Gutters fail quietly. These are the signs that water isn’t going where it should.',
      'items'   => array(
        array('title' => 'Water spilling over the edge', 'body' => 'Overflow during rain means the gutter can’t carry the water, or something is blocking it.'),
        array('title' => 'Sagging or pulling away', 'body' => 'Gutters separating from the fascia let water run behind them.'),
        array('title' => 'Stains or peeling paint', 'body' => 'Marks below the gutter line show where water is reaching the walls.'),
        array('title' => 'Water near the foundation', 'body' => 'Pooling or erosion at the base of the house points to downspouts that don’t carry water far enough.'),
        array('title' => 'Plants or debris inside', 'body' => 'Anything growing in a gutter is holding water and adding weight.'),
        array('title' => 'Leaks at joints and corners', 'body' => 'Drips at seams and corners wear the fascia and the siding below.'),
      ),
    ),
    'steps'    => array(
      'eyebrow' => 'how it works',
      'title'   => 'From the first call to clear drainage.',
      'items'   => array(
        array('title' => 'Tell us what you see', 'body' => 'Where the water overflows or stains, when it happens and any photos you have.'),
        array('title' => 'Roof edge and drainage', 'body' => 'We look at the gutters together with the roof edge, the downspouts and where the water ends up.'),
        array('title' => 'Explain the scope', 'body' => 'What we recommend and why, in writing, before any work.'),
        array('title' => 'Work and clean up', 'body' => 'The agreed work is done and the site is left clean.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'Can gutters be evaluated during a roofing project?', 'a' => 'Yes. Tell us about your gutter concerns when you request an inspection, so we can review them together with the roof.'),
      array('q' => 'Why do gutters matter for my roof?', 'a' => 'They carry water away from the roof edge, the walls and the foundation. When they overflow or leak, water reaches the fascia, the siding and the base of the house.'),
      array('q' => 'How do I know if my gutters are the problem?', 'a' => 'Overflow during rain, stains below the gutter line and water near the foundation are common signs. An inspection confirms where the water is going.'),
      array('q' => 'Should gutters be addressed with a new roof?', 'a' => 'It’s a good moment to look at them. The roof edge and the gutters meet at the same detail, so planning both together avoids rework.'),
      array('q' => 'Can clogged gutters cause roof leaks?', 'a' => 'They can. When water backs up at the edge, it can reach the decking and the fascia.'),
      array('q' => 'Do gutters matter for wildfire safety?', 'a' => 'Dry leaves in a gutter can catch embers, which is why keeping gutters clear is part of common wildfire guidance for homes in fire-prone areas.'),
      array('q' => 'What should I tell you when I request an inspection?', 'a' => 'Where you see overflow or stains, when it happens and any photos you have. It helps us prepare the visit.'),
      array('q' => 'Do you look at downspouts too?', 'a' => 'Yes. A gutter only works if the downspout carries the water away from the house, so we review both.'),
    ),
    'form'     => true,
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Maintenance', 'url' => pcr_url('roof-maintenance')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
