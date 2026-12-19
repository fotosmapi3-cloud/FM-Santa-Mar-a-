<?php
/**
 * Template Name: Noticias
 * Listado completo de notas, con buscador y categorías.
 */
if (!defined('ABSPATH')) exit;
get_header();

$page_url = get_permalink();
$cat_slug = isset($_GET['categoria']) ? sanitize_title(wp_unslash($_GET['categoria'])) : '';
$term     = isset($_GET['buscar']) ? sanitize_text_field(wp_unslash($_GET['buscar'])) : '';
$paged    = isset($_GET['pag']) ? max(1, (int) $_GET['pag']) : 1;

$args = ['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12, 'paged' => $paged, 'ignore_sticky_posts' => true];
if ($cat_slug) $args['category_name'] = $cat_slug;
if ($term !== '') $args['s'] = $term;
$q = new WP_Query($args);

$cats = array_filter(get_categories(['hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC']), function ($c) {
	return $c->slug !== 'uncategorized' && $c->slug !== 'sin-categoria';
});
$feature_first = ($paged === 1 && !$cat_slug && $term === '');

udp_page_hero('UDPlayNews', 'Noticias', 'Lo que pasa en Mercedes y la región.');
?>
<main id="main">
<section class="section">
  <div class="wrap">
    <form class="searchbar" role="search" method="get" action="<?php echo esc_url($page_url); ?>">
      <label class="sr" for="q">Buscar noticias</label>
      <input id="q" type="search" name="buscar" value="<?php echo esc_attr($term); ?>" placeholder="Buscar noticias…" autocomplete="off">
      <?php if ($cat_slug) : ?><input type="hidden" name="categoria" value="<?php echo esc_attr($cat_slug); ?>"><?php endif; ?>
      <button class="btn btn-dark" type="submit">Buscar</button>
    </form>

    <div class="chips" role="group" aria-label="Filtrar por categoría">
      <a class="chip<?php echo $cat_slug ? '' : ' on'; ?>" href="<?php echo esc_url($term !== '' ? add_query_arg('buscar', rawurlencode($term), $page_url) : $page_url); ?>">Todas</a>
      <?php foreach ($cats as $c) :
        $u = add_query_arg(array_filter(['categoria' => $c->slug, 'buscar' => $term !== '' ? rawurlencode($term) : null]), $page_url); ?>
        <a class="chip<?php echo $cat_slug === $c->slug ? ' on' : ''; ?>" href="<?php echo esc_url($u); ?>"><?php echo esc_html($c->name); ?></a>
      <?php endforeach; ?>
    </div>

    <p class="muted small" id="news-count"><?php
      $total = (int) $q->found_posts;
      echo esc_html($total . ($total === 1 ? ' nota' : ' notas'));
    ?></p>

    <div class="news-grid" id="news-list">
      <?php if ($q->have_posts()) :
        foreach ($q->posts as $i => $n) udp_news_card($n->ID, $feature_first && $i === 0);
      else : ?>
        <p class="muted">No encontramos notas<?php echo $term !== '' ? ' para “' . esc_html($term) . '”' : ' en esta categoría'; ?>. Probá con otra búsqueda.</p>
      <?php endif; ?>
    </div>

    <?php if ($q->max_num_pages > 1) :
      $base = add_query_arg(array_filter(['categoria' => $cat_slug ?: null, 'buscar' => $term !== '' ? rawurlencode($term) : null, 'pag' => '%#%']), $page_url);
      echo '<nav class="pager" aria-label="Páginas de noticias">';
      echo wp_kses_post(paginate_links([
        'base'      => str_replace('%25%23%25', '%#%', $base),
        'format'    => '',
        'current'   => $paged,
        'total'     => (int) $q->max_num_pages,
        'prev_text' => '← Anteriores',
        'next_text' => 'Siguientes →',
        'mid_size'  => 1,
      ]));
      echo '</nav>';
    endif; wp_reset_postdata(); ?>
  </div>
</section>
</main>
<?php get_footer();
