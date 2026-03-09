<?php get_header(); ?>

<main class="container content-wrap">
  <section class="card prose">
    <h1>404</h1>
    <p class="muted">Page not found.</p>
    <p><?php get_search_form(); ?></p>
    <p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Back to Home</a></p>
  </section>
</main>

<?php get_footer(); ?>
