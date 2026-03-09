<?php get_header(); ?>

<main>
  <?php foreach (btanks_get_home_sections() as $sec): ?>
    <?php
      if ($sec === 'hero') get_template_part('template-parts/module', 'hero-home');
      if ($sec === 'info') get_template_part('template-parts/module', 'info');
      if ($sec === 'seasons') get_template_part('template-parts/module', 'seasons');
      if ($sec === 'download') get_template_part('template-parts/module', 'download');
      if ($sec === 'ranking') get_template_part('template-parts/module', 'ranking');

      if ($sec === 'updates' && get_theme_mod('btanks_show_updates', 1)) :
    ?>
      <section class="section" id="updates">
        <div class="container">
          <header class="section-header">
            <h2><?php echo esc_html(get_theme_mod('btanks_updates_title', 'Latest Updates')); ?></h2>
            <p class="muted"><?php echo esc_html(get_theme_mod('btanks_updates_subtitle', 'Version history and recent posts.')); ?></p>
          </header>

          <div class="post-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
              <a class="post-card card" href="<?php the_permalink(); ?>">
                <div class="post-card-inner">
                  <h3 class="post-card-title"><?php the_title(); ?></h3>
                  <div class="muted post-card-meta"><?php echo esc_html(get_the_date()); ?> — <?php echo esc_html(get_the_author()); ?></div>
                  <div class="post-card-excerpt muted"><?php echo esc_html(wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()), 26)); ?></div>
                </div>
              </a>
            <?php endwhile; else: ?>
              <div class="card"><p class="muted">No posts found.</p></div>
            <?php endif; ?>
          </div>

          <div class="pagination card" style="margin-top:14px;">
            <?php the_posts_pagination(['mid_size' => 2]); ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>
</main>

<?php get_footer(); ?>
