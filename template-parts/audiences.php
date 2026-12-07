<?php
/**
 * Commercial: mensajes para property managers / HOA y para contratistas / desarrolladores (CLAUDE_PCR.md §1 y §7),
 * en dos tarjetas con foto como las puertas residencial / comercial de la home (pcr_photo_card).
 * Fotos reales de la galería de proyectos (pcr_photo): 97 techo entre edificios residenciales, 72 obra en curso.
 * Más la línea de cool roof (CRRC) pendiente de confirmar con Juan.
 */
$audiences = array(
  array('photo' => 97, 'alt' => 'Flat roof among residential buildings in the San Francisco Bay Area', 'label' => 'property managers and HOAs', 'title' => 'Fewer surprises for the people you answer to.', 'body' => 'One responsible lead for each building and clear updates on what was done, what’s next and what it means for your residents.'),
  array('photo' => 72, 'alt' => 'Roofing materials staged on a roof during a project in the San Francisco Bay Area', 'label' => 'contractors and developers', 'title' => 'Written scope, schedule and cost before we start.', 'body' => 'Scope, calendar and cost in writing, so the roof fits the rest of your project schedule.'),
);
?>
<section class="bg-fog">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <ul class="grid gap-4 md:grid-cols-2 md:gap-6">
      <?php foreach ($audiences as $i => $a) : ?>
        <li data-reveal="up" style="--d: <?php echo 120 * $i; ?>ms">
          <?php echo pcr_photo_card(array(
            'img'    => pcr_photo($a['photo'], array('class' => '', 'sizes' => '(min-width: 768px) 50vw, 100vw', 'alt' => $a['alt'])),
            'url'    => pcr_url('contact', array('type' => 'commercial')),
            'index'  => sprintf('%02d / 02', $i + 1),
            'label'  => $a['label'],
            'title'  => $a['title'],
            'tag'    => 'h2',
            'body'   => $a['body'],
            'link'   => 'Schedule an inspection',
            'sr'     => 'for ' . $a['label'],
            'height' => 'h-[30rem] lg:h-[36rem]',
            'size'   => 'lg',
          )); ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if (pcr_show_placeholders()) : // Solo se publica cuando Juan lo confirme ?>
    <p class="mt-12 border-t border-ink/20 pt-6 font-mono text-sm text-ink">
      cool roofs · We specify CRRC-rated products when the California Energy Code requires a cool roof. <?php echo pcr_confirm('con Juan'); ?>
    </p>
    <?php endif; ?>
  </div>
</section>
