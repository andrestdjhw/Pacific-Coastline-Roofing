<?php
/**
 * FAQs visibles (sin acordeón, según brief).
 * Args: title, items [['q' => '', 'a' => '']], tone, ctas, class (clases extra de la sección), schema (JSON-LD FAQPage),
 *       media (fragmento del nombre de archivo en la biblioteca de medios): foto de fondo con velo Deep Pacific; la sección pasa a oscura.
 * Sin title, cada pregunta se imprime como H2.
 */
$a = wp_parse_args($args, array('title' => '', 'items' => array(), 'tone' => 'muted', 'ctas' => array(), 'class' => '', 'schema' => false, 'media' => ''));
$media_id = $a['media'] ? pcr_media_id($a['media']) : 0;
$dark = (bool) $media_id;
// Colores según el fondo (claro por defecto; oscuro con foto)
$c = $dark
  ? array('title' => 'text-fog', 'muted' => 'text-fog/85', 'line' => 'border-fog/20', 'track' => 'bg-fog/15', 'num' => 'text-bridge', 'bar' => 'bg-bridge')
  : array('title' => 'text-ink', 'muted' => 'text-ink-muted', 'line' => 'border-ink/15', 'track' => 'bg-ink/10', 'num' => 'text-accent', 'bar' => 'bg-accent');
$bg = $dark ? 'is-dark relative isolate overflow-clip bg-ink text-fog' : ($a['tone'] === 'muted' ? 'bg-surface' : 'bg-white');
$tag = $a['title'] ? 'h3' : 'h2';
?>
<section data-faq class="<?php echo esc_attr(trim($bg . ' ' . ($dark ? str_replace('border-ink/10', '', $a['class']) : $a['class']))); ?>">
  <?php if ($dark) : ?>
    <!-- Foto de fondo (biblioteca de medios) con velo para que el texto se lea -->
    <div class="absolute inset-0 -z-10" aria-hidden="true" data-no-motion>
      <?php echo wp_get_attachment_image($media_id, 'full', false, array('class' => 'h-full w-full object-cover object-[50%_60%] grayscale-[0.2]', 'sizes' => '100vw', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '')); ?>
      <div class="absolute inset-0 bg-ink/60"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-ink/60 via-ink/45 to-ink/70"></div>
      <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-ink/70 to-transparent"></div>
      <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-ink/80 to-transparent"></div>
    </div>
  <?php endif; ?>
  <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 md:grid-cols-12 md:py-28">
    <!-- Columna izquierda fija (sticky) mientras se recorren las preguntas; contador y barra de avance con GSAP (src/scripts/gsap-motion.js) -->
    <div class="md:col-span-4">
      <div class="md:sticky md:top-28" data-reveal="up">
        <?php pcr_eyebrow('FAQ', $dark); ?>
        <?php if ($a['title']) : ?>
          <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance <?php echo $c['title']; ?> md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
        <?php else : // Título visual (no H2: las preguntas ya son H2) para que la columna izquierda no quede vacía ?>
          <p class="mt-4 font-display text-3xl font-bold uppercase leading-[1.05] tracking-tight <?php echo $c['title']; ?> md:text-4xl" aria-hidden="true">Common questions</p>
        <?php endif; ?>
        <div class="pcr-faq-progress mt-10 max-w-xs items-center gap-4 font-mono text-sm <?php echo $c['muted']; ?>" aria-hidden="true">
          <span><span class="<?php echo $c['num']; ?>" data-faq-current>01</span> / <?php echo esc_html(str_pad(count($a['items']), 2, '0', STR_PAD_LEFT)); ?></span>
          <span class="h-0.5 flex-1 <?php echo $c['track']; ?>"><span class="block h-full origin-left <?php echo $c['bar']; ?>" data-faq-bar></span></span>
        </div>
      </div>
    </div>
    <!-- Formato "tabla de bitácora" de la marca: solo líneas horizontales entre filas -->
    <div class="border-b <?php echo $c['line']; ?> md:col-span-8" data-faq-list>
      <?php foreach ($a['items'] as $i => $item) : ?>
        <div class="pcr-faq-item grid gap-3 border-t <?php echo $c['line']; ?> py-7 md:grid-cols-[4rem_1fr] md:gap-6" data-faq-item data-reveal="up" style="--d: <?php echo (int) $i * 80; ?>ms">
          <span class="font-mono text-sm font-medium <?php echo $c['num']; ?>" aria-hidden="true"><?php echo esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></span>
          <div>
            <<?php echo $tag; ?> class="text-plain text-lg font-semibold <?php echo $c['title']; ?> md:text-xl"><?php echo esc_html($item['q']); ?></<?php echo $tag; ?>>
            <p class="mt-3 text-lg leading-relaxed <?php echo $c['muted']; ?>"><?php echo esc_html($item['a']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="md:col-span-8 md:col-start-5">
      <?php pcr_render_ctas($a['ctas'], $dark, 'mt-0'); ?>
    </div>
  </div>
</section>
<?php
// Datos estructurados FAQPage (mismo texto visible, para buscadores).
if ($a['schema'] && $a['items']) {
  $schema = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($item) {
      return array('@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $item['a']));
    }, $a['items']),
  );
  echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
