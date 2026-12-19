<?php
/** Páginas comunes. */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
	udp_page_hero('', get_the_title()); ?>
<main id="main">
<article class="section article">
  <div class="wrap narrow">
    <div class="entry"><?php the_content(); ?></div>
  </div>
</article>
</main>
<?php endwhile;
get_footer();
