<?php
/**
 * Lista con marcas de verificación. Args: items (array de strings).
 */
$items = isset($args['items']) ? $args['items'] : array();
if (!$items) {
  return;
}
?>
<ul class="mt-6 space-y-3">
  <?php foreach ($items as $i => $item) : ?>
    <li class="flex items-start gap-4 rounded-xl bg-white p-4 text-lg font-medium text-ink shadow-sm ring-1 ring-line" data-reveal="up" style="--d: <?php echo (int) $i * 80; ?>ms">
      <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent text-white" aria-hidden="true">
        <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.6l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
      </span>
      <?php echo esc_html($item); ?>
    </li>
  <?php endforeach; ?>
</ul>
