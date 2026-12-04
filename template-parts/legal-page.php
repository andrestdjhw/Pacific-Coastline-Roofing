<?php
/**
 * Página legal (Privacy Policy, Terms and Conditions): hero corto + índice fijo a la izquierda + texto.
 * El contenido vive en la plantilla (page-privacy-policy.php, page-terms-and-conditions.php) para versionarlo con el tema.
 * Args:
 *  - eyebrow, title, intro
 *  - updated: fecha de última actualización (texto)
 *  - note: aviso visible fuera de producción (pcr_confirm), p. ej. revisión legal pendiente
 *  - sections: [['id' => '', 'title' => '', 'html' => '']]  (html pasa por wp_kses_post)
 *  - related: [['label' => '', 'url' => '']]
 */
$a = wp_parse_args($args, array('eyebrow' => 'legal', 'title' => '', 'intro' => '', 'updated' => '', 'note' => '', 'sections' => array(), 'related' => array()));

get_template_part('template-parts/hero', null, array(
  'eyebrow' => $a['eyebrow'],
  'title'   => $a['title'],
  'body'    => $a['intro'],
));
?>
<section class="bg-white" aria-label="<?php echo esc_attr($a['title']); ?>">
  <div class="mx-auto grid max-w-7xl gap-12 px-6 py-16 md:py-24 lg:grid-cols-12 lg:gap-16">
    <aside class="lg:col-span-4">
      <div class="lg:sticky lg:top-28">
        <table class="log-table text-ink">
          <tbody>
            <?php if ($a['updated']) : ?><tr><th scope="row">last updated</th><td><?php echo esc_html($a['updated']); ?></td></tr><?php endif; ?>
            <tr><th scope="row">applies to</th><td><?php echo esc_html(wp_parse_url(home_url(), PHP_URL_HOST)); ?></td></tr>
          </tbody>
        </table>
        <?php if ($a['note']) : ?><p class="mt-4 font-mono text-xs"><?php echo pcr_confirm($a['note']); ?></p><?php endif; ?>

        <nav aria-label="On this page" class="mt-10 hidden lg:block">
          <p class="font-mono text-sm text-accent">on this page</p>
          <ol class="mt-4 space-y-2 border-l border-ink/10 text-sm">
            <?php foreach ($a['sections'] as $i => $s) : ?>
              <li><a href="#<?php echo esc_attr($s['id']); ?>" class="-ml-px block border-l border-transparent py-0.5 pl-4 text-ink-muted transition-colors hover:border-accent hover:text-ink"><span class="font-mono text-xs text-accent"><?php printf('%02d', $i + 1); ?></span> <?php echo esc_html($s['title']); ?></a></li>
            <?php endforeach; ?>
          </ol>
        </nav>
      </div>
    </aside>

    <div class="pcr-legal max-w-3xl lg:col-span-8">
      <?php foreach ($a['sections'] as $i => $s) : ?>
        <section id="<?php echo esc_attr($s['id']); ?>" class="scroll-mt-28 border-t border-ink/10 py-10 first:border-t-0 first:pt-0" aria-labelledby="<?php echo esc_attr($s['id']); ?>-title">
          <p class="font-mono text-sm text-accent"><?php printf('%02d', $i + 1); ?></p>
          <h2 id="<?php echo esc_attr($s['id']); ?>-title" class="mt-2 text-2xl font-bold tracking-tight text-ink md:text-3xl"><?php echo esc_html($s['title']); ?></h2>
          <div class="mt-5"><?php echo wp_kses_post($s['html']); ?></div>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
get_template_part('template-parts/related-links', null, array('links' => $a['related']));
