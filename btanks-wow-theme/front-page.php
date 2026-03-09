<?php get_header(); ?>
<main>
  <?php foreach (btanks_get_home_sections() as $sec): ?>
    <?php
      if ($sec === 'hero') get_template_part('template-parts/module', 'hero-home');
      if ($sec === 'info') get_template_part('template-parts/module', 'info');
      if ($sec === 'seasons') get_template_part('template-parts/module', 'seasons');
      if ($sec === 'download') get_template_part('template-parts/module', 'download');
      if ($sec === 'ranking') get_template_part('template-parts/module', 'ranking');
      // updates is not part of static front-page by default
    ?>
  <?php endforeach; ?>
</main>
<?php get_footer(); ?>
