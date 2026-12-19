<?php
/**
 * Ajustes del tema: Ajustes → UDPlay.
 */
if (!defined('ABSPATH')) exit;

function udp_defaults() {
	return [
		'whatsapp_radio'    => '5492324463939',
		'whatsapp_director' => '5492324592702',
		'wa_text'           => 'Hola! Los contacto desde la web de UDPlay 88.1.',
		'youtube_url'       => 'https://www.youtube.com/@santamariafm',
		'youtube_channel_id'=> 'UCIVdnrngt_-xpnm7fYbON4g',
		'facebook'          => 'https://www.facebook.com/udplay.881',
		'instagram'         => 'https://www.instagram.com/udplay_radio881',
		'stream_url'        => 'https://streaming2.locucionar.com/proxy/santamaria?mp=/stream',
	];
}

function udp_opt($key) {
	$saved = get_option('udp_options', []);
	$def   = udp_defaults();
	if (is_array($saved) && isset($saved[$key]) && $saved[$key] !== '') {
		return $saved[$key];
	}
	return isset($def[$key]) ? $def[$key] : '';
}

function udp_option_fields() {
	return [
		'whatsapp_radio'     => ['WhatsApp de la radio', 'Con código de país, sin + ni espacios. Ej: 5492324463939'],
		'whatsapp_director'  => ['WhatsApp del director', 'Con código de país, sin + ni espacios. Ej: 5492324592702'],
		'wa_text'            => ['Mensaje inicial de WhatsApp', 'Es el texto que aparece escrito cuando alguien toca el botón.'],
		'youtube_url'        => ['Canal de YouTube (enlace)', 'Ej: https://www.youtube.com/@santamariafm'],
		'youtube_channel_id' => ['ID del canal de YouTube', 'Se usa para traer solos los últimos videos. Empieza con UC…'],
		'facebook'           => ['Facebook (enlace)', ''],
		'instagram'          => ['Instagram (enlace)', ''],
		'stream_url'         => ['Enlace del audio en vivo', 'No lo cambies salvo que la radio cambie de servidor de streaming.'],
	];
}

add_action('admin_menu', function () {
	add_options_page('UDPlay', 'UDPlay', 'manage_options', 'udp-ajustes', 'udp_render_options_page');
});

add_action('admin_init', function () {
	register_setting('udp_options_group', 'udp_options', [
		'type'              => 'array',
		'sanitize_callback' => function ($in) {
			$out = [];
			$in  = is_array($in) ? $in : [];
			foreach (array_keys(udp_option_fields()) as $k) {
				$v = isset($in[$k]) ? trim(wp_unslash($in[$k])) : '';
				if (in_array($k, ['whatsapp_radio', 'whatsapp_director'], true)) {
					$v = preg_replace('/\D+/', '', $v);
				} elseif (in_array($k, ['youtube_url', 'facebook', 'instagram', 'stream_url'], true)) {
					$v = esc_url_raw($v);
				} elseif ($k === 'youtube_channel_id') {
					$v = preg_replace('/[^A-Za-z0-9_-]/', '', $v);
				} else {
					$v = sanitize_text_field($v);
				}
				$out[$k] = $v;
			}
			return $out;
		},
	]);
});

function udp_render_options_page() {
	if (!current_user_can('manage_options')) return;
	$saved = get_option('udp_options', []);
	?>
	<div class="wrap">
		<h1>UDPlay · Ajustes</h1>
		<p>Datos de contacto y enlaces que usa la web. Si dejás un campo vacío, se usa el valor original.</p>
		<form method="post" action="options.php">
			<?php settings_fields('udp_options_group'); ?>
			<table class="form-table" role="presentation">
			<?php foreach (udp_option_fields() as $key => $f) :
				$val = isset($saved[$key]) ? $saved[$key] : ''; ?>
				<tr>
					<th scope="row"><label for="udp_<?php echo esc_attr($key); ?>"><?php echo esc_html($f[0]); ?></label></th>
					<td>
						<input class="regular-text" type="text" id="udp_<?php echo esc_attr($key); ?>"
							name="udp_options[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($val); ?>"
							placeholder="<?php echo esc_attr(udp_defaults()[$key]); ?>">
						<?php if ($f[1]) : ?><p class="description"><?php echo esc_html($f[1]); ?></p><?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</table>
			<?php submit_button('Guardar cambios'); ?>
		</form>
	</div>
	<?php
}
