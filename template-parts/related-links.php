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
<nav aria-label="Related pages" class="border-t border-line bg-white">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-8 gap-y-3 px-6 py-8">
    <span class="text-sm font-semibold uppercase tracking-widest text-ink-muted">Explore</span>
    <?php foreach ($a['links'] as $link) : ?>
      <a href="<?php echo esc_url($link['url']); ?>" class="font-semibold text-ink underline underline-offset-4 hover:no-underline"><?php echo esc_html($link['label']); ?></a>
    <?php endforeach; ?>
  </div>
</nav>
