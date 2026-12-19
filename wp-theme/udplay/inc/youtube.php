<?php
/**
 * Últimos videos del canal de YouTube, sin claves ni cuentas.
 * Se consulta la lista pública (RSS) del canal y se guarda 30 minutos.
 * Si YouTube no responde, se usa la última lista buena o, en su defecto, una lista de respaldo.
 */
if (!defined('ABSPATH')) exit;

function udp_fetch_youtube_feed($channel_id) {
	if (!$channel_id) return [];
	$resp = wp_remote_get('https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode($channel_id), ['timeout' => 8]);
	if (is_wp_error($resp) || (int) wp_remote_retrieve_response_code($resp) !== 200) return [];
	$body = wp_remote_retrieve_body($resp);
	if (!$body || !function_exists('simplexml_load_string')) return [];
	$prev = libxml_use_internal_errors(true);
	$xml  = simplexml_load_string($body);
	libxml_use_internal_errors($prev);
	if (!$xml) return [];
	$ns    = $xml->getNamespaces(true);
	$items = [];
	foreach ($xml->entry as $e) {
		$yt = isset($ns['yt']) ? $e->children($ns['yt']) : null;
		$id = $yt ? (string) $yt->videoId : '';
		if (!preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id)) continue;
		$items[] = [
			'id'    => $id,
			'title' => trim((string) $e->title),
			'date'  => substr((string) $e->published, 0, 10),
		];
	}
	return $items;
}

/** Devuelve hasta $n videos: [ ['id'=>, 'title'=>, 'date'=>'YYYY-MM-DD'], ... ] */
function udp_videos($n = 6) {
	$list = get_transient('udp_yt_videos');
	if (!is_array($list) || !$list) {
		$list = udp_fetch_youtube_feed(udp_opt('youtube_channel_id'));
		if ($list) {
			set_transient('udp_yt_videos', $list, 30 * MINUTE_IN_SECONDS);
			update_option('udp_yt_videos_last', $list, false);
		} else {
			$list = get_option('udp_yt_videos_last', []);
			if (!is_array($list) || !$list) {
				$file = get_theme_file_path('assets/videos-fallback.json');
				$list = is_readable($file) ? json_decode(file_get_contents($file), true) : [];
			}
			set_transient('udp_yt_videos', is_array($list) ? $list : [], 5 * MINUTE_IN_SECONDS); // no insistir en cada visita
		}
	}
	$seen = [];
	$out  = [];
	foreach ((array) $list as $v) {
		if (empty($v['id']) || empty($v['title'])) continue;
		$k = $v['title'] . '|' . (isset($v['date']) ? $v['date'] : '');
		if (isset($seen[$k])) continue;           // el canal a veces sube dos veces el mismo programa
		$seen[$k] = true;
		$out[]    = $v;
		if (count($out) >= $n) break;
	}
	return $out;
}
