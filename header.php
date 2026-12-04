<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preload" href="<?php echo esc_url(get_theme_file_uri('/assets/fonts/archivo-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url(get_theme_file_uri('/assets/fonts/ibm-plex-mono-500-latin.woff2')); ?>" as="font" type="font/woff2" crossorigin>
    <script>
      /* Activa las animaciones de scroll; si el JS principal no carga en 4 s, se muestra todo el contenido. */
      document.documentElement.classList.add('js');
      setTimeout(function () { if (!window.pcrRevealReady) document.documentElement.classList.remove('js'); }, 4000);
    </script>
    <?php wp_head(); ?>
  </head>
  <body <?php body_class('bg-fog font-sans text-ink antialiased'); ?>>
    <?php wp_body_open(); ?>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-fog focus:px-4 focus:py-2 focus:font-semibold">Skip to content</a>

    <!-- React: Navbar. El contenido de respaldo mantiene los enlaces rastreables hasta que React monta. -->
    <?php $pcr_site = pcr_site_config(); ?>
    <!-- Header fijo: transparente sobre el hero oscuro y Deep Pacific al hacer scroll (src/components/Navbar.js). -->
    <div id="pcr-navbar" class="fixed inset-x-0 top-0 z-50 min-h-20 md:min-h-24">
      <nav aria-label="Main"><?php pcr_fallback_links($pcr_site['primaryNav']); ?></nav>
    </div>
