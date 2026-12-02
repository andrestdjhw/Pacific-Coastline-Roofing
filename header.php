<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preload" href="<?php echo esc_url(get_theme_file_uri('/assets/fonts/manrope-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url(get_theme_file_uri('/assets/fonts/inter-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <script>
      /* Activa las animaciones de scroll; si el JS principal no carga en 4 s, se muestra todo el contenido. */
      document.documentElement.classList.add('js');
      setTimeout(function () { if (!window.pcrRevealReady) document.documentElement.classList.remove('js'); }, 4000);
    </script>
    <?php wp_head(); ?>
  </head>
  <body <?php body_class('bg-white font-sans text-ink antialiased'); ?>>
    <?php wp_body_open(); ?>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:font-semibold">Skip to content</a>

    <!-- React: Navbar. El contenido de respaldo mantiene los enlaces rastreables hasta que React monta. -->
    <?php
    // Altura reservada (evita saltos al montar React): header 64/80px + topbar 40px si hay datos de contacto.
    $pcr_site = pcr_site_config();
    $pcr_has_topbar = !empty($pcr_site['contact']['phone']) || !empty($pcr_site['contact']['email']) || !empty($pcr_site['contact']['address']) || !empty($pcr_site['social']);
    ?>
    <div id="pcr-navbar" class="sticky top-0 z-50 <?php echo $pcr_has_topbar ? 'min-h-[6.5rem] md:min-h-[7.5rem]' : 'min-h-16 md:min-h-20'; ?>">
      <nav aria-label="Main"><?php pcr_fallback_links($pcr_site['primaryNav']); ?></nav>
    </div>
