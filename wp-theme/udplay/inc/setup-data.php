<?php
/**
 * Al activar el tema por primera vez:
 *  - crea (o reutiliza) las páginas «Noticias» y «Programación»;
 *  - carga la grilla de programas y los auspiciantes iniciales.
 * Solo se hace una vez: si después borrás o cambiás cosas, no se vuelven a cargar.
 */
if (!defined('ABSPATH')) exit;

function udp_ensure_template_page($title, $slug, $template) {
	$existing = get_posts([
		'post_type'      => 'page',
		'post_status'    => ['publish', 'draft', 'private'],
		'posts_per_page' => 1,
		'meta_key'       => '_wp_page_template',
		'meta_value'     => $template,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	]);
	if ($existing) return;

	$by_slug = get_page_by_path($slug);
	if ($by_slug) {               // ya hay una página con ese enlace: se reutiliza para no perder la URL
		update_post_meta($by_slug->ID, '_wp_page_template', $template);
		if ($by_slug->post_status !== 'publish') wp_update_post(['ID' => $by_slug->ID, 'post_status' => 'publish']);
		return;
	}
	$id = wp_insert_post([
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => '',
	]);
	if ($id && !is_wp_error($id)) update_post_meta($id, '_wp_page_template', $template);
}

function udp_import_logo($file, $post_id, $title) {
	$src = get_theme_file_path('assets/sponsors/' . $file);
	if (!is_readable($src)) return 0;
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam($file);
	if (!$tmp || !copy($src, $tmp)) return 0;
	$att = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], $post_id, $title);
	if (is_wp_error($att)) {
		@unlink($tmp);
		return 0;
	}
	return (int) $att;
}

function udp_seed_data() {
	if (get_option('udp_seeded')) return;

	if (!wp_count_posts('udp_franja')->publish) {
		foreach (udp_default_slots() as $s) {
			$id = wp_insert_post(['post_type' => 'udp_franja', 'post_status' => 'publish', 'post_title' => $s['name']]);
			if (!$id || is_wp_error($id)) continue;
			update_post_meta($id, '_udp_host', $s['host']);
			update_post_meta($id, '_udp_days', $s['days']);
			update_post_meta($id, '_udp_start', $s['start']);
			update_post_meta($id, '_udp_end', $s['end']);
		}
	}
	if (!wp_count_posts('udp_auspiciante')->publish) {
		foreach (udp_default_sponsors() as $i => $s) {
			$id = wp_insert_post(['post_type' => 'udp_auspiciante', 'post_status' => 'publish', 'post_title' => $s['name'], 'menu_order' => $i]);
			if (!$id || is_wp_error($id)) continue;
			update_post_meta($id, '_udp_form', $s['form']);
			update_post_meta($id, '_udp_color', $s['color']);
			$att = udp_import_logo($s['file'], $id, $s['name']);
			if ($att) set_post_thumbnail($id, $att);
		}
	}
	update_option('udp_seeded', 1, false);
}

add_action('after_switch_theme', function () {
	udp_ensure_template_page('Noticias', 'noticias', 'template-noticias.php');
	udp_ensure_template_page('Programación', 'programacion', 'template-programacion.php');
	udp_seed_data();
	flush_rewrite_rules();
});
