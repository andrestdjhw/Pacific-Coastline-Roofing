<?php
/**
 * Datos de contacto en formato "tabla de bitácora" (propuesta de marca p. 43) + mapa de cobertura.
 * Integra lo que ya funciona en el sitio actual: teléfonos, correo, oficina, horario, licencia y mapa de Google.
 * Solo muestra los datos con valor en inc/site-config.php.
 * Args: eyebrow, title, body, show_map (bool), tone (default|muted).
 */
$a = wp_parse_args($args, array(
  'eyebrow'  => 'Contact Details',
  'title'    => 'Reach Our Team',
  'body'     => '',
  'show_map' => true,
  'tone'     => 'default',
));

$c = pcr_site_config()['contact'];
$phones = !empty($c['phones']) ? $c['phones'] : (!empty($c['phone']) ? array(array('label' => '', 'number' => $c['phone'])) : array());
// Las líneas secundarias (directo de Juan, oficina, recepcionista) solo aparecen en la página de Contact.
if (is_page('contact') && !empty($c['phonesSecondary'])) {
  $phones = array_merge($phones, $c['phonesSecondary']);
}

$rows = array();
foreach ($phones as $p) {
  $rows[] = array(
    'label' => $p['label'] ? strtolower($p['label']) : 'phone',
    'html'  => sprintf('<a class="hover:text-accent" href="tel:+1%s">%s</a>', esc_attr(preg_replace('/\D/', '', $p['number'])), esc_html($p['number'])),
  );
}
if (!empty($c['whatsapp'])) {
  $rows[] = array('label' => 'whatsapp', 'html' => sprintf('<a class="hover:text-accent" href="https://wa.me/%s" target="_blank" rel="noopener noreferrer">Message us<span class="sr-only"> on WhatsApp (opens in a new tab)</span></a>', esc_attr($c['whatsapp'])));
}
if (!empty($c['email'])) {
  $rows[] = array('label' => 'email', 'html' => sprintf('<a class="break-all hover:text-accent" href="mailto:%1$s">%1$s</a>', esc_html($c['email'])));
}
$addrs = !empty($c['addresses']) ? $c['addresses'] : (!empty($c['address']) ? array(array('address' => $c['address'], 'url' => isset($c['addressUrl']) ? $c['addressUrl'] : '')) : array());
foreach ($addrs as $i => $ad) {
  $rows[] = array('label' => $i ? 'address 2' : 'address', 'html' => !empty($ad['url'])
    ? sprintf('<a class="hover:text-accent" href="%s" target="_blank" rel="noopener noreferrer">%s<span class="sr-only"> (opens in a new tab)</span></a>', esc_url($ad['url']), esc_html($ad['address']))
    : esc_html($ad['address']));
}
if (!empty($c['hours'])) {
  $rows[] = array('label' => 'hours', 'html' => esc_html($c['hours']));
}
if (!empty($c['license'])) {
  $rows[] = array('label' => 'license', 'html' => esc_html($c['license'] . (!empty($c['bonded']) ? ' · ' . $c['bonded'] : '')));
}

if (!$rows) {
  return;
}
$map = $a['show_map'] && !empty($c['mapEmbed']);
?>
<section class="<?php echo $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white'; ?>">
  <div class="mx-auto grid max-w-7xl gap-12 px-6 py-20 md:py-28 <?php echo $map ? 'lg:grid-cols-12' : ''; ?>">
    <div class="<?php echo $map ? 'lg:col-span-5' : 'max-w-2xl'; ?>" data-reveal="up">
      <?php pcr_eyebrow($a['eyebrow']); ?>
      <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
      <?php if ($a['body']) : ?>
        <p class="mt-5 text-lg leading-relaxed text-ink-muted"><?php echo esc_html($a['body']); ?></p>
      <?php endif; ?>

      <!-- Tabla de bitácora: etiqueta a la izquierda, dato a la derecha, solo líneas horizontales -->
      <dl class="mt-10 border-b border-ink/15">
        <?php foreach ($rows as $row) : ?>
          <div class="grid grid-cols-[6.5rem_1fr] gap-4 border-t border-ink/15 py-4">
            <dt class="font-mono text-sm text-ink-muted"><?php echo esc_html($row['label']); ?></dt>
            <dd class="font-mono text-sm font-medium text-ink"><?php echo $row['html']; // Escapado al construir $rows. ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>

    <?php if ($map) : ?>
      <div class="lg:col-span-7" data-reveal="up" style="--d: 120ms">
        <!-- Mapa de cobertura (mismo embed que el sitio actual). Gris para respetar la luz difusa de la marca. -->
        <div class="relative aspect-[4/3] overflow-hidden rounded-sm bg-surface ring-1 ring-line">
          <?php ob_start(); ?>
          <iframe
            src="<?php echo esc_url($c['mapEmbed']); ?>"
            title="Map of our San Francisco Bay Area service region"
            class="absolute inset-0 h-full w-full border-0 grayscale-[0.7] contrast-[1.05]"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
          <?php echo pcr_consent_embed(ob_get_clean(), 'map'); ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
