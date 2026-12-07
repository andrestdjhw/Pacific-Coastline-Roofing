<?php
/**
 * Commercial Roofing — landing B2B (brief p. 7).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'photo'   => 83,
    'eyebrow' => 'Commercial Roofing',
    'title'   => 'Commercial roofing built around your building.',
    'body'    => 'Written scope, schedule and cost before we start. Fewer surprises for the people you answer to.',
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact', array('type' => 'commercial'))),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));

  // Mensajes por audiencia (CLAUDE_PCR.md §1 y §7)
  get_template_part('template-parts/audiences');

  get_template_part('template-parts/section', null, array(
    'title' => 'Roofing Solutions for Commercial Properties',
    'photo'   => 77, // foto real de la galería (azotea comercial con equipos y tragaluces)
    'body'  => 'Whether you manage an occupied property or coordinate work for a building owner, we discuss the condition of the roof, project requirements and material options before defining the next steps.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'A Clear Scope Makes a Difference',
    'body'  => 'We believe effective roofing work begins with communication. Understanding the proposed scope, access needs, materials and scheduling considerations helps everyone involved prepare for the project.',
    'tone'  => 'muted',
    'ctas'  => array(array('label' => 'Learn About Our Process', 'url' => pcr_url('our-process'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Systems and Services',
    'photo'   => 82, // foto real de la galería (techo blanco con tragaluces y equipos)
    'reverse' => true,
    'body'  => 'Explore TPO, low-slope and metal roofing options, along with installation, replacement, repair and maintenance services. System suitability depends on the building and project requirements.',
    'ctas'  => array(
      array('label' => 'TPO Roofing', 'url' => pcr_url('tpo-roofing'), 'variant' => 'link'),
      array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing'), 'variant' => 'link'),
      array('label' => 'Metal Roofing', 'url' => pcr_url('metal-roofing'), 'variant' => 'link'),
      array('label' => 'Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'link'),
    ),
  ));

  // FAQs comerciales: respuestas basadas en lo que ya dice esta página, audiences.php y CLAUDE_PCR.md (§308, §309, §370).
  // Sin plazos, precios, garantías ni certificaciones sin validar.
  get_template_part('template-parts/faq', null, array(
    // Foto real de la galería como fondo: techo plano con tragaluces sobre la ciudad (1600 px)
    'media' => 'pcr-project-390.webp',
    'title'  => 'Frequently Asked Questions',
    'schema' => true,
    'items'  => array(
      array('q' => 'Can I submit project specifications?', 'a' => 'Yes. Send plans, specs, photos or a previous report with your request. We review them before the site visit so the conversation starts from what you already know.'),
      array('q' => 'What do I get in writing before work begins?', 'a' => 'The scope, the schedule and the cost. You know what will be done, when and for how much before anyone goes up on the roof.'),
      array('q' => 'Who is my point of contact during the project?', 'a' => 'One responsible lead for each building, from the first visit to the final walkthrough. You always know who to call.'),
      array('q' => 'Can you work on an occupied building?', 'a' => 'Yes. Before we start, we go over access, scheduling and how the work will be staged around tenants or residents, so everyone knows what to expect.'),
      array('q' => 'How do you keep property managers and owners informed?', 'a' => 'With clear updates on what was done, what comes next and what it means for your residents or tenants. Every layer is photographed before it is closed.'),
      array('q' => 'Which roofing systems do you install on commercial buildings?', 'a' => 'TPO, low-slope and flat roofing, and metal roofing. The right system depends on the building, its slope, its use and the project requirements.'),
      array('q' => 'What is the difference between TPO and flat roofing?', 'a' => 'TPO is a membrane: the material. Flat roofing describes the shape of the roof: low-slope or nearly flat. A flat roof can be covered with TPO or with other low-slope systems.'),
      array('q' => 'Will my reroof need to be a cool roof?', 'a' => 'Possibly. California’s Energy Code sets cool roof requirements for many reroofs, depending on the roof slope, how much of the roof is replaced and the climate zone. We review what applies to your building before defining the scope.'),
      array('q' => 'Do you only do replacements?', 'a' => 'No. We handle installation, replacement, repair and maintenance. Sometimes a repair or a maintenance plan is the right answer, and we will tell you when it is.'),
      array('q' => 'Do you work with general contractors and developers?', 'a' => 'Yes. Scope, calendar and cost go in writing, so the roof fits the rest of your project schedule.'),
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Discuss Your Commercial Project', 'url' => pcr_url('contact', array('type' => 'commercial'))),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
