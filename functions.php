<?php

require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/images.php');
require_once get_theme_file_path('/inc/site-config.php');
require_once get_theme_file_path('/inc/content.php');
require_once get_theme_file_path('/inc/reviews.php');
require_once get_theme_file_path('/inc/seo.php');
require_once get_theme_file_path('/inc/analytics.php');
require_once get_theme_file_path('/inc/hardening.php');
require_once get_theme_file_path('/inc/post-types.php');
require_once get_theme_file_path('/inc/setup-pages.php');
require_once get_theme_file_path('/inc/forms.php');
require_once get_theme_file_path('/inc/redirects.php');

function pcr_load_assets() {
  $asset = include get_theme_file_path('/build/index.asset.php');

  wp_enqueue_script('pcr-main', get_theme_file_uri('/build/index.js'), $asset['dependencies'], $asset['version'], true);
  wp_add_inline_script('pcr-main', 'window.pcrSite = ' . wp_json_encode(pcr_site_config()) . ';', 'before');

  $css = get_theme_file_path('/build/index.css');
  wp_enqueue_style('pcr-main', get_theme_file_uri('/build/index.css'), array(), file_exists($css) ? filemtime($css) : null);
}

add_action('wp_enqueue_scripts', 'pcr_load_assets');

function pcr_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme', 'pcr_add_support');

/**
 * Favicon con el monograma PCR. Imágenes en assets/favicon/, generadas desde el vector
 * PCR_Claude_Code/assets/monograma_PCR_sobre_deep_pacific.svg (limpiado). Si se sube un "Icono del sitio" en el Personalizador, WordPress usa ese.
 */
function pcr_favicon() {
  if (has_site_icon()) {
    return;
  }
  $dir = get_theme_file_uri('/assets/favicon/');
  printf('<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url($dir . 'favicon.ico'));
  printf('<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url($dir . 'favicon.svg'));
  printf('<link rel="icon" type="image/png" href="%s" sizes="192x192">' . "\n", esc_url($dir . 'pcr-192.png'));
  printf('<link rel="apple-touch-icon" href="%s">' . "\n", esc_url($dir . 'apple-touch-icon.png'));
  echo '<meta name="theme-color" content="#1c2527">' . "\n";
}
add_action('wp_head', 'pcr_favicon');
add_action('admin_head', 'pcr_favicon');

/**
 * UpdraftPlus: carpetas del tema que no entran en el backup de Themes.
 *  - node_modules: dependencias de desarrollo (npm install las regenera); el sitio usa build/.
 *  - PCR_Claude_Code: paquete de trabajo de marca (brief, auditoría, referencias); no lo usa el sitio.
 * La versión gratuita de UpdraftPlus no tiene exclusiones en pantalla para Themes, así que se hace con su filtro.
 */
add_filter('updraftplus_exclude_directory', function ($exclude, $fullpath) {
  $theme = wp_normalize_path(get_template_directory());
  $skip  = array($theme . '/node_modules', $theme . '/PCR_Claude_Code');
  return in_array(wp_normalize_path(untrailingslashit($fullpath)), $skip, true) ? true : $exclude;
}, 10, 2);
