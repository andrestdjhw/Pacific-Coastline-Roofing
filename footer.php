    <!-- React: Footer -->
    <div id="pcr-footer">
      <nav aria-label="Footer"><?php pcr_fallback_links(array_merge(...array_column(pcr_site_config()['footerColumns'], 'links'))); ?></nav>
    </div>

    <!-- Modal de bienvenida (primera visita) -->
    <?php get_template_part('template-parts/welcome'); ?>

    <!-- Cookie settings (enlace en el footer) -->
    <?php get_template_part('template-parts/cookie-settings'); ?>

    <!-- React: Chatbot -->
    <div id="pcr-chatbot"></div>

    <?php wp_footer(); ?>
  </body>
</html>
