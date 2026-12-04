<?php
/**
 * Listado del blog: buscador, tarjetas de artículos y paginación.
 * Integra lo que ya funciona en el blog del sitio actual (búsqueda y paginación) con la marca nueva.
 * Usa la consulta principal de WordPress (home.php y search.php).
 * Args: title, body.
 */
$a = wp_parse_args($args, array('title' => 'Blog', 'body' => ''));
$is_search = is_search();
?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-6 py-16 md:py-24">
    <!-- Buscador (solo artículos del blog) -->
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="flex max-w-xl gap-2" data-reveal="up">
      <label for="blog-search" class="sr-only">Search articles</label>
      <input type="hidden" name="post_type" value="post">
      <input id="blog-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search articles" class="block w-full rounded-sm border-0 bg-surface px-4 py-3 text-ink ring-1 ring-inset ring-line placeholder:text-ink-muted/70 focus:bg-white focus:ring-2 focus:ring-accent focus:outline-none">
      <button type="submit" class="<?php echo esc_attr(pcr_button_classes('primary')); ?>">Search</button>
    </form>

    <?php if ($is_search) : ?>
      <p class="mt-6 font-mono text-sm text-ink-muted">
        <?php printf('%d result%s for “%s”', (int) $GLOBALS['wp_query']->found_posts, $GLOBALS['wp_query']->found_posts === 1 ? '' : 's', esc_html(get_search_query())); ?>
        · <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="text-accent underline underline-offset-4">Clear</a>
      </p>
    <?php endif; ?>

    <?php if (have_posts()) : ?>
      <div class="mt-12 grid gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-3">
        <?php $i = 0; while (have_posts()) : the_post(); ?>
          <div data-reveal="up" style="--d: <?php echo (int) ($i++ % 3) * 100; ?>ms">
            <?php if (has_post_thumbnail()) : // Con imagen destacada: tarjeta de foto completa
              echo pcr_photo_card(array(
                'img'    => get_the_post_thumbnail(null, 'medium_large', array('class' => '', 'alt' => '')),
                'url'    => get_permalink(),
                'label'  => get_the_date(),
                'title'  => get_the_title(),
                'tag'    => 'h2',
                'body'   => wp_trim_words(get_the_excerpt(), 18),
                'link'   => 'Read article',
                'height' => 'h-[26rem] lg:h-[28rem]',
              ));
            else : // Sin imagen: bloque Deep Pacific con el mismo orden de lectura ?>
              <a href="<?php the_permalink(); ?>" class="group relative flex h-full min-h-[20rem] flex-col bg-ink p-6 text-fog transition-colors duration-300 hover:bg-ink/90 lg:p-7">
                <span class="flex items-center gap-2 font-mono text-sm text-fog/70"><span class="h-px w-6 bg-bridge" aria-hidden="true"></span><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></span>
                <h2 class="mt-3 font-display text-xl font-bold uppercase leading-tight" data-no-split><?php the_title(); ?></h2>
                <p class="mt-3 flex-1 font-light leading-relaxed text-fog/80"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                <span class="mt-6 inline-flex items-center gap-2 font-mono text-sm font-medium">Read article <?php echo pcr_arrow(); ?></span>
              </a>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>

      <?php
      $links = paginate_links(array('type' => 'array', 'prev_text' => '← Previous', 'next_text' => 'Next →'));
      if ($links) : ?>
        <nav aria-label="Blog pages" class="mt-14 flex flex-wrap items-center gap-2 font-mono text-sm">
          <?php foreach ($links as $link) : ?>
            <?php echo str_replace(
              array('page-numbers current', 'page-numbers'),
              array('page-numbers current inline-flex min-w-10 justify-center rounded-sm bg-ink px-3 py-2 text-white', 'page-numbers inline-flex min-w-10 justify-center rounded-sm px-3 py-2 text-ink ring-1 ring-line hover:bg-surface'),
              $link
            ); // HTML generado por WordPress ?>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
    <?php else : ?>
      <p class="mt-12 text-lg text-ink-muted"><?php echo $is_search ? 'No articles match your search.' : 'New articles are on the way.'; ?></p>
    <?php endif; ?>
  </div>
</section>
