<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class('bg-white font-sans text-ink antialiased'); ?>>
    <?php wp_body_open(); ?>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:font-semibold">Skip to content</a>

    <!-- React: Navbar. El contenido de respaldo mantiene los enlaces rastreables hasta que React monta. -->
    <div id="pcr-navbar" class="min-h-16 md:min-h-20">
      <nav aria-label="Main"><?php pcr_fallback_links(pcr_site_config()['primaryNav']); ?></nav>
    </div>
