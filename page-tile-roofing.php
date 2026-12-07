<?php
/**
 * Tile Roofing (brief p. 18). Validar clay/concrete y evaluación estructural; no prometer compatibilidad.
 * Ampliada por la auditoría de Eunice (2026-12-07, punto 8): ventajas, vida útil, costo y clima de la Bahía.
 * Sin precios ni años de garantía. Fotos reales de la galería (teja de barro): 070 (hero), 066, 069, 068.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'photo'    => 70,
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Tile Roofing in the Bay Area',
    'intro'    => 'Clay and concrete tile give a roof a distinctive look and a durable surface. Tile is heavy, and what keeps the water out is the underlayment beneath it, so the structure and the underlayment matter as much as the tile itself.',
    'sections' => array(
      array('photo' => 66, 'title' => 'The Layer Under the Tile', 'body' => array(
        'On a tile roof, the tile sheds most of the water, but the underlayment is the real waterproofing. It usually wears out long before the tile does.',
        'When that happens, intact tiles can often be lifted, the underlayment and flashing replaced, and the same tiles relaid. We tell you which tiles can be reused and how many need replacing.',
      )),
      array('photo' => 69, 'title' => 'Appearance and Structure', 'body' => array(
        'Tile suits the Spanish and Mediterranean revival homes found across the Bay Area, and its profile is a big part of the look of the house.',
        'Tile is much heavier than shingles or metal. Converting a roof to tile is not always possible, and it requires an evaluation of the structure before any decision.',
      )),
      array('photo' => 68, 'title' => 'What Shapes the Cost', 'body' => array(
        'Clay or concrete, the tile profile, how many tiles can be reused, the underlayment and flashing work, matching replacement tiles, the complexity of the roof and access all affect the price.',
        'You get the scope and the cost in writing before any work starts, with each item explained.',
      )),
    ),
    'signs'    => array(
      'eyebrow' => 'why owners choose tile',
      'title'   => 'What tile does well',
      'intro'   => 'A long-lasting surface with a look no other material matches, on a structure that can carry it.',
      'items'   => array(
        array('title' => 'Durable surface', 'body' => 'The tile itself can last for decades with proper care.'),
        array('title' => 'Classic profiles', 'body' => 'Barrel and flat profiles that define the style of the house.'),
        array('title' => 'Noncombustible', 'body' => 'Clay and concrete do not burn; the rating depends on the assembly.'),
        array('title' => 'Lasting color', 'body' => 'Clay tile keeps its color through the body of the tile.'),
        array('title' => 'Reusable tiles', 'body' => 'Intact tiles can often be relaid over new underlayment.'),
        array('title' => 'Bay Area style', 'body' => 'Fits the revival architecture found in many neighborhoods.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'How long does a tile roof last?', 'a' => 'The tile itself can last for decades. The underlayment beneath it usually needs attention first, and replacing it while reusing the tile is often the right move.'),
      array('q' => 'My tiles look fine, so why does the roof leak?', 'a' => 'Because the tile is not the waterproofing. A worn underlayment or a failed flashing under intact tiles is a common cause of leaks.'),
      array('q' => 'Can you match broken tiles?', 'a' => 'We look for matching or compatible tiles for your profile and color, and we tell you before the work starts if an exact match is not available.'),
      array('q' => 'Can any roof be converted to tile?', 'a' => 'Not necessarily. The structure and roof configuration must be evaluated first, because tile is much heavier than other materials.'),
      array('q' => 'What does the cost depend on?', 'a' => 'Clay or concrete, the profile, how many tiles can be reused, underlayment and flashing work, replacement tiles, roof complexity and access. You get the scope and the cost in writing before any work starts.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement')),
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
