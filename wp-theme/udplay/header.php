<?php
/** Cabecera común. */
if (!defined('ABSPATH')) exit;
$home = is_front_page();
$envivo = $home ? '#envivo' : home_url('/#envivo');
$cur_news = is_page_template('template-noticias.php') || is_singular('post') || is_category() || is_tag() || is_search();
$cur_prog = is_page_template('template-programacion.php');
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip" href="#main">Saltar al contenido</a>

<header class="site-header" id="top">
  <div class="wrap header-in">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="UDPlay 88.1 FM Santa María, inicio">
      <img src="<?php echo esc_url(get_theme_file_uri('assets/logo.png')); ?>" alt="UDPlay 88.1 — FM Santa María" width="700" height="196">
    </a>

    <button class="burger" id="burger" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav" id="nav" aria-label="Principal">
      <a href="<?php echo esc_url($envivo); ?>">En vivo</a>
      <a href="<?php echo esc_url(udp_news_url()); ?>"<?php echo $cur_news ? ' aria-current="page"' : ''; ?>>Noticias</a>
      <a href="<?php echo esc_url(udp_prog_url()); ?>"<?php echo $cur_prog ? ' aria-current="page"' : ''; ?>>Programación</a>
      <a href="<?php echo esc_url(home_url('/#youtube')); ?>">Videos</a>
      <a href="<?php echo esc_url(home_url('/#nosotros')); ?>">Nosotros</a>
      <a href="<?php echo esc_url(home_url('/#contacto')); ?>">Contacto</a>
      <a class="nav-cta" href="<?php echo $home ? '#envivo' : '#'; ?>" data-play<?php echo $home ? '' : ' data-stay'; ?>>▶ Escuchar</a>
    </nav>
  </div>
</header>
