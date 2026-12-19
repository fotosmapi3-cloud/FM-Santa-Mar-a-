<?php
/** Página no encontrada. */
if (!defined('ABSPATH')) exit;
get_header();
udp_page_hero('Error 404', 'No encontramos esa página', 'Puede que el enlace haya cambiado.');
?>
<main id="main">
<section class="section">
  <div class="wrap narrow">
    <p><a class="btn btn-dark" href="<?php echo esc_url(home_url('/')); ?>">Volver al inicio</a>
       <a class="btn btn-dark" href="<?php echo esc_url(udp_news_url()); ?>">Ver noticias</a></p>
  </div>
</section>
</main>
<?php get_footer();
