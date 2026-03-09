<?php get_header(); ?>

<main class="container" style="padding: 48px 0;">
  <?php while (have_posts()) : the_post(); ?>
    <article class="season-page">
      <header class="season-hero">
        <h1 class="season-title"><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?>
          <p class="season-subtitle"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>
      </header>

      <?php
        $overview = btanks_parse_lines(get_post_meta(get_the_ID(), 'btanks_overview_lines', true));
        $leaders = btanks_parse_lines(get_post_meta(get_the_ID(), 'btanks_leaders_lines', true));
        $top_current = btanks_parse_lines(get_post_meta(get_the_ID(), 'btanks_top_current_lines', true));
        $top_ever = btanks_parse_lines(get_post_meta(get_the_ID(), 'btanks_top_ever_lines', true));
        $records = btanks_parse_lines(get_post_meta(get_the_ID(), 'btanks_records_lines', true));
      ?>

      <?php if (!empty($overview)): ?>
        <section class="section" style="padding-top:0;">
          <header class="section-header">
            <h2>Stats Summary</h2>
            <p class="muted">Overview for this season.</p>
          </header>
          <div class="card-grid">
            <?php foreach ($overview as $it): ?>
              <div class="card">
                <h3><?php echo esc_html($it['label']); ?></h3>
                <p class="big-number"><?php echo esc_html($it['value']); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <section class="section" style="padding-top:0;">
        <div class="season-columns">
          <div>
            <?php if (!empty($leaders)): ?>
              <div class="card">
                <h3>Leaders</h3>
                <ul class="clean-list">
                  <?php foreach ($leaders as $it): ?>
                    <li><strong><?php echo esc_html($it['label']); ?>:</strong> <?php echo esc_html($it['value']); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
          <div>
            <?php if (!empty($top_current) || !empty($top_ever)): ?>
              <div class="card">
                <h3>Top ELO</h3>
                <div class="two-col">
                  <div>
                    <p class="muted" style="margin:0 0 8px;">Current</p>
                    <ol class="clean-list">
                      <?php foreach ($top_current as $it): ?>
                        <li><?php echo esc_html($it['label']); ?> <span class="muted"><?php echo esc_html($it['value']); ?></span></li>
                      <?php endforeach; ?>
                    </ol>
                  </div>
                  <div>
                    <p class="muted" style="margin:0 0 8px;">All-time</p>
                    <ol class="clean-list">
                      <?php foreach ($top_ever as $it): ?>
                        <li><?php echo esc_html($it['label']); ?> <span class="muted"><?php echo esc_html($it['value']); ?></span></li>
                      <?php endforeach; ?>
                    </ol>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <?php if (!empty($records)): ?>
        <section class="section" style="padding-top:0;">
          <header class="section-header">
            <h2>Single Game Records</h2>
          </header>
          <div class="card-grid">
            <?php foreach ($records as $it): ?>
              <div class="card">
                <h3><?php echo esc_html($it['label']); ?></h3>
                <p><?php echo esc_html($it['value']); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <section class="section" style="padding-top:0;">
        <header class="section-header">
          <h2>Notes</h2>
          <p class="muted">You can also add free-form content below.</p>
        </header>
        <div class="season-content card">
          <?php the_content(); ?>
        </div>
      </section>

      <hr style="border:0;border-top:1px solid var(--border);margin:40px 0;">

      <section aria-label="More seasons">
        <h2 style="margin:0 0 16px;">More seasons</h2>
        <div class="season-grid">
          <?php
          $q = new WP_Query([
            'post_type' => 'season',
            'posts_per_page' => 12,
            'post__not_in' => [get_the_ID()],
            'orderby' => 'date',
            'order' => 'DESC',
          ]);
          if ($q->have_posts()) :
            while ($q->have_posts()) : $q->the_post(); ?>
              <a class="season-card" href="<?php the_permalink(); ?>">
                <div class="season-card-inner">
                  <div class="season-card-title"><?php the_title(); ?></div>
                  <div class="season-card-meta"><?php echo esc_html(get_the_date()); ?></div>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
          else:
            echo '<p class="muted">No other seasons yet.</p>';
          endif;
          ?>
        </div>
      </section>
    </article>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
