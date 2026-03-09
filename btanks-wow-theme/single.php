<?php get_header(); ?>

<main class="container content-grid">
  <div class="content-main">
    <?php while (have_posts()) : the_post(); ?>
      <article class="prose card">
        <header class="prose-header">
          <h1 class="prose-title"><?php the_title(); ?></h1>
          <div class="post-meta muted">
            <span><?php echo esc_html(get_the_date()); ?></span>
            <span>—</span>
            <span><?php the_author(); ?></span>
            <span>—</span>
            <span><?php the_category(', '); ?></span>
          </div>
        </header>

        <?php if (has_post_thumbnail()) : ?>
          <div class="post-thumb">
            <?php the_post_thumbnail('large'); ?>
          </div>
        <?php endif; ?>

        <div class="prose-body">
          <?php the_content(); ?>
        </div>

        <footer class="post-footer">
          <div class="post-tags">
            <?php the_tags('<span class="badge">', '</span><span class="badge">', '</span>'); ?>
          </div>
        </footer>
      </article>

      <nav class="post-nav">
        <div class="card">
          <div class="two-col">
            <div><?php previous_post_link('%link', '← %title'); ?></div>
            <div style="text-align:right;"><?php next_post_link('%link', '%title →'); ?></div>
          </div>
        </div>
      </nav>

      <?php if (comments_open() || get_comments_number()) : ?>
        <div class="card prose">
          <?php comments_template(); ?>
        </div>
      <?php endif; ?>

    <?php endwhile; ?>
  </div>

  <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>
