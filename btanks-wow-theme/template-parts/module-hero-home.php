<?php
$uri = get_template_directory_uri();
$bg = get_theme_mod('btanks_hero_bg', '');
$bg_url = $bg ? $bg : $uri . '/assets/img/hero.jpg';

$title = get_theme_mod('btanks_hero_title', 'Battle Tanks League');
$subtitle = get_theme_mod('btanks_hero_subtitle', 'Competitive seasons, live ladder data, tactical guides and community-driven records for the Warcraft III battlefield.');

$btn1_label = get_theme_mod('btanks_hero_btn1_label', 'View Live Ranking');
$btn1_link  = get_theme_mod('btanks_hero_btn1_link', '#ranking');

$btn2_label = get_theme_mod('btanks_hero_btn2_label', 'Browse Seasons');
$btn2_link  = get_theme_mod('btanks_hero_btn2_link', '#seasons');
$primary_style = get_theme_mod('btanks_primary_btn_style', 'orange');
$btn1_class = $primary_style === 'blue' ? 'btn-primary' : 'btn-primary btn-orange';
$btn2_class = 'btn btn-ghost';
$btn1_is_anchor = strpos((string) $btn1_link, '#') === 0;
$btn2_is_anchor = strpos((string) $btn2_link, '#') === 0;
?>
<section class="hero" style="background-image: url('<?php echo esc_url($bg_url); ?>');">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="hero-layout">
      <div class="hero-left align-<?php echo esc_attr(get_theme_mod('btanks_hero_align', 'left')); ?>">
        <div class="eyebrow">Battle Tanks · Warcraft III Community</div>
        <h1 class="hero-title"><?php echo esc_html($title); ?></h1>
        <p class="hero-subtitle"><?php echo esc_html($subtitle); ?></p>

        <ul class="hero-features">
          <li>Live ranking and player progression</li>
          <li>Season history, records and snapshots</li>
          <li>Fast access to downloads and guides</li>
        </ul>

        <div class="hero-actions align-<?php echo esc_attr(get_theme_mod('btanks_buttons_align', get_theme_mod('btanks_hero_align', 'left'))); ?>">
          <a class="btn <?php echo esc_attr($btn1_class); ?>" href="<?php echo btanks_escape_url_or_anchor($btn1_link); ?>"<?php echo $btn1_is_anchor ? ' data-scroll="1"' : ''; ?>><?php echo esc_html($btn1_label); ?></a>
          <a class="btn <?php echo esc_attr($btn2_class); ?>" href="<?php echo btanks_escape_url_or_anchor($btn2_link); ?>"<?php echo $btn2_is_anchor ? ' data-scroll="1"' : ''; ?>><?php echo esc_html($btn2_label); ?></a>
        </div>
      </div>

      <div class="hero-side">
        <aside class="hero-panel">
          <div class="panel-kicker">Current Ladder</div>
          <h2 class="panel-title">Top contenders of the realm</h2>
          <p class="panel-copy"> </p>
          <div id="btanks-top5" class="hero-top5" aria-live="polite">
            <div class="top5-item"><span class="top5-rank">1</span><span class="top5-name">Loading...</span><span class="top5-elo">—</span></div>
            <div class="top5-item"><span class="top5-rank">2</span><span class="top5-name">Loading...</span><span class="top5-elo">—</span></div>
            <div class="top5-item"><span class="top5-rank">3</span><span class="top5-name">Loading...</span><span class="top5-elo">—</span></div>
          </div>
          <div class="hero-panel-footer">
            <div><strong>8</strong><span>Seasons</span></div>
            <div><strong>24/7</strong><span>Community Data</span></div>
            <div><strong>Live</strong><span>Ranking Feed</span></div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>
