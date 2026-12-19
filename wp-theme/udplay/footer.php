<?php
/** Pie y reproductor fijo. */
if (!defined('ABSPATH')) exit;
?>

<footer class="site-footer">
  <div class="wrap foot-in">
    <img src="<?php echo esc_url(get_theme_file_uri('assets/logo.png')); ?>" alt="UDPlay 88.1 FM Santa María" width="700" height="196">
    <p>© <?php echo esc_html(wp_date('Y')); ?> UDPlay 88.1 · FM Santa María · Mercedes, Buenos Aires</p>
  </div>
</footer>

<div class="player" id="player" role="region" aria-label="Reproductor en vivo">
  <button class="p-btn" id="p-btn" type="button" aria-label="Reproducir">
    <svg viewBox="0 0 24 24" aria-hidden="true" class="ic-play"><path d="M8 5v14l11-7z"/></svg>
    <svg viewBox="0 0 24 24" aria-hidden="true" class="ic-pause"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
  </button>
  <div class="p-info">
    <span class="p-live"><i></i>EN VIVO</span>
    <strong id="p-name">UDPlay 88.1</strong>
    <small id="p-sub">FM Santa María</small>
  </div>
  <label class="p-vol">
    <span class="sr">Volumen</span>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9zm13.5 3a4.5 4.5 0 0 0-2.5-4v8a4.5 4.5 0 0 0 2.5-4z"/></svg>
    <input id="p-vol" type="range" min="0" max="1" step="0.05" value="0.8">
  </label>
  <audio id="audio" preload="none" src="<?php echo esc_url(udp_opt('stream_url')); ?>"></audio>
</div>

<?php wp_footer(); ?>
</body>
</html>
