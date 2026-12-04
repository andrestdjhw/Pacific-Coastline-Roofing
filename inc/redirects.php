<?php
/**
 * Redirecciones 301 desde las URL del sitio actual (joroofinginc.com) a la nueva estructura.
 * Conservan el posicionamiento y los enlaces existentes cuando el dominio apunte a este sitio.
 * /about, /contact y /blog/{slug} mantienen la misma URL y no necesitan redirección.
 */
function pcr_legacy_redirects() {
  return array(
    'services' => 'roofing-services',
    'gallery'  => 'projects',
    'geo'      => 'service-areas',
    'quality-and-safety' => 'our-process', // How We Work fusiona Process y Quality (solo si la página se elimina)
    'geo/tile-roofing-san-francisco-ca'                         => 'tile-roofing',
    'geo/flat-roofing-installation-san-francisco-ca'            => 'flat-roofing',
    'geo/asphalt-shingle-roofing-installation-san-francisco-ca' => 'asphalt-shingle-roofing',
    'geo/metal-roofing-san-francisco-ca'                        => 'metal-roofing',
    'geo/tpo-roofing-san-francisco-ca'                          => 'tpo-roofing',
  );
}

add_action('template_redirect', function () {
  $path = trim((string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH), '/');

  // Paginación del blog antiguo: /blog?page=2 → /blog/page/2/
  if ($path === 'blog' && isset($_GET['page']) && (int) $_GET['page'] > 1) {
    wp_safe_redirect(home_url('/blog/page/' . (int) $_GET['page'] . '/'), 301);
    exit;
  }

  if (!is_404()) {
    return;
  }
  $map = pcr_legacy_redirects();
  if (isset($map[$path])) {
    wp_safe_redirect(pcr_url($map[$path]), 301);
    exit;
  }
});
