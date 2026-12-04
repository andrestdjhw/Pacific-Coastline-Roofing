<?php
/**
 * Contact & Lead Capture (brief p. 27). El formulario es el componente React ContactForm.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/contact-section', null, array(
    'heading_tag'     => 'h1',
    'animate_on_load' => true,
  ));

  get_template_part('template-parts/contact-details', null, array(
    'title' => 'Prefer to Call or Write?',
    'body'  => 'Reach our team directly during office hours, or send your project details through the form above at any time.',
  ));
  ?>
</main>

<?php get_footer();
