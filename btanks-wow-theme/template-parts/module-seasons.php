<?php if (!get_theme_mod('btanks_show_seasons', 1)) return; ?>
<?php
$cards = [
  ['num' => 7, 'desc' => 'Current era of Battle Tanks with updated balance, ladder activity and modern stats.', 'latest' => true],
  ['num' => 6, 'desc' => 'High-tempo matches, explosive late game carries and standout individual performances.', 'latest' => false],
  ['num' => 5, 'desc' => 'Classic matchups, lane pressure and strong macro games across the season.', 'latest' => false],
  ['num' => 4, 'desc' => 'Record-breaking ELO peaks and long-form strategic battles.', 'latest' => false],
  ['num' => 3, 'desc' => 'Tight Light vs Dark balance and memorable player runs.', 'latest' => false],
  ['num' => 2, 'desc' => 'Growth of the ranked ladder and early structured stat tracking.', 'latest' => false],
  ['num' => 1, 'desc' => 'The first full competitive cycle with community momentum.', 'latest' => false],
  ['num' => 0, 'desc' => 'Prototype season with the earliest dedicated players and archived results.', 'latest' => false],
];
$seasons_bg = get_theme_mod('btanks_seasons_bg', '');
if (!$seasons_bg) {
  $seasons_bg = get_template_directory_uri() . '/assets/img/banner.jpg';
}
?>
<section class="section alt section-seasons-epic" id="seasons" style="--btanks-seasons-bg:url('<?php echo esc_url($seasons_bg); ?>');">
  <div class="section-seasons-backdrop" aria-hidden="true"></div>
  <div class="container section-inner section-seasons-inner">
    <header class="section-header align-<?php echo esc_attr(get_theme_mod('btanks_section_align', 'left')); ?>">
      <div class="section-kicker">Archives & Records</div>
      <h2><?php echo esc_html(get_theme_mod('btanks_seasons_title', 'Season Stats')); ?></h2>
      <p class="muted"><?php echo esc_html(get_theme_mod('btanks_seasons_subtitle', 'Browse historical data, records and rankings for every Battle Tanks season.')); ?></p>
    </header>

    <div class="seasons-grid seasons-grid-4">
      <?php foreach ($cards as $card): ?>
        <?php $season_url = btanks_get_season_url($card['num']); ?>
        <article class="season-card">
          <?php if (!empty($card['latest'])): ?>
            <div class="season-label">Latest Season</div>
          <?php endif; ?>
          <span class="season-meta">Season Archive</span>
          <h3><?php echo esc_html('Season ' . intval($card['num'])); ?></h3>
          <p><?php echo esc_html($card['desc']); ?></p>
          <a href="<?php echo esc_url($season_url); ?>" class="btn small btn-ghost"><?php echo esc_html('View Season ' . intval($card['num'])); ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
