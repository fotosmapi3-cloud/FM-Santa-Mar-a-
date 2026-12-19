<?php
/**
 * Programación (franjas horarias) y Auspiciantes: se editan desde el panel.
 */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
	register_post_type('udp_franja', [
		'labels' => [
			'name'               => 'Programación',
			'singular_name'      => 'Franja',
			'menu_name'          => 'Programación',
			'add_new'            => 'Añadir franja',
			'add_new_item'       => 'Añadir franja horaria',
			'edit_item'          => 'Editar franja horaria',
			'new_item'           => 'Nueva franja',
			'view_item'          => 'Ver franja',
			'search_items'       => 'Buscar programas',
			'not_found'          => 'No hay franjas cargadas.',
			'not_found_in_trash' => 'No hay franjas en la papelera.',
			'all_items'          => 'Todas las franjas',
		],
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_position'=> 21,
		'menu_icon'    => 'dashicons-microphone',
		'supports'     => ['title'],
		'rewrite'      => false,
		'has_archive'  => false,
	]);
	register_post_type('udp_auspiciante', [
		'labels' => [
			'name'               => 'Auspiciantes',
			'singular_name'      => 'Auspiciante',
			'menu_name'          => 'Auspiciantes',
			'add_new'            => 'Añadir auspiciante',
			'add_new_item'       => 'Añadir auspiciante',
			'edit_item'          => 'Editar auspiciante',
			'new_item'           => 'Nuevo auspiciante',
			'search_items'       => 'Buscar auspiciantes',
			'not_found'          => 'No hay auspiciantes cargados.',
			'not_found_in_trash' => 'No hay auspiciantes en la papelera.',
			'all_items'          => 'Todos los auspiciantes',
			'featured_image'     => 'Logo',
			'set_featured_image' => 'Subir logo',
			'remove_featured_image' => 'Quitar logo',
			'use_featured_image' => 'Usar como logo',
		],
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_position'=> 22,
		'menu_icon'    => 'dashicons-heart',
		'supports'     => ['title', 'thumbnail', 'page-attributes'],
		'rewrite'      => false,
		'has_archive'  => false,
	]);
});

add_filter('enter_title_here', function ($t, $post) {
	if ($post->post_type === 'udp_franja') return 'Nombre del programa';
	if ($post->post_type === 'udp_auspiciante') return 'Nombre del auspiciante';
	return $t;
}, 10, 2);

/* ---------- Franja horaria: campos ---------- */

function udp_days_list() {
	return [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 0 => 'Domingo'];
}
function udp_hour_label($h) {
	$h  = (float) $h;
	$hh = (int) floor($h);
	$mm = (int) round(($h - $hh) * 60);
	return sprintf('%02d:%02d', $hh, $mm) . ($hh === 24 ? ' (medianoche)' : '');
}

add_action('add_meta_boxes', function () {
	add_meta_box('udp_franja_box', 'Horario del programa', 'udp_franja_box_render', 'udp_franja', 'normal', 'high');
	add_meta_box('udp_ausp_box', 'Cómo se muestra el logo', 'udp_ausp_box_render', 'udp_auspiciante', 'side', 'default');
});

function udp_franja_box_render($post) {
	wp_nonce_field('udp_franja_save', 'udp_franja_nonce');
	$host  = get_post_meta($post->ID, '_udp_host', true);
	$days  = get_post_meta($post->ID, '_udp_days', true);
	$days  = is_array($days) ? array_map('intval', $days) : [];
	$start = get_post_meta($post->ID, '_udp_start', true);
	$end   = get_post_meta($post->ID, '_udp_end', true);
	$start = ($start === '' ? 8 : (float) $start);
	$end   = ($end === '' ? 9 : (float) $end);
	?>
	<p><label for="udp_host"><strong>Conductor/es</strong></label><br>
		<input type="text" class="widefat" id="udp_host" name="udp_host" value="<?php echo esc_attr($host); ?>" placeholder="Ej: Alfredo Uncal"></p>
	<p><strong>Días en que se emite</strong><br>
		<?php foreach (udp_days_list() as $n => $label) : ?>
			<label style="display:inline-block;margin:0 14px 6px 0">
				<input type="checkbox" name="udp_days[]" value="<?php echo (int) $n; ?>" <?php checked(in_array($n, $days, true)); ?>>
				<?php echo esc_html($label); ?>
			</label>
		<?php endforeach; ?></p>
	<p>
		<label for="udp_start"><strong>Desde</strong></label>
		<select id="udp_start" name="udp_start">
			<?php for ($h = 0; $h < 24; $h += 0.5) : ?>
				<option value="<?php echo esc_attr($h); ?>" <?php selected($start, $h); ?>><?php echo esc_html(udp_hour_label($h)); ?></option>
			<?php endfor; ?>
		</select>
		&nbsp;&nbsp;
		<label for="udp_end"><strong>Hasta</strong></label>
		<select id="udp_end" name="udp_end">
			<?php for ($h = 0.5; $h <= 24; $h += 0.5) : ?>
				<option value="<?php echo esc_attr($h); ?>" <?php selected($end, $h); ?>><?php echo esc_html(udp_hour_label($h)); ?></option>
			<?php endfor; ?>
		</select>
	</p>
	<p class="description">Horario de Argentina. Si el mismo programa tiene otro horario otro día, creá otra franja con el mismo nombre.</p>
	<?php
}

add_action('save_post_udp_franja', function ($post_id) {
	if (!isset($_POST['udp_franja_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['udp_franja_nonce'])), 'udp_franja_save')) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	update_post_meta($post_id, '_udp_host', isset($_POST['udp_host']) ? sanitize_text_field(wp_unslash($_POST['udp_host'])) : '');
	$days = isset($_POST['udp_days']) && is_array($_POST['udp_days']) ? array_values(array_unique(array_filter(array_map('intval', $_POST['udp_days']), function ($d) { return $d >= 0 && $d <= 6; }))) : [];
	update_post_meta($post_id, '_udp_days', $days);
	$start = isset($_POST['udp_start']) ? (float) $_POST['udp_start'] : 8;
	$end   = isset($_POST['udp_end']) ? (float) $_POST['udp_end'] : 9;
	$start = max(0, min(23.5, round($start * 2) / 2));
	$end   = max(0.5, min(24, round($end * 2) / 2));
	if ($end <= $start) $end = min(24, $start + 0.5);
	update_post_meta($post_id, '_udp_start', $start);
	update_post_meta($post_id, '_udp_end', $end);
});

add_filter('manage_udp_franja_posts_columns', function ($cols) {
	return ['cb' => $cols['cb'], 'title' => 'Programa', 'udp_host' => 'Conductor/es', 'udp_days' => 'Días', 'udp_hours' => 'Horario'];
});
add_action('manage_udp_franja_posts_custom_column', function ($col, $post_id) {
	if ($col === 'udp_host') echo esc_html(get_post_meta($post_id, '_udp_host', true));
	if ($col === 'udp_days') {
		$d = get_post_meta($post_id, '_udp_days', true);
		$names = [];
		foreach (udp_days_list() as $n => $label) {
			if (is_array($d) && in_array($n, array_map('intval', $d), true)) $names[] = mb_substr($label, 0, 3);
		}
		echo esc_html(implode(', ', $names));
	}
	if ($col === 'udp_hours') {
		echo esc_html(udp_hour_label(get_post_meta($post_id, '_udp_start', true)) . ' a ' . udp_hour_label(get_post_meta($post_id, '_udp_end', true)));
	}
}, 10, 2);

/* ---------- Auspiciante: campos ---------- */

function udp_ausp_box_render($post) {
	wp_nonce_field('udp_ausp_save', 'udp_ausp_nonce');
	$form  = get_post_meta($post->ID, '_udp_form', true) ?: 'normal';
	$color = get_post_meta($post->ID, '_udp_color', true);
	?>
	<p><label for="udp_form"><strong>Forma del logo</strong></label><br>
		<select id="udp_form" name="udp_form" style="width:100%">
			<option value="normal" <?php selected($form, 'normal'); ?>>Normal (cuadrado o vertical)</option>
			<option value="ancho" <?php selected($form, 'ancho'); ?>>Ancho (ocupa dos lugares)</option>
			<option value="redondo" <?php selected($form, 'redondo'); ?>>Redondo (con sombra)</option>
		</select></p>
	<p><label for="udp_color"><strong>Color de fondo (opcional)</strong></label><br>
		<input type="text" id="udp_color" name="udp_color" value="<?php echo esc_attr($color); ?>" placeholder="#1f3fd0" style="width:100%">
		<span class="description">Solo si el logo tiene fondo de color y querés que llegue hasta el borde.</span></p>
	<p class="description">El logo se sube en <strong>Logo</strong> (a la derecha). Mejor PNG con fondo transparente. El orden se cambia en «Orden».</p>
	<?php
}

add_action('save_post_udp_auspiciante', function ($post_id) {
	if (!isset($_POST['udp_ausp_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['udp_ausp_nonce'])), 'udp_ausp_save')) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$form = isset($_POST['udp_form']) ? sanitize_key(wp_unslash($_POST['udp_form'])) : 'normal';
	if (!in_array($form, ['normal', 'ancho', 'redondo'], true)) $form = 'normal';
	update_post_meta($post_id, '_udp_form', $form);
	$color = isset($_POST['udp_color']) ? sanitize_hex_color(wp_unslash($_POST['udp_color'])) : '';
	update_post_meta($post_id, '_udp_color', $color ? $color : '');
});

add_filter('manage_udp_auspiciante_posts_columns', function ($cols) {
	return ['cb' => $cols['cb'], 'udp_logo' => 'Logo', 'title' => 'Auspiciante', 'udp_form' => 'Forma'];
});
add_action('manage_udp_auspiciante_posts_custom_column', function ($col, $post_id) {
	if ($col === 'udp_logo') echo get_the_post_thumbnail($post_id, [80, 80]);
	if ($col === 'udp_form') echo esc_html(get_post_meta($post_id, '_udp_form', true) ?: 'normal');
}, 10, 2);
