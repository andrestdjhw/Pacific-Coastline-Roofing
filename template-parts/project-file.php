<?php
/**
 * Ficha de proyecto en formato bitácora (prompt de 828, home punto 6):
 * número de proyecto en Plex Mono, ciudad, sistema y alcance.
 * Args: photo (HTML), number, title, division, city, system, scope, url. Los datos vacíos muestran [CONFIRMAR].
 */
$a = wp_parse_args($args, array('photo' => '', 'number' => '', 'title' => '', 'division' => '', 'city' => '', 'system' => '', 'scope' => '', 'url' => ''));
$field = function ($value, $what) {
  return $value !== '' ? esc_html($value) : pcr_confirm($what);
};
?>
<article class="group relative flex flex-col bg-white" data-reveal="up">
  <?php if ($a['photo']) : ?>
    <div class="aspect-[4/3] overflow-hidden rounded-sm bg-surface"><?php echo $a['photo']; ?></div>
  <?php endif; ?>
  <div class="flex items-baseline justify-between gap-4 border-b border-ink/15 py-4 font-mono text-sm">
    <span class="text-accent">no. <?php echo $field($a['number'], 'nº proyecto'); ?></span>
    <?php if ($a['division']) : ?><span class="text-ink-muted"><?php echo esc_html(strtolower($a['division'])); ?></span><?php endif; ?>
  </div>
  <?php if ($a['title']) : ?>
    <h3 class="mt-4 text-lg font-bold uppercase text-ink">
      <?php if ($a['url']) : ?><a href="<?php echo esc_url($a['url']); ?>" class="after:absolute after:inset-0 after:content-['']"><?php echo esc_html($a['title']); ?></a><?php else : echo esc_html($a['title']); endif; ?>
    </h3>
  <?php endif; ?>
  <dl class="mt-2 font-mono text-sm">
    <?php foreach (array('city' => 'ciudad', 'system' => 'sistema', 'scope' => 'alcance') as $key => $what) : ?>
      <div class="grid grid-cols-[5rem_1fr] gap-3 border-b border-ink/10 py-2">
        <dt class="text-ink-muted"><?php echo esc_html($key); ?></dt>
        <dd class="text-ink"><?php echo $field($a[$key], $what); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</article>
