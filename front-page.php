<?php
/**
 * Homepage (brief p. 5–6).
 * Orden: hero → divisiones → sistemas → proceso → diferenciadores → casos → reseñas → historia
 *        → áreas de servicio → FAQ → CTA con formulario.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'eyebrow' => 'Pacific Coastline Roofing',
    'title'   => 'Commercial & Residential Roofing in the Bay Area',
    'body'    => 'Your roof deserves a team that understands the details. Pacific Coastline Roofing brings industry experience, clear communication, and careful workmanship to projects that protect your property and your investment.',
    'image'   => 'metal-dormer',
    'size'    => 'large',
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Commercial Roofing', 'url' => pcr_url('commercial-roofing'), 'variant' => 'secondary'),
    ),
  ));

  // TODO: insertar credenciales verificadas bajo el hero cuando estén disponibles (brief p. 6).
  get_template_part('template-parts/pillars', null, array('items' => array(
    array('icon' => 'chat', 'title' => 'Clear Communication'),
    array('icon' => 'check', 'title' => 'Careful Workmanship'),
    array('icon' => 'shield', 'title' => 'Property Protection'),
    array('icon' => 'eye', 'title' => 'Honest Recommendations'),
  )));

  get_template_part('template-parts/cards', null, array(
    'eyebrow' => 'Two Divisions',
    'title'   => 'Roofing Solutions for Every Property Type',
    'columns' => 2,
    'items'   => array(
      array(
        'label' => 'Commercial',
        'title' => 'Commercial Roofing',
        'body'  => 'From commercial buildings to multifamily properties, we help you evaluate roofing needs and coordinate the work around your project requirements.',
        'image' => 'commercial-vents',
        'link'  => array('label' => 'Explore Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      ),
      array(
        'label' => 'Residential',
        'title' => 'Residential Roofing',
        'body'  => 'Protect your home with roofing solutions that consider performance, appearance, and the care your property deserves.',
        'image' => 'house-modern',
        'link'  => array('label' => 'Explore Residential Roofing', 'url' => pcr_url('residential-roofing')),
      ),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'eyebrow' => 'Roofing Systems',
    'title'   => 'The Right Roofing System Starts with the Right Questions',
    'body'    => 'We help you understand the materials, roof conditions, and project requirements that shape the right solution.',
    'image'   => 'metal-seam',
    'tone'    => 'muted',
    'ctas'    => array(array('label' => 'Explore Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/section', null, array(
    'eyebrow' => 'Our Process',
    'title'   => 'Know What Happens at Every Stage',
    'body'    => 'From the first estimate to the final cleanup, our approach is centered on keeping you informed and treating your property with respect.',
    'image'   => 'shingles-carry',
    'reverse' => true,
    'ctas'    => array(array('label' => 'Learn About Our Process', 'url' => pcr_url('our-process'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/cards', null, array(
    'eyebrow'  => 'Why PCR',
    'title'    => 'Quality Without Shortcuts',
    'intro'    => 'Good roofing work is about more than what you see when the project is finished. It begins with understanding the scope, preparing the property, and paying attention to the details throughout the work.',
    'tone'     => 'dark',
    'numbered' => true,
    'items'    => array(
      array('label' => 'Communication', 'title' => 'Clear expectations before work begins.'),
      array('label' => 'Property care', 'title' => 'Respect for your property, from preparation through cleanup.'),
      array('label' => 'Integrity', 'title' => 'Honest conversations about your roofing needs and options.'),
    ),
  ));

  // Sin foto: el brief prohíbe presentar stock como proyectos de PCR.
  get_template_part('template-parts/section', null, array(
    'eyebrow' => 'Our Work',
    'title'   => 'Experience You Can See',
    'body'    => 'Explore the roofing systems, property types, and project details behind our work.',
    'ctas'    => array(array('label' => 'View Our Projects', 'url' => pcr_url('projects'), 'variant' => 'link')),
  ));

  // Solo se muestra si hay reseñas reales publicadas con autorización (wp-admin → Reviews).
  get_template_part('template-parts/reviews');

  get_template_part('template-parts/section', null, array(
    'eyebrow' => 'Our Story',
    'title'   => 'Built on Experience. Defined by Integrity.',
    'body'    => 'Our roots are in years of roofing work, referrals, and a commitment to building a company people can trust.',
    'image'   => 'tiles-brown',
    'tone'    => 'muted',
    'ctas'    => array(array('label' => 'Get to Know PCR', 'url' => pcr_url('about'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/service-areas', null, array(
    'ctas' => array(
      array('label' => 'Check Project Availability', 'url' => pcr_url('contact')),
      array('label' => 'Service Areas', 'url' => pcr_url('service-areas'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/faq', null, array(
    'title' => 'Questions Before Your Roofing Project?',
    'tone'  => 'default',
    'items' => pcr_general_faqs(),
    'ctas'  => array(array('label' => 'Explore More Resources', 'url' => pcr_url('resources'), 'variant' => 'link')),
  ));

  // CTA final del brief + formulario.
  get_template_part('template-parts/contact-section', null, array(
    'eyebrow' => 'Get Started',
    'title'   => 'Let’s Talk About Your Roofing Project',
    'body'    => 'Tell us what you need and where your property is located. We’ll review your request and discuss the next steps.',
    'image'   => 'house-white',
  ));
  ?>
</main>

<?php get_footer();
