<?php
/**
 * UDPlay 88.1 · FM Santa María — funciones del tema.
 */
if (!defined('ABSPATH')) exit;

define('UDP_VERSION', '1.0.0.' . (int) @filemtime(__FILE__) . (int) @filemtime(__DIR__ . '/style.css'));

require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/youtube.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/default-data.php';
require_once get_template_directory() . '/inc/setup-data.php';

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('responsive-embeds');
	add_theme_support('automatic-feed-links');
	add_image_size('udp-card', 900, 506, true);
});

/* Estilos y scripts */
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('udp-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800;900&family=Inter:wght@400;500;600&display=swap', [], null);
	wp_enqueue_style('udp-style', get_stylesheet_uri(), ['udp-fonts'], UDP_VERSION);

	wp_enqueue_script('udp-app', get_theme_file_uri('js/app.js'), [], UDP_VERSION, true);
	$conf = [
		'whatsapp'     => ['ads' => udp_opt('whatsapp_director'), 'radio' => udp_opt('whatsapp_radio')],
		'whatsappText' => udp_opt('wa_text'),
		'youtube'      => udp_opt('youtube_url'),
	];
	wp_add_inline_script(
		'udp-app',
		'window.UDP_CONF=' . wp_json_encode($conf) . ';window.UDP_SCHEDULE=' . wp_json_encode(udp_schedule()) . ';',
		'before'
	);
	if (is_page_template('template-programacion.php')) {
		wp_enqueue_script('udp-programacion', get_theme_file_uri('js/programacion.js'), ['udp-app'], UDP_VERSION, true);
	}
});

/* Título y descripción de la portada */
add_filter('pre_get_document_title', function ($title) {
	if (is_front_page()) {
		return 'UDPlay 88.1 · FM Santa María — Radio en vivo de Mercedes y la región';
	}
	return $title;
});
add_action('wp_head', function () {
	if (is_front_page()) {
		echo '<meta name="description" content="' . esc_attr('Escuchá UDPlay 88.1 FM Santa María en vivo: radio de Mercedes y la región. Programación, noticias y música.') . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#0b1033">' . "\n";
	echo '<link rel="icon" href="' . esc_url(get_theme_file_uri('assets/favicon.png')) . '">' . "\n";
}, 1);

/* Limpieza: sin emojis de WordPress (carga menos código) */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/* Las listas de noticias muestran 12 por página */
add_action('pre_get_posts', function ($q) {
	if (!is_admin() && $q->is_main_query() && ($q->is_archive() || $q->is_search())) {
		$q->set('posts_per_page', 12);
	}
});
