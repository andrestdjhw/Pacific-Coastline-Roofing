<?php
/**
 * Formulario de contacto (React ContactForm, #pcr-contact-form) + mapa de la oficina.
 * Sustituye al aviso para vecinos (door-hanger) en Residential y Our Process.
 * Solo una por página: el id del formulario es único (no usar junto a contact-section).
 * El mapa marca la dirección de la oficina (contact.address); si no hay, usa el embed general (contact.mapEmbed).
 * Args: eyebrow, title, body, type (tipo de propiedad que se pasa al formulario como contexto, opcional).
 */
$a = wp_parse_args($args, array(
  'eyebrow' => 'schedule an inspection',
  'title'   => 'Tell us about your roof.',
  'body'    => 'Share a few details about your property. Your project lead reviews it and calls you back with a clear next step.',
));
$c = pcr_site_config()['contact'];
$map_src = !empty($c['address'])
  ? 'https://maps.google.com/maps?q=' . rawurlencode($c['address']) . '&z=12&hl=en&output=embed'
  : (!empty($c['mapEmbed']) ? $c['mapEmbed'] : '');
$tel = !empty($c['phone']) ? 'tel:+1' . preg_replace('/\D/', '', $c['phone']) : '';
?>
<section id="estimate" class="scroll-mt-24 bg-fog" aria-labelledby="form-map-title">
  <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 md:py-28 lg:grid-cols-12 lg:gap-12">
    <!-- Formulario -->
    <div class="lg:col-span-7">
      <div data-reveal="up">
        <p class="font-mono text-sm text-accent"><?php echo esc_html($a['eyebrow']); ?></p>
        <h2 id="form-map-title" class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
        <p class="mt-5 max-w-xl text-lg leading-relaxed text-ink-muted"><?php echo esc_html($a['body']); ?></p>
      </div>
      <div class="mt-10 bg-white p-6 shadow-2xl shadow-ink/10 ring-1 ring-ink/10 md:p-10" data-reveal="up" style="--d: 120ms">
        <span class="block h-1 w-12 bg-accent" aria-hidden="true"></span>
        <p class="mt-3 font-mono text-sm text-ink-muted">no pressure, just a clear answer.</p>
        <div id="pcr-contact-form" class="mt-6">
          <noscript><p class="text-ink-muted">Please enable JavaScript to send the form, or call us at <?php echo esc_html($c['phone'] ?? ''); ?>.</p></noscript>
        </div>
      </div>
    </div>

    <!-- Mapa + datos de la oficina -->
    <div class="flex flex-col lg:col-span-5" data-reveal="up" style="--d: 200ms">
      <?php if ($map_src) : ?>
        <div class="relative min-h-[22rem] flex-1 overflow-hidden bg-surface ring-1 ring-ink/10">
          <?php ob_start(); ?>
          <iframe
            src="<?php echo esc_url($map_src); ?>"
            title="<?php echo esc_attr(!empty($c['address']) ? 'Map: ' . $c['address'] : 'Map of our San Francisco Bay Area service region'); ?>"
            class="absolute inset-0 h-full w-full border-0 grayscale-[0.7] contrast-[1.05]"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
          <?php echo pcr_consent_embed(ob_get_clean(), 'map'); ?>
        </div>
      <?php endif; ?>
      <table class="log-table mt-6 text-ink">
        <tbody>
          <?php if (!empty($c['address'])) : ?>
            <tr><th scope="row">office</th><td><?php if (!empty($c['addressUrl'])) : ?><a class="hover:text-accent" href="<?php echo esc_url($c['addressUrl']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($c['address']); ?><span class="sr-only"> (opens in a new tab)</span></a><?php else : echo esc_html($c['address']); endif; ?></td></tr>
          <?php endif; ?>
          <?php if ($tel) : ?>
            <tr><th scope="row">phone</th><td><a class="inline-block py-1 hover:text-accent" href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($c['phone']); ?></a></td></tr>
          <?php endif; ?>
          <?php if (!empty($c['hours'])) : ?>
            <tr><th scope="row">hours</th><td><?php echo esc_html($c['hours']); ?></td></tr>
          <?php endif; ?>
          <tr><th scope="row">service area</th><td>san francisco bay area</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
