<?php
/**
 * Roof Installation (brief p. 10). Validar new construction y retiro de techo existente antes de ampliar el copy.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'roofer-work',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Installation in the Bay Area',
    'intro'    => 'A roofing installation starts with understanding the building, selecting a suitable system, and defining the scope of work. We help you discuss these decisions before work begins.',
    'sections' => array(
      array('image' => 'metal-dormer', 'title' => 'Planning the Right System', 'body' => 'The roof configuration, material requirements and property conditions influence the installation approach. We discuss these factors so you understand the proposed work.'),
      array('title' => 'Preparation and Coordination', 'body' => 'Before installation, we discuss access, site preparation and the steps involved in the agreed scope.'),
      array('image' => 'house-modern', 'title' => 'Materials Explained Before They’re Ordered', 'body' => 'Shingle, metal, tile, TPO and flat roofing systems each behave differently on a building. We explain how the options compare for your roof, so the choice is yours and it’s an informed one.'),
    ),
    'signs'    => array(
      'eyebrow' => 'before we install',
      'title'   => 'What shapes an installation.',
      'intro'   => 'Every roof is a set of decisions. These are the ones we look at before recommending a system.',
      'items'   => array(
        array('title' => 'Roof shape and slope', 'body' => 'Pitch, valleys and transitions determine which systems fit and how each detail is built.'),
        array('title' => 'The structure underneath', 'body' => 'Rafters and decking are checked so the new roof sits on a sound base.'),
        array('title' => 'Bay Area exposure', 'body' => 'Sun, wind, fog and nearby trees change how materials age on your roof.'),
        array('title' => 'Penetrations', 'body' => 'Vents, skylights, chimneys and solar mounts each need their own flashing detail.'),
        array('title' => 'Drainage', 'body' => 'Water has to leave the roof cleanly, through gutters, scuppers or drains.'),
        array('title' => 'Access and site', 'body' => 'Driveways, gardens and neighbors shape how materials arrive and how the site is protected.'),
      ),
    ),
    'steps'    => array(
      'eyebrow' => 'how it works',
      'title'   => 'From the first visit to the final walkthrough.',
      'items'   => array(
        array('title' => 'Listen and assess', 'body' => 'We visit the property, look at the roof and listen to what you need from it.'),
        array('title' => 'Explain the options', 'body' => 'Suitable systems, scope, schedule and cost in writing. Including what your roof doesn’t need.'),
        array('title' => 'Coordinate', 'body' => 'Dates, access, deliveries and a note for the neighbors, set before work starts.'),
        array('title' => 'Protect and execute', 'body' => 'Your property is covered before the roof is opened. Every layer is photographed before it’s closed.'),
        array('title' => 'Complete and clean up', 'body' => 'Magnetic sweep, debris removed and a final walkthrough with you.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'What should I prepare before installation?', 'a' => 'Clear access to the driveway and the sides of the house helps. Before the start date we go over what to move, what we cover and how the site will be protected.'),
      array('q' => 'How do I choose the right roofing system?', 'a' => 'We walk you through the systems that suit your building and explain the trade-offs in appearance, upkeep and how each one handles Bay Area weather. You decide with the full picture.'),
      array('q' => 'Which roofing systems do you install?', 'a' => 'Asphalt shingle, metal, tile, TPO and flat roofing systems. Not every system suits every roof, and we explain why.'),
      array('q' => 'Will I get the scope in writing?', 'a' => 'Yes. The scope, the schedule and the cost are in writing before we start.'),
      array('q' => 'How long does an installation take?', 'a' => 'It depends on the size of the roof, the system and the weather. We share the expected duration with you before work begins.'),
      array('q' => 'Who will be my point of contact?', 'a' => 'One project lead, from the first visit to the final walkthrough. The same person is on site every day.'),
      array('q' => 'Do you document the work?', 'a' => 'Every layer is photographed before it’s closed. At the end you receive the Roof Record, with photos by layer, materials and documents.'),
      array('q' => 'Who handles permits?', 'a' => 'Permit requirements depend on the city and the scope of work. Applicable permits and responsibilities are discussed as part of project coordination.'),
    ),
    'form'     => true,
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
    ),
  ));
  ?>
</main>

<?php get_footer();
