<?php
/**
 * Sección mitad y mitad: foto a sangre hasta el borde de la pantalla y texto en la otra mitad.
 * El texto se alinea con la retícula del sitio (max-w-7xl) y deja siempre aire para los elementos flotantes
 * (redes a la izquierda; llamada y chat abajo a la derecha): padding mínimo de 4rem hacia el borde exterior.
 * El bloque de texto va enmarcado arriba y abajo por la línea con muescas del logotipo, que se dibuja al entrar.
 * Args:
 *  - media: HTML de la imagen (img con h-full w-full object-cover)
 *  - content: HTML del texto (eyebrow, título, párrafos, CTAs)
 *  - reverse: foto a la izquierda (true) o a la derecha (false)
 *  - bg: clase de fondo de la sección
 */
$a = wp_parse_args($args, array('media' => '', 'content' => '', 'reverse' => false, 'bg' => 'bg-white'));
// Distancia del borde de la pantalla al borde de la retícula (--container-7xl = 80rem + 20 % del excedente, + 1.5rem de gutter), nunca menos de 4rem.
// Clases escritas completas para que Tailwind las detecte.
$text_pad = $a['reverse']
  ? 'lg:pl-16 xl:pl-20 lg:pr-[max(4rem,calc((100vw_-_80rem)*0.4_+_1.5rem))]'
  : 'lg:pr-16 xl:pr-20 lg:pl-[max(4rem,calc((100vw_-_80rem)*0.4_+_1.5rem))]';
?>
<section class="pcr-halves <?php echo esc_attr($a['bg']); ?> relative overflow-hidden">
  <div class="grid lg:min-h-[min(88vh,52rem)] lg:grid-cols-2">
    <div class="group relative aspect-[4/3] overflow-hidden bg-ink/10 lg:aspect-auto <?php echo $a['reverse'] ? 'lg:order-first' : 'lg:order-last'; ?>" data-reveal="<?php echo $a['reverse'] ? 'left' : 'right'; ?>">
      <?php echo $a['media']; // HTML generado por pcr_img / pcr_photo ?>
    </div>
    <!-- Mitad de texto: difuminado Bridge Orange sutil que recorre el borde del panel (src/index.css, .pcr-glow). -->
    <div class="pcr-glow relative isolate flex items-center overflow-hidden px-6 py-16 sm:px-10 md:py-20 lg:py-24 <?php echo esc_attr($text_pad); ?>" style="--gx0: <?php echo $a['reverse'] ? '8%' : '92%'; ?>; --gy0: 70%">
      <div class="w-full max-w-xl" data-reveal="up">
        <span class="notched-line w-full text-ink" data-draw aria-hidden="true"></span>
        <div class="py-10 md:py-12">
          <?php echo $a['content']; // HTML ya escapado por la plantilla que llama ?>
        </div>
        <span class="notched-line w-full text-ink" data-draw aria-hidden="true"></span>
      </div>
    </div>
  </div>
</section>
