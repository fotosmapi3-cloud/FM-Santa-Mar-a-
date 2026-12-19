<?php
/**
 * Template Name: Programación
 * Grilla completa: por día, semana completa y listado de programas.
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main">

<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow">Grilla <?php echo esc_html(wp_date('Y')); ?></p>
    <h1>Programación</h1>
    <p>Horarios de Argentina (GMT-3). Escuchá todo en vivo por el 88.1 y por la web.</p>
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
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <h2 class="h-sm">Elegí cómo verla</h2>
      <div class="seg" id="seg" role="group" aria-label="Tipo de vista">
        <button type="button" data-view="day" aria-pressed="true">Por día</button>
        <button type="button" data-view="week" aria-pressed="false">Semana completa</button>
      </div>
    </div>

    <div id="view-day">
      <div class="days" id="days" role="tablist" aria-label="Día de la semana"></div>
      <ol class="sched" id="sched"></ol>
      <p class="muted small sched-note">El resto del día, música e informativos en UDPlay.</p>
    </div>

    <div id="view-week" hidden>
      <div class="week" id="week"></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <p class="eyebrow dark">Conocé la radio</p>
    <h2>Todos los programas</h2>
    <ul class="programs" id="programs"></ul>
    <p class="muted small prog-foot">¿Querés proponer un programa o ser invitado? <a href="<?php echo esc_url(home_url('/#contacto')); ?>">Escribinos</a>.</p>
  </div>
</section>

</main>
<?php get_footer();
