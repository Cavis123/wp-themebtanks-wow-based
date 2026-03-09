<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="top">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
      <?php if (function_exists('the_custom_logo') && has_custom_logo()) { the_custom_logo(); } ?>
      <?php if (!(function_exists('has_custom_logo') && has_custom_logo())): ?><span class="brand-mark">BT</span><?php endif; ?>
      <span class="brand-copy">
        <span class="brand-kicker">Community Portal</span>
        <span class="brand-text"><?php bloginfo('name'); ?><?php if (get_bloginfo('name') === '') echo 'Battle Tanks'; ?></span>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-label="Toggle navigation menu" aria-controls="primary-nav" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="site-nav" id="primary-nav" aria-label="Primary">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container' => false,
          'menu_class' => 'nav-links',
          'fallback_cb' => function () {
            echo '<ul class="nav-links">'
              . '<li><a href="#more" data-scroll="1">More Info</a></li>'
              . '<li><a href="#seasons" data-scroll="1">Seasons</a></li>'
              . '<li><a href="#download" data-scroll="1">Download</a></li>'
              . '<li><a href="#ranking" data-scroll="1">Ranking</a></li>'
              . '</ul>';
          }
        ]);
      ?>
    </nav>
  </div>
</header>
