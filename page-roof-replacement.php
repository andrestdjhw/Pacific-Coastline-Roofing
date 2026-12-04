<?php
/**
 * Roof Replacement (brief p. 11). No prometer plazos, costos ni retiro completo sin inspección.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'shingles-remove',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Replacement in the Bay Area',
    'intro'    => 'When a roof reaches the point where repairs may no longer address its condition, replacement becomes a decision worth evaluating. We help you understand the existing system and the options available.',
    'sections' => array(
      array('image' => 'shingles-black', 'title' => 'Repair or Replace?', 'body' => 'The condition of the roof, the extent of damage and the needs of the property all matter. An assessment helps establish whether replacement should be considered.'),
      array('title' => 'A Clear Replacement Plan', 'body' => 'We discuss materials, the proposed scope, property protection and the steps involved before work begins.'),
      array('image' => 'shingles-carry', 'title' => 'What’s Underneath Gets Checked', 'body' => 'During a replacement, the layers under the roofing are reviewed as they’re exposed. Damaged decking is documented with photos and discussed with you before anything new goes on top.'),
    ),
    'signs'    => array(
      'eyebrow' => 'signs to look for',
      'title'   => 'When a replacement is worth evaluating.',
      'intro'   => 'None of these means you need a new roof on its own. Together, they’re a reason to have it looked at.',
      'items'   => array(
        array('title' => 'Leaks in more than one place', 'body' => 'Repeated repairs in different areas can point to a roof near the end of its life.'),
        array('title' => 'Damage across large areas', 'body' => 'Curling, cracked or missing shingles or tiles over wide sections, not just one spot.'),
        array('title' => 'Granules in the gutters', 'body' => 'Shingles shedding their surface lose protection against sun and water.'),
        array('title' => 'Soft or uneven spots', 'body' => 'Areas that give underfoot or sag can mean damaged decking below.'),
        array('title' => 'Stains in the attic', 'body' => 'Water marks or daylight through the boards show where the roof is letting go.'),
        array('title' => 'Questions from your insurer', 'body' => 'An insurer asking about the roof’s age or condition is a good moment for a documented inspection.'),
      ),
    ),
    'steps'    => array(
      'eyebrow' => 'how it works',
      'title'   => 'A replacement, step by step.',
      'items'   => array(
        array('title' => 'Listen and assess', 'body' => 'We inspect the roof, the attic when accessible and the details where problems usually start.'),
        array('title' => 'Explain the options', 'body' => 'Repair or replace, with materials, scope, schedule and cost in writing. You decide.'),
        array('title' => 'Coordinate', 'body' => 'Dates, access, deliveries and a note for the neighbors, set before work starts.'),
        array('title' => 'Protect and execute', 'body' => 'Property covered first. Each layer documented as it’s exposed and as it’s rebuilt.'),
        array('title' => 'Complete and clean up', 'body' => 'Magnetic sweep, debris removed, final walkthrough and your Roof Record.'),
      ),
    ),
    'faq'      => array(
      array('q' => 'Will I need to replace my entire roof?', 'a' => 'That depends on the roof condition and the extent of the issue. An assessment shows whether a repair, a partial replacement or a full replacement makes sense.'),
      array('q' => 'How do you decide between repair and replacement?', 'a' => 'We look at the age of the roof, how widespread the damage is and the condition of the layers underneath. We explain both options and tell you plainly when a repair is enough.'),
      array('q' => 'Can I change roofing material when I replace?', 'a' => 'Often, yes. Some systems need a different slope, structure or underlayment. We explain what a change of material involves for your building before you decide.'),
      array('q' => 'What happens if you find damaged decking?', 'a' => 'We stop, photograph it and explain what we found and what it means for the scope before continuing.'),
      array('q' => 'My insurer flagged my roof. Can you help?', 'a' => 'We can inspect the roof and document its condition with photos, so you have clear information to share. We can’t promise an outcome with your insurer.'),
      array('q' => 'How is my property protected?', 'a' => 'Gardens, walkways and facades are covered before the roof is opened, and the site is cleaned every afternoon with a magnetic sweep for nails.'),
      array('q' => 'Will my neighbors know what’s happening?', 'a' => 'Yes. The homes around your project get a note before we start, with who to call if they have questions.'),
      array('q' => 'How long does a replacement take?', 'a' => 'It depends on the size of the roof, the system, what we find underneath and the weather. We share the expected duration before work begins.'),
    ),
    'form'     => true,
    'ctas'    => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair')),
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
      array('label' => 'Our Process', 'url' => pcr_url('our-process')),
    ),
  ));
  ?>
</main>

<?php get_footer();
