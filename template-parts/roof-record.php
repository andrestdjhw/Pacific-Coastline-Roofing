<?php
/**
 * Muestra del Roof Record (CLAUDE_PCR.md §7): la carpeta de cierre con fotos por capa, materiales y documentos.
 * Referencia: 16_papeleria_corte_techo.png. Es una MUESTRA: no representa un proyecto real.
 */
$layers = array(1 => array('rafters', 33), 2 => array('decking', 131), 3 => array('underlayment', 177), 4 => array('flashing', 53), 5 => array('roofing', 29));
?>
<section class="bg-marine text-ink" aria-labelledby="record-title">
  <div class="mx-auto grid max-w-7xl gap-12 px-6 py-20 md:py-28 lg:grid-cols-3 lg:gap-16">
    <div data-reveal="up">
      <p class="font-mono text-sm text-ink">the roof record</p>
      <h2 id="record-title" class="mt-4 text-3xl font-bold tracking-tight text-balance md:text-4xl"><?php echo pcr_headline('Every layer, documented. Every decision, explained.'); ?></h2>
      <p class="mt-6 leading-relaxed text-ink/80">At the end of the project you receive a closing folder: photos of each layer before it was covered, the materials we installed and the documents for your property.</p>
      <p class="mt-6 font-mono text-xs text-ink/70">sample record. <?php echo pcr_confirm('contenido final del Roof Record', true); ?></p>
    </div>

    <div class="bg-fog p-6 text-ink shadow-2xl shadow-ink/25 sm:p-8 lg:col-span-2" data-reveal="up" style="--d: 120ms">
      <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
          <span class="pcr-mask aspect-[1000/123] w-56" style="--src: url('<?php echo esc_url(get_theme_file_uri('/assets/logos/logo-horizontal.png')); ?>')" role="img" aria-label="Pacific Coastline Roofing"></span>
        </div>
        <p class="font-mono text-sm text-accent">no. 2026-0142 · roof record</p>
      </div>
      <ul class="mt-8 grid grid-cols-5 gap-2">
        <?php foreach ($layers as $n => $layer) : ?>
          <li>
            <div class="aspect-square overflow-hidden bg-ink/10">
              <?php echo pcr_photo($layer[1], array('class' => 'h-full w-full object-cover grayscale-[0.3]', 'sizes' => '12vw', 'alt' => ucfirst($layer[0]) . ' photographed before it was covered')); ?>
            </div>
            <p class="mt-2 font-mono text-[0.7rem]"><span class="text-accent"><?php printf('%02d', $n); ?></span> <?php echo esc_html($layer[0]); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
      <table class="log-table mt-8">
        <tbody>
          <tr><th scope="row">client</th><td>name and property address</td></tr>
          <tr><th scope="row">project lead</th><td>one name, from first visit to final walkthrough</td></tr>
          <tr><th scope="row">layers</th><td>each one photographed before it’s closed</td></tr>
          <tr><th scope="row">materials</th><td>products, colors and quantities installed</td></tr>
          <tr><th scope="row">documents</th><td>project documents that apply to your property <?php echo pcr_confirm("permisos, inspecciones y garantías"); ?></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
