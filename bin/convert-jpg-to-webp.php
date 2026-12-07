<?php
/**
 * Convierte a WebP, en el mismo adjunto, las fotos JPG de la biblioteca cuyo archivo empiece por IMG_
 * (fotos de WhatsApp de Juan). Auditoría de Eunice 2026-12-07, punto 11: pesaban 400 KB o más.
 * Conserva el ID, el título y el texto alternativo; regenera los tamaños y borra los JPG viejos.
 *
 * Uso (Local o producción, con WP-CLI):  wp eval-file wp-content/themes/pacific_coastline_roofing/bin/convert-jpg-to-webp.php
 * Las fotos nuevas ya se convierten solas al subirlas (filtro image_editor_output_format en inc/images.php),
 * pero el original subido se queda en JPG: subirlas ya en WebP o correr este script.
 */
if (!defined('WP_CLI') || !WP_CLI) {
  exit;
}

$ids = get_posts(array('post_type' => 'attachment', 'post_mime_type' => 'image/jpeg', 'posts_per_page' => -1, 'fields' => 'ids'));
foreach ($ids as $id) {
  $file = get_attached_file($id);
  if (!$file || !preg_match('/^IMG_/i', basename($file)) || !file_exists($file)) {
    continue;
  }
  $old_meta = wp_get_attachment_metadata($id);
  $editor   = wp_get_image_editor($file);
  if (is_wp_error($editor)) {
    WP_CLI::warning("$id: " . $editor->get_error_message());
    continue;
  }
  $editor->set_quality(75);
  $new   = preg_replace('/\.jpe?g$/i', '.webp', $file);
  $saved = $editor->save($new, 'image/webp');
  if (is_wp_error($saved)) {
    WP_CLI::warning("$id: " . $saved->get_error_message());
    continue;
  }

  // Borra el JPG original y sus tamaños
  $dir = dirname($file);
  if (!empty($old_meta['sizes'])) {
    foreach ($old_meta['sizes'] as $size) {
      @unlink($dir . '/' . $size['file']);
    }
  }
  @unlink($file);

  update_attached_file($id, $new);
  wp_update_post(array('ID' => $id, 'post_mime_type' => 'image/webp'));
  wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $new));
  WP_CLI::log(sprintf('%d: %s → %s (%d KB)', $id, basename($file), basename($new), filesize($new) / 1024));
}
WP_CLI::success('Listo.');
