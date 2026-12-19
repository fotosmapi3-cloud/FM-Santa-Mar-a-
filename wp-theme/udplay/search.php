<?php
/** Listado por defecto (archivos, categorías, búsquedas y plantilla de respaldo). */
if (!defined('ABSPATH')) exit;
get_header();

if (is_search()) {
	$title = 'Resultados para “' . get_search_query() . '”';
	$eyebrow = 'Búsqueda';
} elseif (is_archive()) {
	$title = wp_strip_all_tags(get_the_archive_title());
	$title = preg_replace('/^[^:]+:\s*/u', '', $title);
	$eyebrow = 'UDPlayNews';
} else {
	$title = 'Noticias';
	$eyebrow = 'UDPlayNews';
}
udp_page_hero($eyebrow, $title);
?>
<main id="main">
<section class="section">
  <div class="wrap">
    <div class="news-grid" id="news-list">
      <?php if (have_posts()) : while (have_posts()) : the_post(); udp_news_card(get_the_ID(), false); endwhile;
      else : ?>
        <p class="muted">No encontramos notas. <a href="<?php echo esc_url(udp_news_url()); ?>">Ver todas las noticias</a>.</p>
      <?php endif; ?>
    </div>
    <nav class="pager" aria-label="Páginas">
      <?php echo wp_kses_post(paginate_links(['prev_text' => '← Anteriores', 'next_text' => 'Siguientes →'])); ?>
    </nav>
  </div>
</section>
</main>
<?php get_footer();
