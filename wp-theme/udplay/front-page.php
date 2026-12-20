<?php
/** Portada. */
if (!defined('ABSPATH')) exit;
get_header();

$wa_radio = udp_opt('whatsapp_radio');
$wa_dir   = udp_opt('whatsapp_director');
$yt       = udp_opt('youtube_url');
$news_url = udp_news_url();
$prog_url = udp_prog_url();
?>
<main id="main">

<!-- ================= EN VIVO ================= -->
<section class="hero" id="envivo" aria-labelledby="hero-title">
  <div class="wrap hero-in">

    <div class="hero-text">
      <p class="eyebrow"><span class="dot"></span> EN VIVO · 88.1 MHz</p>
      <h1 id="hero-title">UDPlay <span>88.1</span></h1>
      <p class="sub">FM Santa María</p>
      <p class="tag">Una radio con identidad.</p>

      <div class="now-card" aria-live="polite">
        <div class="now-row">
          <span class="label">Ahora</span>
          <strong id="now-name">Cargando programación…</strong>
          <small id="now-host"></small>
        </div>
        <div class="now-row next">
          <span class="label">Después</span>
          <span id="next-name">—</span>
          <small id="next-time"></small>
        </div>
      </div>

      <div class="hero-actions">
        <button class="btn btn-play" id="hero-play" type="button">
          <svg viewBox="0 0 24 24" aria-hidden="true" class="ic-play"><path d="M8 5v14l11-7z"/></svg>
          <svg viewBox="0 0 24 24" aria-hidden="true" class="ic-pause"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
          <span class="btn-text">Escuchar en vivo</span>
        </button>
        <a class="btn btn-ghost" href="<?php echo esc_url($prog_url); ?>">Ver programación</a>
        <a class="btn btn-yt" href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener"><?php echo udp_icon('yt'); ?>YouTube</a>
      </div>
    </div>

    <div class="hero-media">
      <div class="panel" id="panel-audio">
        <div class="disc" id="disc" aria-hidden="true">
          <img src="<?php echo esc_url(get_theme_file_uri('assets/favicon.png')); ?>" alt="">
        </div>
        <div class="eq" id="eq" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <p class="panel-note">Tocá <b>Escuchar en vivo</b> para sintonizar la radio.</p>
      </div>
    </div>

  </div>
</section>

<!-- ================= NOTICIAS ================= -->
<section class="section" id="noticias" aria-labelledby="news-title">
  <div class="wrap">
    <div class="section-head">
      <div>
        <h2 id="news-title">UDPlayNews</h2>
        <p class="subt">Últimas noticias</p>
      </div>
      <a class="more" href="<?php echo esc_url($news_url); ?>">Ver todas las noticias →</a>
    </div>

    <?php
    $news = new WP_Query(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 7, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
    ?>
    <div class="news-grid" id="news-grid">
      <?php if ($news->have_posts()) :
        foreach ($news->posts as $i => $n) udp_news_card($n->ID, $i === 0);
      else : ?>
        <p class="muted">Todavía no hay noticias publicadas.</p>
      <?php endif; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<!-- ================= PROGRAMACIÓN ================= -->
<section class="section alt" id="programacion" aria-labelledby="prog-title">
  <div class="wrap">
    <div class="section-head">
      <div>
        <h2 id="prog-title">Grilla <?php echo esc_html(wp_date('Y')); ?></h2>
        <p class="subt">Programación</p>
      </div>
      <a class="more" href="<?php echo esc_url($prog_url); ?>">Ver la semana completa →</a>
    </div>

    <div class="days" id="days" role="tablist" aria-label="Día de la semana"></div>
    <ol class="sched" id="sched"></ol>
    <p class="muted small sched-note">El resto del día, música e informativos en UDPlay.</p>
  </div>
</section>

<!-- ================= YOUTUBE ================= -->
<section class="section yt" id="youtube" aria-labelledby="yt-title">
  <div class="wrap yt-in">
    <div>
      <h2 id="yt-title">UDPlay en YouTube</h2>
      <p class="subt">Mirá los programas cuando quieras</p>
      <p>Transmitimos en vivo por YouTube. Si te perdiste un programa, lo podés ver después: entrevistas, invitados y charlas completas en nuestro canal.</p>
      <a class="btn btn-yt big" href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener"><?php echo udp_icon('yt'); ?><span class="yt-label">Ir al canal de YouTube</span></a>
    </div>
    <ul class="yt-points">
      <li><b>En vivo</b>Seguí la transmisión con video.</li>
      <li><b>Cuando quieras</b>Programas completos para ver sin apuro.</li>
      <li><b>Invitados</b>Mirá quiénes pasaron por los micrófonos.</li>
    </ul>
  </div>

  <?php $videos = udp_videos(6); if ($videos) : ?>
  <div class="wrap">
    <h3 class="yt-sub">Últimos programas y entrevistas</h3>
    <div class="yt-grid" id="yt-grid">
      <?php foreach ($videos as $v) :
        $ts = strtotime($v['date'] . ' 12:00:00 UTC');
        $mes = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre']; ?>
        <button class="vcard" type="button" data-video="<?php echo esc_attr($v['id']); ?>">
          <div class="vthumb"><img src="<?php echo esc_url('https://i.ytimg.com/vi/' . $v['id'] . '/hqdefault.jpg'); ?>" alt="" loading="lazy"></div>
          <strong><?php echo esc_html($v['title']); ?></strong>
          <?php if ($ts) : ?><time datetime="<?php echo esc_attr($v['date']); ?>"><?php echo esc_html((int) gmdate('j', $ts) . ' de ' . $mes[(int) gmdate('n', $ts) - 1] . ' de ' . gmdate('Y', $ts)); ?></time><?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<dialog class="vmodal" id="vmodal" aria-label="Reproductor de video">
  <button class="vclose" id="vclose" type="button" aria-label="Cerrar video">✕</button>
  <div class="vframe" id="vframe"></div>
</dialog>

<!-- ================= NOSOTROS ================= -->
<section class="section" id="nosotros" aria-labelledby="about-title">
  <div class="wrap about">
    <div>
      <p class="eyebrow dark">¿Quiénes somos?</p>
      <h2 id="about-title">Una nueva forma de hacer radio</h2>
      <p>UDPlay es una radio inteligente. Nació de la fusión entre los contenidos de <b>Un Día Perfecto Radio</b> y la estructura de <b>FM Santa María 88.1</b>, para dar una forma moderna de hacer radio sin perder la identidad de la 88.1.</p>
      <p>Apostamos a la renovación permanente para ser un multimedio de referencia, con contenidos culturales e informativos y una fuerte presencia musical internacional, nacional y emergente, sin perder de vista lo que pasa en Mercedes y la región.</p>
    </div>
    <ul class="people">
      <li><span>Director General</span><strong>Alfredo Uncal</strong></li>
      <li><span>Director de Programación y Contenidos</span><strong>Matías Uncal</strong></li>
    </ul>
  </div>
</section>

<!-- ================= AUSPICIANTES ================= -->
<?php
ob_start();
$has_sponsors = udp_render_sponsors();
$sponsors_html = ob_get_clean();
if ($has_sponsors) : ?>
<section class="section alt" id="auspiciantes" aria-labelledby="spons-title">
  <div class="wrap">
    <h2 id="spons-title">Nos acompañan</h2>
    <div id="spons-groups"><?php echo $sponsors_html; // phpcs:ignore WordPress.Security.EscapeOutput — ya escapado en udp_render_sponsors() ?></div>
  </div>
</section>
<?php endif; ?>

<!-- ================= CONTACTO ================= -->
<section class="section" id="contacto" aria-labelledby="contact-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="contact-title">Contactate con nosotros</h2>
    </div>

    <div class="contact-grid">
      <article class="c-card">
        <h3>WhatsApp de la radio</h3>
        <p>Mandá tu saludo al aire, hacé una consulta o contanos qué te gustaría escuchar.</p>
        <a class="btn btn-wa" href="<?php echo esc_url(udp_wa_url($wa_radio)); ?>" target="_blank" rel="noopener">Escribir a la radio</a>
        <p class="phones"><a href="<?php echo esc_url(udp_wa_url($wa_radio)); ?>" target="_blank" rel="noopener"><?php echo esc_html(udp_phone_fmt($wa_radio)); ?></a></p>
      </article>

      <article class="c-card">
        <h3>WhatsApp del director</h3>
        <p>Para proponer un programa, ser invitado o hacer una consulta publicitaria, escribí a la dirección.</p>
        <a class="btn btn-wa" href="<?php echo esc_url(udp_wa_url($wa_dir)); ?>" target="_blank" rel="noopener">Escribir a la dirección</a>
        <p class="phones"><a href="<?php echo esc_url(udp_wa_url($wa_dir)); ?>" target="_blank" rel="noopener"><?php echo esc_html(udp_phone_fmt($wa_dir)); ?></a></p>
      </article>

      <article class="c-card">
        <h3>Seguinos en nuestras redes</h3>
        <p class="social">
          <a href="<?php echo esc_url(udp_opt('facebook')); ?>" target="_blank" rel="noopener"><?php echo udp_icon('fb'); ?>Facebook</a>
          <a href="<?php echo esc_url(udp_opt('instagram')); ?>" target="_blank" rel="noopener"><?php echo udp_icon('ig'); ?>Instagram</a>
          <a href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener"><?php echo udp_icon('yt'); ?>YouTube</a>
        </p>
      </article>
    </div>
  </div>
</section>

</main>
<?php get_footer();
