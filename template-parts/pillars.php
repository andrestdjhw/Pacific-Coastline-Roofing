<?php
/**
 * Franja de pilares bajo el hero (mensajes del copy del brief, sin cifras).
 * Args: items [['icon' => 'chat|shield|check|home', 'title' => '']].
 */
$items = isset($args['items']) ? $args['items'] : array();
$icons = array(
  'chat'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6 3-3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v13Z"/>',
  'check'  => '<path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
  'shield' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 6v6c0 5 3.4 8.5 8 9 4.6-.5 8-4 8-9V6l-8-3Z"/>',
  'eye'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/><circle cx="12" cy="12" r="3"/>',
);
?>
<section class="relative z-10 -mt-12 px-6" aria-label="Our approach">
  <ul style="--d: 450ms" class="animate-hero-in mx-auto grid max-w-7xl gap-px overflow-hidden rounded-3xl bg-line shadow-2xl shadow-ink/10 ring-1 ring-line sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($items as $i => $item) : ?>
      <li class="flex items-center gap-4 bg-white p-6 md:p-8">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-accent-soft text-accent" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><?php echo $icons[$item['icon']]; ?></svg>
        </span>
        <span class="font-display text-lg font-bold leading-snug text-ink"><?php echo esc_html($item['title']); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
