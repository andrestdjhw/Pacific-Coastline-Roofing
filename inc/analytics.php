<?php
/**
 * Google Tag Manager + GA4 (auditoría de Eunice 2026-12-07, punto 4).
 *
 * El ID del contenedor no se inventa: se carga en Apariencia → Personalizar → Analytics (o con la constante
 * PCR_GTM_ID en wp-config.php). Sin ID válido no se carga nada y el panel de cookies no muestra "Analytics".
 *
 * Eventos que manda el tema al dataLayer (src/scripts/analytics.js): generate_lead (formulario enviado),
 * click_to_call (enlace tel:) y click_whatsapp. En GTM: una etiqueta de configuración de GA4 y una etiqueta
 * de evento de GA4 por cada uno, con activadores de "Evento personalizado" con esos nombres.
 *
 * Consentimiento: Google Consent Mode v2. Antes de cargar GTM se fija analytics_storage según la preferencia
 * guardada en "pcr-consent" (src/scripts/consent.js): permitido por defecto (opt-out de California) y apagado
 * si el navegador envía Global Privacy Control. Publicidad siempre denegada (el sitio no usa anuncios).
 */

function pcr_gtm_id() {
  $id = defined('PCR_GTM_ID') ? PCR_GTM_ID : get_theme_mod('pcr_gtm_id', '');
  $id = strtoupper(trim((string) $id));
  return preg_match('/^GTM-[A-Z0-9]{4,12}$/', $id) ? $id : '';
}

add_filter('pcr_has_analytics', function ($has) {
  return pcr_gtm_id() ? true : $has;
});

add_action('customize_register', function ($wp_customize) {
  $wp_customize->add_section('pcr_analytics', array(
    'title'       => 'Analytics',
    'description' => 'Google Tag Manager container ID (GTM-XXXXXXX). Leave empty to load no analytics.',
    'priority'    => 160,
  ));
  $wp_customize->add_setting('pcr_gtm_id', array(
    'type'              => 'theme_mod',
    'sanitize_callback' => function ($v) {
      $v = strtoupper(trim((string) $v));
      return preg_match('/^GTM-[A-Z0-9]{4,12}$/', $v) ? $v : '';
    },
  ));
  $wp_customize->add_control('pcr_gtm_id', array(
    'label'   => 'GTM container ID',
    'section' => 'pcr_analytics',
    'type'    => 'text',
  ));
});

add_action('wp_head', function () {
  $id = pcr_gtm_id();
  if (!$id || is_user_logged_in()) { // sin sesiones del equipo en las métricas
    return;
  }
  ?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
  var ok = !navigator.globalPrivacyControl;
  try { var c = JSON.parse(localStorage.getItem('pcr-consent') || 'null'); if (c && typeof c.analytics === 'boolean') ok = c.analytics; } catch (e) {}
  gtag('consent', 'default', { analytics_storage: ok ? 'granted' : 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
})();
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js($id); ?>');
</script>
  <?php
}, 2);

add_action('wp_body_open', function () {
  $id = pcr_gtm_id();
  if (!$id || is_user_logged_in()) {
    return;
  }
  printf('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>' . "\n", esc_attr($id));
});
