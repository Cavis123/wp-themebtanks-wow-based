<?php if (!get_theme_mod('btanks_show_ranking', 1)) return; ?>
<section class="section" id="ranking">
  <div class="container">
    <header class="section-header align-<?php echo esc_attr(get_theme_mod('btanks_section_align', 'left')); ?>">
      <div class="section-kicker">Live Ladder</div>
      <h2><?php echo esc_html(get_theme_mod('btanks_ranking_title', 'Live Ranking')); ?></h2>
      <p class="muted"><?php echo esc_html(get_theme_mod('btanks_ranking_subtitle', 'Top 50 ELO, updated from your live endpoint.')); ?></p>
    </header>

    <div class="ranking-frame">
      <div class="ranking-frame-top">
        <div>
          <div class="table-kicker">Competitive Snapshot</div>
          <h3 class="table-title">Realm standings</h3>
          <p class="muted" id="ranking-last-update" style="margin-top:8px;" aria-live="polite">Loading...</p>
        </div>
        <div class="ranking-badges">
          <span class="ranking-badge">Sort any column</span>
          <span class="ranking-badge">See top 50</span>
          <span class="ranking-badge">Live JSON source</span>
          <label class="ranking-search" for="ranking-player-search">
            <span class="screen-reader-text">Search player</span>
            <input id="ranking-player-search" type="search" placeholder="Search player..." autocomplete="off">
          </label>
        </div>
      </div>

      <div class="ranking-table-wrap">
        <table class="ranking-table" id="ranking-table" aria-label="Ranking table">
          <thead>
            <tr>
              <th>Rank</th>
              <th>Player</th>
              <th>ELO</th>
              <th>Win Rate</th>
              <th>Wins</th>
              <th>Losses</th>
              <th>Leaves</th>
              <th>KDS</th>
              <th>Kills Ø</th>
              <th>Deaths Ø</th>
              <th>Assists Ø</th>
              <th>Support Ø</th>
              <th>Perform Ø</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <div class="ranking-actions">
        <button id="ranking-toggle" class="btn btn-ghost" type="button" aria-expanded="false" aria-controls="ranking-table">See more</button>
      </div>
    </div>
  </div>
</section>
