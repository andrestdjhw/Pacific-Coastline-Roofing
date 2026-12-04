<?php
/**
 * Panel "Cookie settings" (enlace en el footer y en los avisos de mapas / reseñas). Lo maneja src/scripts/consent.js.
 * Misma base de marca que el modal de bienvenida: Coastal Fog, titular Archivo Expanded, Plex Mono en etiquetas, radio 0.
 * Categorías:
 *  - necessary: siempre activa (preferencias del sitio y protección de formularios)
 *  - embeds: Google Maps y el widget de reseñas de Trustindex (pcr_consent_embed en inc/helpers.php)
 *  - analytics: solo aparece cuando se instale GA4 (filtro pcr_has_analytics); track() la respeta (src/scripts/analytics.js)
 * Por defecto todo lo opcional está permitido (modelo opt-out de California); el visitante puede apagarlo aquí.
 */
$has_analytics = (bool) apply_filters('pcr_has_analytics', false);
$rows = array(
  array('key' => 'necessary', 'label' => 'Strictly necessary', 'tag' => 'always on', 'body' => 'Remember your choices on this site, such as these settings, the welcome message and the chat greeting, and protect our forms from spam.'),
  array('key' => 'embeds', 'label' => 'Maps and reviews', 'tag' => 'google · trustindex', 'body' => 'Google Maps and our Google reviews widget by Trustindex load content from their servers and may set their own cookies.'),
);
if ($has_analytics) {
  $rows[] = array('key' => 'analytics', 'label' => 'Analytics', 'tag' => 'google analytics', 'body' => 'Measure how the site is used, such as calls and inspection requests, so we can improve it.');
}
?>
<dialog id="pcr-cookie-settings" class="pcr-welcome m-auto w-[min(40rem,calc(100%-2rem))] max-h-[calc(100dvh-2rem)] overflow-y-auto bg-fog p-0 text-ink shadow-2xl shadow-ink/40 backdrop:bg-ink/70 backdrop:backdrop-blur-sm" aria-labelledby="pcr-cookie-title">
  <form method="dialog" class="pcr-welcome__body relative p-8 sm:p-10" data-consent-form>
    <button type="button" class="absolute right-3 top-3 flex h-11 w-11 items-center justify-center text-ink transition-colors hover:bg-ink hover:text-fog" data-consent-close aria-label="Close cookie settings">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" class="h-5 w-5" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
    </button>

    <p class="font-mono text-sm lowercase text-accent">your privacy</p>
    <h2 id="pcr-cookie-title" class="mt-4 w-fit text-[1.75rem] font-bold leading-[1.02] tracking-tight sm:text-4xl" data-no-split>
      Cookie settings
      <span class="notched-line mt-5 w-full" aria-hidden="true"></span>
    </h2>
    <p class="text-plain mt-6 leading-relaxed text-ink-muted">
      Choose what this site may load. You can change it any time from Cookie Settings in the footer. Details in our <a class="text-accent underline underline-offset-4 hover:text-accent-hover" href="<?php echo esc_url(pcr_url('privacy-policy') . '#cookies'); ?>">Privacy Policy</a>.
    </p>

    <ul class="mt-8 border-t border-ink/15">
      <?php foreach ($rows as $r) : $id = 'pcr-consent-' . $r['key']; $locked = $r['key'] === 'necessary'; ?>
        <li class="flex items-start justify-between gap-6 border-b border-ink/15 py-5">
          <div>
            <label for="<?php echo esc_attr($id); ?>" class="font-semibold text-ink"><?php echo esc_html($r['label']); ?></label>
            <p class="mt-1 font-mono text-xs text-ink-muted"><?php echo esc_html($r['tag']); ?></p>
            <p id="<?php echo esc_attr($id); ?>-desc" class="mt-2 text-sm leading-relaxed text-ink-muted"><?php echo esc_html($r['body']); ?></p>
          </div>
          <span class="pcr-switch relative mt-1 inline-flex shrink-0">
            <input type="checkbox" role="switch" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($r['key']); ?>" class="peer sr-only" aria-describedby="<?php echo esc_attr($id); ?>-desc" <?php echo $locked ? 'checked disabled' : 'checked'; ?>>
            <span class="block h-7 w-12 bg-ink/20 ring-1 ring-inset ring-ink/20 transition-colors peer-checked:bg-ink peer-checked:ring-ink peer-disabled:opacity-60 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bridge" aria-hidden="true"></span>
            <span class="pointer-events-none absolute left-1 top-1 h-5 w-5 bg-fog transition-transform duration-300 peer-checked:translate-x-5 peer-checked:bg-bridge" aria-hidden="true"></span>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="mt-8 flex flex-wrap items-center gap-x-4 gap-y-3">
      <button type="button" class="<?php echo esc_attr(pcr_button_classes('primary')); ?>" data-consent-save>Save settings</button>
      <button type="button" class="<?php echo esc_attr(pcr_button_classes('secondary')); ?>" data-consent-all>Allow all</button>
      <button type="button" class="font-mono text-sm font-medium text-accent hover:text-accent-hover" data-consent-necessary>Only necessary</button>
    </div>
    <p class="mt-5 font-mono text-xs text-ink-muted" data-consent-status role="status" aria-live="polite"></p>
  </form>
</dialog>
