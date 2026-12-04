<?php
/**
 * Aviso para vecinos: "A note from the crew working next door." (CLAUDE_PCR.md §7, lámina 15_door_hanger_vecinos.png).
 * Door hanger maquetado en HTML: frente (titular) y reverso (tabla de bitácora: hours / duration / cleanup / nails / questions).
 * Los valores que dependen de cada obra o no están confirmados se marcan con pcr_confirm().
 */
$c = pcr_site_config()['contact'];
?>
<section class="bg-white" aria-labelledby="neighbors-title">
  <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:py-28 lg:grid-cols-3 lg:gap-16">
    <div data-reveal="up">
      <p class="font-mono text-sm text-accent">neighbors</p>
      <h2 id="neighbors-title" class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('A note from the crew working next door.'); ?></h2>
      <p class="mt-6 leading-relaxed text-ink-muted">Before we start, the homes around your project get a note with our hours, how long we’ll be there and who to call. Your neighbors shouldn’t have to wonder either.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:col-span-2" data-reveal="up" style="--d: 120ms">
      <!-- Frente -->
      <div class="flex flex-col bg-fog text-ink shadow-xl shadow-ink/10">
        <div class="relative h-56 overflow-hidden bg-ink">
          <?php echo pcr_photo(155, array('class' => 'h-full w-full object-cover grayscale-[0.4]', 'sizes' => '(min-width: 1024px) 30vw, 100vw', 'alt' => '')); ?>
          <span class="absolute left-1/2 top-6 h-16 w-16 -translate-x-1/2 rounded-full bg-white" aria-hidden="true"></span>
        </div>
        <div class="flex flex-1 flex-col p-6">
          <span class="pcr-mask aspect-[1000/124] w-full max-w-[16rem]" style="--src: url('<?php echo esc_url(get_theme_file_uri('/assets/logos/logo-horizontal-bay-area.png')); ?>')" role="img" aria-label="Pacific Coastline Roofing, San Francisco Bay Area"></span>
          <p class="mt-6 font-display text-2xl font-bold uppercase leading-tight">A note from the crew working next door.</p>
        </div>
      </div>
      <!-- Reverso -->
      <div class="flex flex-col bg-fog text-ink shadow-xl shadow-ink/10">
        <div class="bg-ink px-6 pb-6 pt-24 text-fog">
          <p class="font-display text-2xl font-bold uppercase leading-tight">What to expect.</p>
        </div>
        <div class="flex flex-1 flex-col p-6">
          <table class="log-table text-xs">
            <tbody>
              <tr><th scope="row">hours</th><td><?php echo pcr_confirm('horario de obra'); ?></td></tr>
              <tr><th scope="row">duration</th><td>shared before we start</td></tr>
              <tr><th scope="row">cleanup</th><td>debris removed every day, street and driveways kept clear</td></tr>
              <tr><th scope="row">nails</th><td>magnetic sweep every afternoon</td></tr>
              <tr><th scope="row">questions</th><td>call our project lead directly</td></tr>
            </tbody>
          </table>
          <?php if (!empty($c['phone'])) : ?>
            <p class="mt-5 font-display text-lg font-bold uppercase">Juan O. <?php echo esc_html($c['phone']); ?></p>
          <?php endif; ?>
          <p class="mt-1 font-mono text-xs">Thank you for your patience.</p>
        </div>
      </div>
    </div>
  </div>
</section>
