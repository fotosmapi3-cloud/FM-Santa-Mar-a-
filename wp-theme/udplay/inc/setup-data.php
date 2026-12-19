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

/** Claves de carga inicial ya existentes (para no duplicar si se repite o se corta a la mitad). */
function udp_seed_existing($post_type) {
	$ids = get_posts(['post_type' => $post_type, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true]);
	$map = [];
	foreach ($ids as $id) {
		$k = get_post_meta($id, '_udp_seed', true);
		if ($k) $map[$k] = $id;
	}
	return $map;
}

function udp_seed_data() {
	if (get_option('udp_seeded')) return;
	// Candado: si otra visita ya está cargando los datos, esperamos (evita duplicados).
	if (!add_option('udp_seed_lock', time(), '', false)) {
		if (time() - (int) get_option('udp_seed_lock') < 300) return;
		update_option('udp_seed_lock', time(), false);
	}
	if (function_exists('set_time_limit')) @set_time_limit(300);

	// Programación: solo si el panel está vacío (no pisamos lo que ya cargaron).
	$have_slots = udp_seed_existing('udp_franja');
	if (!$have_slots && !wp_count_posts('udp_franja')->publish) {
		foreach (udp_default_slots() as $i => $s) {
			$id = wp_insert_post(['post_type' => 'udp_franja', 'post_status' => 'publish', 'post_title' => $s['name']]);
			if (!$id || is_wp_error($id)) continue;
			update_post_meta($id, '_udp_seed', 'f' . $i);
			update_post_meta($id, '_udp_host', $s['host']);
			update_post_meta($id, '_udp_days', $s['days']);
			update_post_meta($id, '_udp_start', $s['start']);
			update_post_meta($id, '_udp_end', $s['end']);
		}
	} elseif ($have_slots && count($have_slots) < count(udp_default_slots())) {
		// Una carga anterior quedó a medias: se completan las que faltan.
		foreach (udp_default_slots() as $i => $s) {
			if (isset($have_slots['f' . $i])) continue;
			$id = wp_insert_post(['post_type' => 'udp_franja', 'post_status' => 'publish', 'post_title' => $s['name']]);
			if (!$id || is_wp_error($id)) continue;
			update_post_meta($id, '_udp_seed', 'f' . $i);
			update_post_meta($id, '_udp_host', $s['host']);
			update_post_meta($id, '_udp_days', $s['days']);
			update_post_meta($id, '_udp_start', $s['start']);
			update_post_meta($id, '_udp_end', $s['end']);
		}
	}

	// Auspiciantes: uno por uno, retomando donde se haya cortado.
	$have_sp = udp_seed_existing('udp_auspiciante');
	if ($have_sp || !wp_count_posts('udp_auspiciante')->publish) {
		foreach (udp_default_sponsors() as $i => $s) {
			$key = 'a' . $i;
			if (isset($have_sp[$key])) {
				$id = $have_sp[$key];
			} else {
				$id = wp_insert_post(['post_type' => 'udp_auspiciante', 'post_status' => 'publish', 'post_title' => $s['name'], 'menu_order' => $i]);
				if (!$id || is_wp_error($id)) continue;
				update_post_meta($id, '_udp_seed', $key);
				update_post_meta($id, '_udp_form', $s['form']);
				update_post_meta($id, '_udp_color', $s['color']);
			}
			if (!has_post_thumbnail($id)) {
				$att = udp_import_logo($s['file'], $id, $s['name']);
				if ($att) set_post_thumbnail($id, $att);
			}
		}
	}
	update_option('udp_seeded', 1, false);
	delete_option('udp_seed_lock');
	udp_dedupe_seeded();
}

/** Borra repetidos de la carga inicial (misma clave _udp_seed): deja el más viejo. Solo toca lo cargado por el tema. */
function udp_dedupe_seeded() {
	foreach (['udp_franja', 'udp_auspiciante'] as $pt) {
		$ids = get_posts(['post_type' => $pt, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC', 'no_found_rows' => true]);
		$seen = [];
		foreach ($ids as $id) {
			$k = get_post_meta($id, '_udp_seed', true);
			if (!$k) continue;
			if (isset($seen[$k])) {
				wp_delete_post($id, true);
				continue;
			}
			$seen[$k] = $id;
		}
	}
	update_option('udp_dedup_v1', 1, false);
}
add_action('init', function () {
	if (get_option('udp_dedup_v1') || !get_option('udp_seeded')) return;
	if (!current_user_can('manage_options')) return;
	udp_dedupe_seeded();
}, 31);

/**
 * También se cargan los datos iniciales cuando el administrador mira la "Vista previa en vivo"
 * (así se ve completo antes de activar). No crea páginas ni toca nada del tema actual.
 */
add_action('init', function () {
	if (get_option('udp_seeded')) return;
	if (!is_customize_preview() || !current_user_can('manage_options')) return;
	udp_seed_data();
}, 30);

add_action('after_switch_theme', function () {
	udp_ensure_template_page('Noticias', 'noticias', 'template-noticias.php');
	udp_ensure_template_page('Programación', 'programacion', 'template-programacion.php');
	udp_seed_data();
	flush_rewrite_rules();
});

/** Repara logos cuyo archivo se perdió (p. ej. por cargas simultáneas): los vuelve a importar desde el tema. */
function udp_repair_logos() {
	$defs = [];
	foreach (udp_default_sponsors() as $i => $s) $defs['a' . $i] = $s;
	$ids = get_posts(['post_type' => 'udp_auspiciante', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true]);
	foreach ($ids as $id) {
		$k = get_post_meta($id, '_udp_seed', true);
		if (!$k || !isset($defs[$k])) continue;
		$th = get_post_thumbnail_id($id);
		$f = $th ? get_attached_file($th) : '';
		if ($th && $f && file_exists($f)) continue;
		if ($th) { delete_post_thumbnail($id); wp_delete_attachment($th, true); }
		$att = udp_import_logo($defs[$k]['file'], $id, $defs[$k]['name']);
		if ($att) set_post_thumbnail($id, $att);
	}
	update_option('udp_repair_v2', 1, false);
}
add_action('init', function () {
	if (get_option('udp_repair_v2') || !get_option('udp_seeded')) return;
	if (!current_user_can('manage_options')) return;
	if (function_exists('set_time_limit')) @set_time_limit(300);
	udp_repair_logos();
}, 32);
