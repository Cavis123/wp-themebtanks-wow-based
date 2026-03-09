<?php get_header(); ?>

<main class="container" style="padding: 48px 0;">
  <header style="margin-bottom: 24px;">
    <h1 style="margin:0;">Seasons</h1>
    <p class="muted" style="margin:8px 0 0;">All published seasons.</p>
  </header>

  <div class="season-grid">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <a class="season-card" href="<?php the_permalink(); ?>">
        <div class="season-card-inner">
          <div class="season-card-title"><?php the_title(); ?></div>
          <div class="season-card-meta"><?php echo esc_html(get_the_date()); ?></div>
        </div>
      </a>
    <?php endwhile; else: ?>
      <p class="muted">No seasons yet.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
