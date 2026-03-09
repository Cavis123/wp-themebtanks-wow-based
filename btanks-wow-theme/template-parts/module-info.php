<?php
if (!get_theme_mod('btanks_show_info', 1)) return;

$title = get_theme_mod('btanks_more_title', 'More About Battle Tanks');
$subtitle = get_theme_mod('btanks_more_subtitle', 'Competitive play, tactical progression and endless combinations inside the Warcraft III battlefield.');
$body = trim((string)get_theme_mod('btanks_more_body', ''));

$cards = [];
$default_titles = [
  1 => 'Team-Based Action',
  2 => 'Progression & Seasons',
  3 => 'Endless Build Variety',
];

for ($i=1; $i<=3; $i++) {
  $t = trim((string)get_theme_mod("btanks_info_card{$i}_title", $default_titles[$i]));
  $short = get_theme_mod("btanks_info_card{$i}_text", '');
  $long = trim((string)get_theme_mod("btanks_info_card{$i}_text_long", ''));
  $text = trim((string)(($long !== '') ? $long : $short));

  if ($t === '' && $text !== '') {
    $parts = preg_split("/\r\n|\n|\r/", $text, 2);
    $first_line = trim((string)($parts[0] ?? ''));
    $rest = trim((string)($parts[1] ?? ''));
    if ($first_line !== '' && $rest !== '' && strlen($first_line) <= 80) {
      $t = $first_line;
      $text = $rest;
    }
  }

  $cards[] = ['title' => $t, 'text' => $text];
}

$align = get_theme_mod('btanks_section_align', 'left');
$slideshow_enabled = (int)get_theme_mod('btanks_info_slideshow_enable', 0) === 1;
$slides = [];
for ($i=1; $i<=5; $i++) {
  $u = trim((string)get_theme_mod("btanks_info_slide{$i}", ''));
  if ($u !== '') $slides[] = $u;
}
$interval = intval(get_theme_mod('btanks_info_slide_interval', 4500));
$has_slides = $slideshow_enabled && count($slides) >= 2;
?>
<section class="section" id="more">
  <div class="container">
    <div class="bt-more-top">
      <div class="section-shell" style="padding:32px;">
        <div class="section-kicker">Game Overview</div>
        <header class="section-header align-<?php echo esc_attr($align); ?>">
          <h2><?php echo esc_html($title); ?></h2>
          <p class="muted"><?php echo wp_kses_post($subtitle); ?></p>
          <?php if ($body !== ''): ?>
            <div class="bt-more-body"><?php echo wp_kses_post(wpautop($body)); ?></div>
          <?php endif; ?>
        </header>
      </div>

      <?php if ($has_slides): ?>
        <div class="bt-slideshow" data-interval="<?php echo esc_attr($interval); ?>" aria-label="Battle Tanks screenshots slideshow">
          <?php foreach ($slides as $idx => $url): ?>
            <div class="bt-slide <?php echo $idx === 0 ? 'is-active' : ''; ?>" style="background-image:url('<?php echo esc_url($url); ?>');" role="img" aria-hidden="<?php echo $idx === 0 ? 'false' : 'true'; ?>"></div>
          <?php endforeach; ?>
          <div class="bt-dots" aria-label="Slideshow controls">
            <?php foreach ($slides as $idx => $url): ?>
              <button class="bt-dot <?php echo $idx === 0 ? 'is-active' : ''; ?>" type="button" aria-label="Slide <?php echo esc_attr($idx+1); ?>"></button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="section-shell" style="padding:32px; min-height: 100%; display:flex; flex-direction:column; justify-content:end;">
          <div class="section-kicker">Why players return</div>
          <h3 style="margin:0 0 12px; font-size:34px; line-height:1.04; color:#f7edd8;">A polished custom-map portal with room to grow</h3>
          <p class="muted">This layout keeps your current sections intact, but presents them like a premium game portal with stronger hierarchy, darker fantasy framing and easier content scanning.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="card-grid">
      <?php foreach ($cards as $c): if (!$c['title'] && !$c['text']) continue; ?>
        <div class="card">
          <div class="section-kicker">Battle Tanks Feature</div>
          <h3 class="bt-info-card-title"><?php echo esc_html($c['title']); ?></h3>
          <div class="bt-card-text"><?php echo wp_kses_post(wpautop($c['text'])); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
