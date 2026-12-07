<?php
/**
 * Asphalt Shingle Roofing (brief p. 16). Confirmar fabricantes, colores, perfiles y clasificaciones.
 * Ampliada por la auditoría de Eunice (2026-12-07, punto 8): ventajas, vida útil, costo y clima de la Bahía.
 * Sin precios, años de garantía ni marcas: solo lo que se puede decir sin datos del cliente.
 * Fotos reales de la galería: 271 (hero), 275, 270.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'photo'    => 271,
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Asphalt Shingle Roofing in the Bay Area',
    'intro'    => 'Asphalt shingles are the most common roof on Bay Area homes. They come in a wide range of colors and profiles, they work on most sloped roofs and they are straightforward to repair when something goes wrong.',
    'sections' => array(
      array('photo' => 275, 'title' => 'Built for Bay Area Weather', 'body' => array(
        'Fog, coastal moisture and winter storms test a shingle roof in different ways than heat does. What keeps water out over time is the system under and around the shingles: the underlayment, the flashing at walls, chimneys and skylights, and ventilation that lets the attic dry out.',
        'On shaded slopes, moss and debris hold moisture against the shingles. We look at those areas closely and tell you what they need.',
      )),
      array('photo' => 270, 'title' => 'What We Look at First', 'body' => array(
        'Shingles need enough slope to shed water, so we check the pitch of every section. Low-slope areas such as porches or additions often need a membrane instead.',
        'We also check the condition of the decking, the number of existing layers, the ventilation and the details where the roof meets the house. Those findings shape the scope, not the other way around.',
      )),
      array('photo' => 155, 'title' => 'What Shapes the Cost', 'body' => array(
        'The size and complexity of the roof, how many layers come off, how much decking needs repair, the shingle line you choose, and the flashing and ventilation work all affect the price. Access to the roof matters too.',
        'You get the scope and the cost in writing before any work starts, with each item explained.',
      )),
    ),
    'signs'    => array(
      'eyebrow' => 'why homeowners choose shingles',
      'title'   => 'What shingles do well',
      'intro'   => 'A practical, proven option for most sloped homes, when the details are done right.',
      'items'   => array(
        array('title' => 'Many looks', 'body' => 'Colors and profiles from simple to dimensional, to suit the style of the house.'),
        array('title' => 'Most sloped roofs', 'body' => 'A good fit for the pitch and layout of most Bay Area homes.'),
        array('title' => 'Easy to repair', 'body' => 'Damaged areas can usually be repaired without replacing the whole roof.'),
        array('title' => 'A complete system', 'body' => 'Underlayment, starter, ridge and ventilation designed to work together.'),
        array('title' => 'Accessible upfront', 'body' => 'Usually a lower starting cost than metal or tile for the same roof.'),
        array('title' => 'Lighter weight', 'body' => 'Rarely needs structural changes, unlike a conversion to tile.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'How long does an asphalt shingle roof last?', 'a' => 'It depends on the shingle line, the ventilation under it, the exposure of each slope and how well the details were installed. Manufacturers rate their products differently, and we walk you through the rating of the line we propose.'),
      array('q' => 'Can I choose the shingle appearance?', 'a' => 'Yes. We show you the colors and profiles available for your roof and explain how each one fits the house and the slope.'),
      array('q' => 'Can new shingles go over the old ones?', 'a' => 'Sometimes, depending on code and the number of existing layers. We usually recommend a tear-off, because it lets us inspect and repair the decking before the new roof goes on.'),
      array('q' => 'Do shingles work on a low-slope roof?', 'a' => 'No. Below a minimum slope, shingles cannot shed water reliably and a membrane system is the right answer. We will tell you which sections of your roof need one.'),
      array('q' => 'What does the cost depend on?', 'a' => 'Roof size and complexity, tear-off, decking repairs, the shingle line, flashing and ventilation work, and access. You get the scope and the cost in writing before any work starts.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement')),
      array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
