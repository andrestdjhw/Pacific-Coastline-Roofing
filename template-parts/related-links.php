<?php
/**
 * Enlaces internos relacionados (brief: "Enlaces internos" de cada página).
 * Args: links [['label' => '', 'url' => '']].
 */
$a = wp_parse_args($args, array('links' => array()));
if (!$a['links']) {
  return;
}
?>
<nav aria-label="Related pages" class="bg-fog">
  <div class="mx-auto max-w-7xl px-6 py-12">
    <p class="flex items-center gap-2 font-mono text-sm text-ink-muted"><span class="h-px w-6 bg-accent" aria-hidden="true"></span>explore more</p>
    <ul class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-<?php echo min(4, count($a['links'])); ?>">
      <?php foreach ($a['links'] as $link) : ?>
        <li>
          <a href="<?php echo esc_url($link['url']); ?>" class="group flex items-center justify-between gap-4 bg-white px-6 py-5 font-display text-lg font-bold uppercase leading-tight text-ink transition-colors duration-300 hover:bg-ink hover:text-fog">
            <?php echo esc_html($link['label']); ?>
            <span class="flex h-9 w-9 shrink-0 items-center justify-center ring-1 ring-ink/20 transition-all duration-300 group-hover:translate-x-1 group-hover:bg-bridge group-hover:text-ink group-hover:ring-bridge" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>
