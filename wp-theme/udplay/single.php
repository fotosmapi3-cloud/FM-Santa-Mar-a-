<?php
/** Nota individual. */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
	$cat = udp_post_cat();
	$img = get_the_post_thumbnail_url(get_the_ID(), 'large');
	?>
<main id="main">
<section class="page-hero article-hero">
  <div class="wrap">
    <p class="eyebrow"><?php echo $cat ? esc_html($cat->name) : 'UDPlayNews'; ?></p>
    <h1><?php the_title(); ?></h1>
    <p class="by"><?php echo esc_html(udp_date_es(get_the_ID())); ?></p>
  </div>
</section>

<article class="section article">
  <div class="wrap narrow">
    <?php if ($img) : ?><figure class="article-img"><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></figure><?php endif; ?>
    <div class="entry"><?php the_content(); ?></div>
    <p class="back"><a class="more" href="<?php echo esc_url(udp_news_url()); ?>">← Todas las noticias</a></p>
  </div>
</article>

<?php
$more = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [get_the_ID()], 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
if ($more->have_posts()) : ?>
<section class="section alt">
  <div class="wrap">
    <h2 class="h-sm">Más noticias</h2>
    <div class="news-grid" style="margin-top:22px">
      <?php foreach ($more->posts as $n) udp_news_card($n->ID, false); ?>
    </div>
  </div>
</section>
<?php endif; wp_reset_postdata(); ?>
</main>
<?php endwhile;
get_footer();
