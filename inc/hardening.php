<?php
/**
 * Rendimiento y seguridad desde el tema (auditoría de Eunice 2026-12-07, puntos 15, 17, 18 y 19).
 * Lo que depende del servidor (borrar /readme.html, la cabecera de PHP que agregue LiteSpeed) va en Hostinger
 * o en .htaccess: ver la nota del final.
 */

// 15. Sin el script ni los estilos de emojis de WordPress (el navegador ya muestra los emojis).
add_action('init', function () {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
});
add_filter('emoji_svg_url', '__return_false');
add_filter('wp_resource_hints', function ($urls, $type) {
  return $type === 'dns-prefetch' ? array_values(array_filter($urls, function ($u) { return strpos(is_array($u) ? ($u['href'] ?? '') : $u, 's.w.org') === false; })) : $urls;
}, 10, 2);

// 17. Sin la versión de WordPress en el HTML ni en los feeds.
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// 19. XML-RPC apagado (el sitio no usa Jetpack ni la app móvil) y sin los enlaces que lo anuncian.
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
add_filter('wp_headers', function ($headers) {
  unset($headers['X-Pingback']);
  return $headers;
});

// 17 y 18. Cabeceras de seguridad y sin la versión de PHP en las respuestas que pasan por WordPress.
add_action('send_headers', function () {
  if (headers_sent()) {
    return;
  }
  header_remove('X-Powered-By');
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  if (is_ssl()) {
    header('Strict-Transport-Security: max-age=31536000');
  }
});

/*
 * Pendiente en el servidor (Hostinger), fuera del tema:
 *  - Borrar /readme.html y /license.txt de la raíz (WordPress los repone al actualizar; se puede bloquear en .htaccess:
 *      <Files "readme.html"> Require all denied </Files>
 *  - Ocultar la versión de PHP en archivos estáticos: expose_php = Off en el PHP de Hostinger.
 *  - Bloquear xmlrpc.php también en .htaccess si se quiere cortar antes de WordPress:
 *      <Files "xmlrpc.php"> Require all denied </Files>
 */
