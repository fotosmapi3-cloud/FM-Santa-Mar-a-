<?php
/**
 * Funciones de apoyo para las plantillas.
 */
if (!defined('ABSPATH')) exit;

/** Grilla de programación para el JavaScript: [ {days, start, end, name, host}, ... ] */
function udp_schedule() {
	$q = new WP_Query([
		'post_type'      => 'udp_franja',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
		'orderby'        => 'title',
		'order'          => 'ASC',
	]);
	$out = [];
	foreach ($q->posts as $p) {
		$days = get_post_meta($p->ID, '_udp_days', true);
		if (!is_array($days) || !$days) continue;
		$out[] = [
			'days'  => array_values(array_map('intval', $days)),
			'start' => (float) get_post_meta($p->ID, '_udp_start', true),
			'end'   => (float) get_post_meta($p->ID, '_udp_end', true),
			'name'  => html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8'),
			'host'  => (string) get_post_meta($p->ID, '_udp_host', true),
		];
	}
	return $out;
}

/** "5492324463939" → "2324 · 46 3939" */
function udp_phone_fmt($n) {
	$d = preg_replace('/\D+/', '', (string) $n);
	if (strpos($d, '549') === 0) $d = substr($d, 3);
	if (strlen($d) === 10) return substr($d, 0, 4) . ' · ' . substr($d, 4, 2) . ' ' . substr($d, 6);
	return $d;
}

function udp_wa_url($number) {
	return 'https://wa.me/' . rawurlencode(preg_replace('/\D+/', '', (string) $number)) . '?text=' . rawurlencode(udp_opt('wa_text'));
}

/** URL de una página con plantilla del tema (Noticias / Programación); si no existe, la ruta por defecto. */
function udp_page_url($template, $slug) {
	$pages = get_posts([
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'meta_key'       => '_wp_page_template',
		'meta_value'     => $template,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	]);
	if ($pages) return get_permalink($pages[0]);
	return home_url('/' . $slug . '/');
}
function udp_news_url() { return udp_page_url('template-noticias.php', 'noticias'); }
function udp_prog_url() { return udp_page_url('template-programacion.php', 'programacion'); }

/** Categoría principal de una nota (ignora "Sin categoría"). */
function udp_post_cat($post_id = null) {
	foreach ((array) get_the_category($post_id) as $c) {
		if ($c->slug === 'uncategorized' || $c->slug === 'sin-categoria') continue;
		return $c;
	}
	return null;
}

/** Imagen de portada de una nota: destacada o, si no hay, la primera imagen del contenido. */
function udp_post_image_url($post_id, $size = 'large') {
	$url = get_the_post_thumbnail_url($post_id, $size);
	if ($url) return $url;
	$content = get_post_field('post_content', $post_id);
	if ($content && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m)) return $m[1];
	return '';
}

/** Auspiciantes: primero los anchos, después los normales y al final los redondos. */
function udp_render_sponsors() {
	$q = new WP_Query([
		'post_type'      => 'udp_auspiciante',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
		'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
	]);
	$items = [];
	foreach ($q->posts as $i => $p) {
		if (!has_post_thumbnail($p)) continue;
		$form    = get_post_meta($p->ID, '_udp_form', true) ?: 'normal';
		$items[] = ['p' => $p, 'form' => $form, 'rank' => $form === 'redondo' ? 2 : ($form === 'ancho' ? 0 : 1), 'i' => $i];
	}
	if (!$items) return false;
	usort($items, function ($a, $b) { return ($a['rank'] <=> $b['rank']) ?: ($a['i'] <=> $b['i']); });
	echo '<ul class="spons">';
	foreach ($items as $it) {
		$p     = $it['p'];
		$color = sanitize_hex_color(get_post_meta($p->ID, '_udp_color', true));
		$cls   = 'sp' . ($it['form'] === 'redondo' ? ' round' : '') . ($color ? ' bleed' : '');
		echo '<li' . ($it['form'] === 'ancho' ? ' class="wide"' : '') . '>';
		echo '<div class="' . esc_attr($cls) . '"' . ($color ? ' style="background:' . esc_attr($color) . '"' : '') . ' title="' . esc_attr(get_the_title($p)) . '">';
		$src = get_the_post_thumbnail_url($p, 'large');   // sin srcset: los logos son chicos y tienen que verse nítidos
		echo '<img src="' . esc_url($src) . '" alt="' . esc_attr(get_the_title($p)) . '" loading="lazy" decoding="async">';
		echo '</div></li>';
	}
	echo '</ul>';
	return true;
}

/** Fecha en español, aunque el sitio esté configurado en otro idioma. */
function udp_date_es($post_id) {
	$m  = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
	$ts = (int) get_post_time('U', true, $post_id);
	return wp_date('j', $ts) . ' de ' . $m[(int) wp_date('n', $ts) - 1] . ' de ' . wp_date('Y', $ts);
}

/** Tarjeta de noticia. */
function udp_news_card($post_id, $feature = false) {
	$img  = udp_post_image_url($post_id, 'udp-card');
	$cat  = udp_post_cat($post_id);
	$ex   = wp_trim_words(wp_strip_all_tags(get_the_excerpt($post_id)), $feature ? 40 : 24, '…');
	?>
	<a class="card<?php echo $feature ? ' feature' : ''; ?>" href="<?php echo esc_url(get_permalink($post_id)); ?>">
		<div class="img"><?php if ($img) : ?><img src="<?php echo esc_url($img); ?>" alt="" loading="lazy"><?php endif; ?></div>
		<div class="body">
			<div class="meta">
				<?php if ($cat) : ?><span class="cat"><?php echo esc_html($cat->name); ?></span><?php endif; ?>
				<time datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"><?php echo esc_html(udp_date_es($post_id)); ?></time>
			</div>
			<h3><?php echo esc_html(get_the_title($post_id)); ?></h3>
			<?php if ($ex) : ?><p><?php echo esc_html($ex); ?></p><?php endif; ?>
		</div>
	</a>
	<?php
}

/** Íconos de redes (SVG propios). */
function udp_icon($name) {
	$paths = [
		'yt' => 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z',
		'fb' => 'M13.5 22v-8.2h2.8l.5-3.3h-3.3V8.4c0-.9.4-1.7 1.8-1.7h1.6V3.8S15.8 3.6 14.6 3.6c-2.6 0-4.2 1.6-4.2 4.4v2.5H7.6v3.3h2.8V22z',
		'ig' => 'M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
	];
	return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr($paths[$name]) . '"/></svg>';
}

/** Cabecera de páginas internas. */
function udp_page_hero($eyebrow, $title, $sub = '') {
	?>
	<section class="page-hero">
		<div class="wrap">
			<?php if ($eyebrow) : ?><p class="eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
			<h1><?php echo esc_html($title); ?></h1>
			<?php if ($sub) : ?><p><?php echo esc_html($sub); ?></p><?php endif; ?>
		</div>
	</section>
	<?php
}
