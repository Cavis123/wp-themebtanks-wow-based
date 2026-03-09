<?php get_header(); ?>

<main class="container content-wrap">
  <?php while (have_posts()) : the_post(); ?>
    <article class="prose card">
      <header class="prose-header">
        <h1 class="prose-title"><?php the_title(); ?></h1>
      </header>
      <div class="prose-body">
        <?php the_content(); ?>
      </div>
    </article>

    <?php if (comments_open() || get_comments_number()) : ?>
      <div class="card prose">
        <?php comments_template(); ?>
      </div>
    <?php endif; ?>

  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
