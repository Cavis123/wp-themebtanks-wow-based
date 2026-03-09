<?php get_header(); ?>

<main class="container content-grid">
  <div class="content-main">
    <header class="archive-header">
      <h1><?php the_archive_title(); ?></h1>
      <?php the_archive_description('<p class="muted">', '</p>'); ?>
    </header>

    <div class="post-grid">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <a class="post-card card" href="<?php the_permalink(); ?>">
          <div class="post-card-inner">
            <h2 class="post-card-title"><?php the_title(); ?></h2>
            <div class="muted post-card-meta"><?php echo esc_html(get_the_date()); ?> — <?php echo esc_html(get_the_author()); ?></div>
            <div class="post-card-excerpt muted"><?php echo esc_html(wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()), 24)); ?></div>
          </div>
        </a>
      <?php endwhile; else: ?>
        <div class="card"><p class="muted">No posts found.</p></div>
      <?php endif; ?>
    </div>

    <div class="pagination card">
      <?php the_posts_pagination(['mid_size' => 2]); ?>
    </div>
  </div>

  <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>
