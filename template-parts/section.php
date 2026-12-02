<?php
/**
 * Sección editorial: H2 a la izquierda, texto a la derecha.
 * Args: title, body (string|array), ctas, tone (default|muted), list (array de strings).
 */
$a = wp_parse_args($args, array('title' => '', 'body' => '', 'ctas' => array(), 'tone' => 'default', 'list' => array()));
?>
<section class="<?php echo $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white'; ?>">
  <div class="mx-auto grid max-w-6xl gap-8 px-6 py-16 md:grid-cols-12 md:py-24">
    <h2 class="text-3xl font-semibold tracking-tight text-balance text-ink md:col-span-5"><?php echo esc_html($a['title']); ?></h2>
    <div class="space-y-4 md:col-span-7">
      <?php pcr_paragraphs($a['body']); ?>
      <?php if ($a['list']) : ?>
        <ul class="space-y-3 pt-2">
          <?php foreach ($a['list'] as $item) : ?>
            <li class="border-l-2 border-ink pl-4 text-lg text-ink"><?php echo esc_html($item); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php pcr_render_ctas($a['ctas'], false, 'pt-4'); ?>
    </div>
  </div>
</section>
