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
<nav aria-label="Related pages" class="bg-surface">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-6 py-10">
    <span class="mr-3 text-xs font-bold uppercase tracking-[0.22em] text-ink-muted">Explore more</span>
    <?php foreach ($a['links'] as $link) : ?>
      <a href="<?php echo esc_url($link['url']); ?>" class="group inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-ink ring-1 ring-line transition-all duration-300 hover:bg-ink hover:text-white hover:ring-ink">
        <?php echo esc_html($link['label']); ?><?php echo pcr_arrow('h-3.5 w-3.5'); ?>
      </a>
    <?php endforeach; ?>
  </div>
</nav>
