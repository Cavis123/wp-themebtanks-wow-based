<?php
/**
 * btanks theme functions
 */

if (!defined('BTANKS_VERSION')) {
  define('BTANKS_VERSION', '1.0.0');
}

function btanks_asset_version($relative_path) {
  $full_path = get_template_directory() . '/' . ltrim($relative_path, '/');
  if (file_exists($full_path)) {
    return (string) filemtime($full_path);
  }

  return BTANKS_VERSION;
}

/**
 * Allows both absolute URLs and local anchors like #ranking.
 */
function btanks_sanitize_url_or_anchor($value) {
  $value = trim((string) $value);
  if ($value === '') {
    return '';
  }

  if (strpos($value, '#') === 0) {
    return preg_match('/^#[A-Za-z0-9\-_]+$/', $value) ? $value : '';
  }

  return esc_url_raw($value);
}

function btanks_escape_url_or_anchor($value) {
  $sanitized = btanks_sanitize_url_or_anchor($value);
  if ($sanitized === '') {
    return '#';
  }

  return (strpos($sanitized, '#') === 0) ? esc_attr($sanitized) : esc_url($sanitized);
}

function btanks_default_ranking_tiers_text() {
  return implode("\n", [
    'Titan|2500||#ff4f4f|',
    'Internal|2400|2499|#ff6638|',
    'Sky Fortress|2300|2399|#ff7f3d|',
    'Goliath|2200|2299|#f49d43|',
    'Frost Robot|2100|2199|#e5ae58|',
    'Demon Tank|2000|2099|#f1a451|',
    'Sky Tank|1900|1999|#d7ba78|',
    'Earth Robot|1800|1899|#a5a88d|',
    'Architect|1700|1799|#9da7a9|',
    'Heavy Tank|1600|1699|#5e8ea5|',
    'Guard|1500|1599|#4b9bc5|',
    'Air Ship|1400|1499|#4d7ec0|',
    'Thunder Tank|1300|1399|#4c66ad|',
    'Goblin Shredder|1200|1299|#5b5bb6|',
    'Demolisher|1100|1199|#7d5ab7|',
    'Distributor|1000|1099|#8b5caf|',
    'Medivac|900|999|#9159a7|',
    'Antigrav|800|899|#8d63a7|',
    'Helicopter|700|799|#7a74a7|',
    'Light Tank|600|699|#6982ab|',
    'Scout|500|599|#7f8f98|',
    'Tinker|0|499|#8a8f95|',
  ]);
}

function btanks_format_tier_bound($value) {
  $formatted = rtrim(rtrim(sprintf('%.2F', (float) $value), '0'), '.');
  return ($formatted === '-0') ? '0' : $formatted;
}

function btanks_parse_ranking_tiers($raw_text) {
  $text = is_string($raw_text) ? $raw_text : '';
  $lines = preg_split("/\r\n|\n|\r/", $text);
  $tiers = [];

  foreach ($lines as $line) {
    $line = trim((string) $line);
    if ($line === '') continue;
    if (strpos(ltrim($line), '#') === 0) continue;

    $parts = array_map('trim', explode('|', $line));
    if (count($parts) < 4) continue;

    $label = sanitize_text_field($parts[0] ?? '');
    $min_raw = $parts[1] ?? '';
    $max_raw = $parts[2] ?? '';
    $color = sanitize_hex_color($parts[3] ?? '');
    $icon = isset($parts[4]) ? esc_url_raw($parts[4]) : '';

    if ($min_raw === '' && $max_raw === '') continue;

    $min = ($min_raw === '') ? 0.0 : (float) $min_raw;
    $max = ($max_raw === '') ? null : (float) $max_raw;

    if ($max !== null && $max < $min) {
      $tmp = $min;
      $min = $max;
      $max = $tmp;
    }

    if ($color === null || $color === '') {
      $color = '#f2d28d';
    }

    $tiers[] = [
      'label' => ($label !== '') ? $label : ('Tier ' . (count($tiers) + 1)),
      'min' => $min,
      'max' => $max,
      'color' => $color,
      'icon' => $icon,
    ];
  }

  usort($tiers, function ($a, $b) {
    if ($a['min'] === $b['min']) return 0;
    return ($a['min'] > $b['min']) ? -1 : 1;
  });

  return array_slice($tiers, 0, 60);
}

function btanks_sanitize_ranking_tiers_text($value) {
  $tiers = btanks_parse_ranking_tiers($value);
  if (empty($tiers)) {
    return '';
  }

  $lines = [];
  foreach ($tiers as $tier) {
    $lines[] = implode('|', [
      sanitize_text_field($tier['label']),
      btanks_format_tier_bound($tier['min']),
      ($tier['max'] === null) ? '' : btanks_format_tier_bound($tier['max']),
      sanitize_hex_color($tier['color']) ?: '#f2d28d',
      esc_url_raw($tier['icon'] ?? ''),
    ]);
  }

  return implode("\n", $lines);
}

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', ['height' => 64, 'width' => 64, 'flex-height' => true, 'flex-width' => true]);
  add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
  register_nav_menus([
    'primary' => __('Primary Menu', 'btanks'),
  ]);
});

add_action('wp_enqueue_scripts', function () {
  $uri = get_template_directory_uri();

  // Main theme stylesheet (contains migrated CSS)
  wp_enqueue_style('btanks-style', get_stylesheet_uri(), [], btanks_asset_version('style.css'));

  // JS
  wp_enqueue_script('btanks-main', $uri . '/assets/js/main.js', [], btanks_asset_version('assets/js/main.js'), true);

  // Ranking: only load on front page OR when shortcode is present
  $has_ranking_shortcode = false;
  if (is_singular()) {
    $post = get_post();
    $has_ranking_shortcode = ($post instanceof WP_Post) && has_shortcode((string) $post->post_content, 'btanks_ranking');
  }

  if (is_front_page() || $has_ranking_shortcode) {
    wp_enqueue_script('btanks-ranking', $uri . '/assets/js/ranking.js', [], btanks_asset_version('assets/js/ranking.js'), true);

    // Configure ranking endpoint from WP (edit in Customizer below)
    $endpoint = get_theme_mod('btanks_ranking_endpoint', 'https://firefly-ranking-worker.gabriel-f0d.workers.dev/ranking/latest');
    wp_add_inline_script('btanks-ranking', 'window.BTANKS_RANKING_ENDPOINT = ' . wp_json_encode($endpoint) . ';', 'before');

    $tiers_enabled = (int) get_theme_mod('btanks_ranking_tiers_enabled', 1) === 1;
    $default_color = sanitize_hex_color((string) get_theme_mod('btanks_ranking_default_color', '#f2d28d'));
    if ($default_color === null || $default_color === '') {
      $default_color = '#f2d28d';
    }

    $tiers_raw = (string) get_theme_mod('btanks_ranking_tiers_config', btanks_default_ranking_tiers_text());
    $tiers = $tiers_enabled ? btanks_parse_ranking_tiers($tiers_raw) : [];
    $ranking_theme = [
      'enabled' => $tiers_enabled,
      'defaultColor' => $default_color,
      'tiers' => $tiers,
    ];
    wp_add_inline_script('btanks-ranking', 'window.BTANKS_RANKING_THEME = ' . wp_json_encode($ranking_theme) . ';', 'before');
  }
});

add_action('customize_register', function ($wp_customize) {
  $wp_customize->add_section('btanks_settings', [
    'title' => __('BTanks Settings', 'btanks'),
    'priority' => 30,
  ]);

  $wp_customize->add_setting('btanks_ranking_endpoint', [
    'default' => 'https://firefly-ranking-worker.gabriel-f0d.workers.dev/ranking/latest',
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control('btanks_ranking_endpoint', [
    'label' => __('Ranking API endpoint (Cloudflare Worker)', 'btanks'),
    'section' => 'btanks_settings',
    'type' => 'url',
  ]);

  $wp_customize->add_section('btanks_ranking_style_settings', [
    'title' => __('BTanks Ranking Tiers', 'btanks'),
    'priority' => 31,
  ]);

  $wp_customize->add_setting('btanks_ranking_tiers_enabled', [
    'default' => 1,
    'sanitize_callback' => function ($value) { return $value ? 1 : 0; },
  ]);
  $wp_customize->add_control('btanks_ranking_tiers_enabled', [
    'label' => __('Enable ELO tier colors/icons', 'btanks'),
    'section' => 'btanks_ranking_style_settings',
    'type' => 'checkbox',
  ]);

  $wp_customize->add_setting('btanks_ranking_default_color', [
    'default' => '#f2d28d',
    'sanitize_callback' => 'sanitize_hex_color',
  ]);
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'btanks_ranking_default_color', [
    'label' => __('Fallback color (if no tier matches)', 'btanks'),
    'section' => 'btanks_ranking_style_settings',
  ]));

  $wp_customize->add_setting('btanks_ranking_tiers_config', [
    'default' => btanks_default_ranking_tiers_text(),
    'sanitize_callback' => 'btanks_sanitize_ranking_tiers_text',
  ]);
  $wp_customize->add_control('btanks_ranking_tiers_config', [
    'label' => __('ELO tiers configuration', 'btanks'),
    'description' => __('One tier per line: Label|MinELO|MaxELO|#Color|IconURL. Leave MaxELO empty for open-ended tiers. IconURL can be copied from Media Library.', 'btanks'),
    'section' => 'btanks_ranking_style_settings',
    'type' => 'textarea',
    'input_attrs' => ['rows' => 16],
  ]);
});

/**
 * Shortcode: [btanks_ranking]
 * Prints the Live Ranking module (table + controls). JS fills it.
 */
add_shortcode('btanks_ranking', function () {
  ob_start();
  get_template_part('template-parts/module', 'ranking');
  return ob_get_clean();
});

/**
 * Custom Post Type: Seasons
 */
add_action('init', function () {
  $labels = [
    'name' => __('Seasons', 'btanks'),
    'singular_name' => __('Season', 'btanks'),
    'add_new' => __('Add New', 'btanks'),
    'add_new_item' => __('Add New Season', 'btanks'),
    'edit_item' => __('Edit Season', 'btanks'),
    'new_item' => __('New Season', 'btanks'),
    'view_item' => __('View Season', 'btanks'),
    'search_items' => __('Search Seasons', 'btanks'),
    'not_found' => __('No seasons found', 'btanks'),
    'not_found_in_trash' => __('No seasons found in Trash', 'btanks'),
    'all_items' => __('All Seasons', 'btanks'),
  ];

  register_post_type('season', [
    'labels' => $labels,
    'public' => true,
    'has_archive' => true,
    'rewrite' => ['slug' => 'season'],
    'menu_icon' => 'dashicons-awards',
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
    'show_in_rest' => true,
  ]);
});

/**
 * Seasons meta boxes (no plugins needed)
 * Fields are simple "Label|Value" per line (one entry per line).
 */
function btanks_parse_lines($text) {
  $out = [];
  $text = is_string($text) ? $text : '';
  $lines = preg_split("/\r\n|\n|\r/", trim($text));
  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '') continue;
    $parts = array_map('trim', explode('|', $line, 2));
    $label = $parts[0] ?? '';
    $value = $parts[1] ?? '';
    if ($label === '' && $value === '') continue;
    $out[] = ['label' => $label, 'value' => $value];
  }
  return $out;
}

/**
 * Resolve a season URL inside WordPress.
 * Priority:
 * 1) Page with slug season{N} or season-{N}
 * 2) Season CPT with meta btanks_season_number = N
 * 3) Fallback pretty URL /season{N}/
 */
function btanks_get_season_url($season_num) {
  static $cache = [];
  $num = intval($season_num);

  if (isset($cache[$num])) {
    return $cache[$num];
  }

  $slug_candidates = [
    'season' . $num,
    'season-' . $num,
  ];

  foreach ($slug_candidates as $slug) {
    $page = get_page_by_path($slug, OBJECT, 'page');
    if ($page instanceof WP_Post && get_post_status($page) === 'publish') {
      $cache[$num] = get_permalink($page);
      return $cache[$num];
    }
  }

  $season_posts = get_posts([
    'post_type' => 'season',
    'post_status' => 'publish',
    'posts_per_page' => 1,
    'fields' => 'ids',
    'meta_key' => 'btanks_season_number',
    'meta_value' => (string) $num,
  ]);

  if (!empty($season_posts)) {
    $cache[$num] = get_permalink((int) $season_posts[0]);
    return $cache[$num];
  }

  $cache[$num] = home_url('/season' . $num . '/');
  return $cache[$num];
}

/**
 * Create base WP pages for Season 0..7 if they do not exist.
 * Runs in admin and is idempotent.
 */
function btanks_ensure_default_season_pages() {
  if (!is_admin()) {
    return;
  }

  if (!current_user_can('manage_options')) {
    return;
  }

  static $already_ran = false;
  if ($already_ran) {
    return;
  }
  $already_ran = true;

  for ($num = 0; $num <= 7; $num++) {
    $slug = 'season' . $num;
    $alt_slug = 'season-' . $num;

    $exists_primary = get_page_by_path($slug, OBJECT, 'page');
    $exists_alt = get_page_by_path($alt_slug, OBJECT, 'page');
    if ($exists_primary instanceof WP_Post || $exists_alt instanceof WP_Post) {
      continue;
    }

    wp_insert_post([
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_title' => sprintf('Season %d', $num),
      'post_name' => $slug,
      'post_content' => sprintf(
        "<!-- wp:heading --><h2>Season %d</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>Edit this page and add your Season %d stats/content here.</p><!-- /wp:paragraph -->",
        $num,
        $num
      ),
    ]);
  }
}
add_action('admin_init', 'btanks_ensure_default_season_pages');

add_action('add_meta_boxes', function () {
  add_meta_box(
    'btanks_season_meta',
    __('Season Cards (Overview / Leaders / Records)', 'btanks'),
    function ($post) {
      wp_nonce_field('btanks_season_meta_save', 'btanks_season_meta_nonce');
      $num = get_post_meta($post->ID, 'btanks_season_number', true);
      $overview = get_post_meta($post->ID, 'btanks_overview_lines', true);
      $leaders = get_post_meta($post->ID, 'btanks_leaders_lines', true);
      $top_current = get_post_meta($post->ID, 'btanks_top_current_lines', true);
      $top_ever = get_post_meta($post->ID, 'btanks_top_ever_lines', true);
      $records = get_post_meta($post->ID, 'btanks_records_lines', true);

      echo '<p class="description">Use one entry per line in the format <code>Label|Value</code>. Example: <code>Games|1234</code></p>';

      echo '<p><label><strong>Season number</strong></label><br>';
      echo '<input type="number" name="btanks_season_number" value="' . esc_attr($num) . '" style="width:120px;"></p>';

      echo '<hr>';

      $fields = [
        'btanks_overview_lines' => ['Overview cards', $overview, 'Games|1234' . "\n" . 'Players|567'],
        'btanks_leaders_lines' => ['Leaders', $leaders, 'MVP|player#123' . "\n" . 'Most Wins|player#456'],
        'btanks_top_current_lines' => ['Top 3 (Current)', $top_current, '1) player#1|2150.22'],
        'btanks_top_ever_lines' => ['Top 3 (All-time)', $top_ever, '1) player#9|2401.00'],
        'btanks_records_lines' => ['Single Game Records', $records, 'Most Kills|player#7 (32)'],
      ];

      foreach ($fields as $key => $cfg) {
        [$label, $val, $placeholder] = $cfg;
        echo '<p><label><strong>' . esc_html($label) . '</strong></label><br>';
        echo '<textarea name="' . esc_attr($key) . '" rows="5" style="width:100%;" placeholder="' . esc_attr($placeholder) . '">' . esc_textarea($val) . '</textarea></p>';
      }
    },
    'season',
    'normal',
    'high'
  );
});

add_action('save_post_season', function ($post_id) {
  if (!isset($_POST['btanks_season_meta_nonce']) || !wp_verify_nonce($_POST['btanks_season_meta_nonce'], 'btanks_season_meta_save')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;

  $num = isset($_POST['btanks_season_number']) ? intval($_POST['btanks_season_number']) : '';
  update_post_meta($post_id, 'btanks_season_number', $num);

  $keys = ['btanks_overview_lines', 'btanks_leaders_lines', 'btanks_top_current_lines', 'btanks_top_ever_lines', 'btanks_records_lines'];
  foreach ($keys as $k) {
    $val = isset($_POST[$k]) ? wp_kses_post($_POST[$k]) : '';
    update_post_meta($post_id, $k, $val);
  }
});

/**
 * Home / Landing visual settings (Customizer)
 */
add_action('customize_register', function ($wp_customize) {
  // Home section
  $wp_customize->add_section('btanks_home_settings', [
    'title' => __('BTanks Home (Landing)', 'btanks'),
    'priority' => 29,
  ]);

  // Hero background image
  $wp_customize->add_setting('btanks_hero_bg', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'btanks_hero_bg', [
    'label' => __('Hero background image', 'btanks'),
    'section' => 'btanks_home_settings',
  ]));

  // Hero texts
  $wp_customize->add_setting('btanks_hero_title', [
    'default' => 'BattleTanks League',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_hero_title', [
    'label' => __('Hero title', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_hero_subtitle', [
    'default' => 'Rankings, seasons, stats and records — powered by the community.',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_hero_subtitle', [
    'label' => __('Hero subtitle', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  // Hero buttons (labels + links)
  $wp_customize->add_setting('btanks_hero_btn1_label', [
    'default' => 'View Live Ranking',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_hero_btn1_label', [
    'label' => __('Hero button 1 label', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_hero_btn1_link', [
    'default' => '#ranking',
    'sanitize_callback' => 'btanks_sanitize_url_or_anchor',
  ]);
  $wp_customize->add_control('btanks_hero_btn1_link', [
    'label' => __('Hero button 1 link (URL or #anchor)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_hero_btn2_label', [
    'default' => 'Browse Seasons',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_hero_btn2_label', [
    'label' => __('Hero button 2 label', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_hero_btn2_link', [
    'default' => '#seasons',
    'sanitize_callback' => 'btanks_sanitize_url_or_anchor',
  ]);
  $wp_customize->add_control('btanks_hero_btn2_link', [
    'label' => __('Hero button 2 link (URL or #anchor)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  // Section titles/subtitles
  $defaults = [
    'more_title' => 'What is Battle Tanks?',
    'more_subtitle' => 'Classic Warcraft III custom map — competitive league tracking.',
    'seasons_title' => 'Season Stats',
    'seasons_subtitle' => 'Browse historical data, records and rankings for each Battle Tanks season.',
    'download_title' => 'Download & Play',
    'download_subtitle' => 'Get set up quickly and jump into league games.',
    'ranking_title' => 'Live Ranking',
    'ranking_subtitle' => 'Top 50 ELO (live).',
    'updates_title' => 'Latest Updates',
    'updates_subtitle' => 'Version history and recent posts.',
  ];

  foreach ($defaults as $key => $val) {
    $setting = 'btanks_' . $key;
    $wp_customize->add_setting($setting, [
      'default' => $val,
      'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control($setting, [
      'label' => ucwords(str_replace('_', ' ', $key)),
      'section' => 'btanks_home_settings',
      'type' => 'text',
    ]);
  }

  // Season Stats background image
  $wp_customize->add_setting('btanks_seasons_bg', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'btanks_seasons_bg', [
    'label' => __('Season Stats background image', 'btanks'),
    'section' => 'btanks_home_settings',
  ]));

  // Download banner image
  $wp_customize->add_setting('btanks_download_banner', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'btanks_download_banner', [
    'label' => __('Download banner image', 'btanks'),
    'section' => 'btanks_home_settings',
  ]));

  // Toggles
  $toggles = [
    'btanks_show_info' => ['Show "More Info" section', true],
    'btanks_show_seasons' => ['Show "Seasons" section', true],
    'btanks_show_download' => ['Show "Download" section', true],
    'btanks_show_ranking' => ['Show "Ranking" section', true],
    'btanks_show_updates' => ['Show "Latest Updates" section', true],
  ];

  foreach ($toggles as $key => $cfg) {
    [$label, $def] = $cfg;
    $wp_customize->add_setting($key, [
      'default' => $def ? 1 : 0,
      'sanitize_callback' => function ($v) { return $v ? 1 : 0; },
    ]);
    $wp_customize->add_control($key, [
      'label' => __($label, 'btanks'),
      'section' => 'btanks_home_settings',
      'type' => 'checkbox',
    ]);
  }
});

/**
 * Home sections ordering
 * Stored as CSV: hero,info,seasons,download,ranking,updates
 */
function btanks_get_home_sections() {
  $order = get_theme_mod('btanks_home_order', 'hero,info,seasons,download,ranking,updates');
  $order = strtolower(trim((string)$order));
  $parts = array_filter(array_map('trim', explode(',', $order)));
  $allowed = ['hero','info','seasons','download','ranking','updates'];
  $out = [];
  foreach ($parts as $p) {
    if (in_array($p, $allowed, true) && !in_array($p, $out, true)) $out[] = $p;
  }

  // Keep Seasons between Info and Download when it is missing.
  if (!in_array('seasons', $out, true)) {
    $download_idx = array_search('download', $out, true);
    if ($download_idx === false) {
      $out[] = 'seasons';
    } else {
      array_splice($out, $download_idx, 0, ['seasons']);
    }
  }

  // add any other missing allowed sections at end
  foreach ($allowed as $a) {
    if (!in_array($a, $out, true)) $out[] = $a;
  }
  return $out;
}

add_action('customize_register', function ($wp_customize) {
  // Buttons alignment
  $wp_customize->add_setting('btanks_buttons_align', [
    'default' => 'center',
    'sanitize_callback' => function ($v) { return in_array($v, ['left','center'], true) ? $v : 'center'; },
  ]);
  $wp_customize->add_control('btanks_buttons_align', [
    'label' => __('Buttons alignment', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'select',
    'choices' => ['left' => 'Left', 'center' => 'Center'],
  ]);

  // Container width
  $wp_customize->add_setting('btanks_container_max', [
    'default' => 1100,
    'sanitize_callback' => function ($v) { $n = intval($v); return ($n>=860 && $n<=1600) ? $n : 1100; },
  ]);
  $wp_customize->add_control('btanks_container_max', [
    'label' => __('Max container width (px)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'number',
    'input_attrs' => ['min' => 860, 'max' => 1600, 'step' => 10],
  ]);

  // Section spacing
  $wp_customize->add_setting('btanks_section_gap', [
    'default' => 40,
    'sanitize_callback' => function ($v) { $n = intval($v); return ($n>=16 && $n<=120) ? $n : 40; },
  ]);
  $wp_customize->add_control('btanks_section_gap', [
    'label' => __('Section spacing (px)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'number',
    'input_attrs' => ['min' => 16, 'max' => 120, 'step' => 2],
  ]);

  // Panel style
  $wp_customize->add_setting('btanks_panel_style', [
    'default' => 'glow',
    'sanitize_callback' => function ($v) { return in_array($v, ['glow','glass','flat'], true) ? $v : 'glow'; },
  ]);
  $wp_customize->add_control('btanks_panel_style', [
    'label' => __('Panel style', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'select',
    'choices' => ['glow' => 'Glow', 'glass' => 'Glass', 'flat' => 'Flat'],
  ]);
});

function btanks_dynamic_css() {
  $max = intval(get_theme_mod('btanks_container_max', 1100));
  $gap = intval(get_theme_mod('btanks_section_gap', 40));
  $fade_bg = esc_url(get_template_directory_uri() . '/assets/img/banner.jpg');
  $css = sprintf(':root{--bt-container-max:%dpx;--bt-section-gap:%dpx;--bt-faded-panel-bg:url("%s");}', $max, $gap, $fade_bg);
  echo '<style id="btanks-dynamic-css">' . esc_html($css) . '</style>';
  echo "<style id='btanks-panel-style'>
    .bt-panel-glass .section > .container{background:rgba(16,20,37,.62);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);}
    .bt-panel-flat .section > .container{box-shadow:none;}
    .bt-panel-flat .section > .container::before{display:none;}
  </style>";
}
add_action('wp_head', 'btanks_dynamic_css', 20);

add_filter('body_class', function ($classes) {
  $panel = get_theme_mod('btanks_panel_style', 'glow');
  if (!in_array($panel, ['glow', 'glass', 'flat'], true)) {
    $panel = 'glow';
  }
  $classes[] = 'bt-panel-' . $panel;
  return $classes;
});

add_action('customize_register', function ($wp_customize) {
  // Use textarea for More Subtitle (allows long text)
  $wp_customize->add_setting('btanks_more_subtitle_long', [
    'default' => '',
    'sanitize_callback' => function ($v) {
      return wp_kses_post($v);
    },
  ]);
  $wp_customize->add_control('btanks_more_subtitle_long', [
    'label' => __('More Subtitle (long)', 'btanks'),
    'description' => __('If set, this will replace "More Subtitle" and can be longer.', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'textarea',
  ]);

  // Optional extra paragraph under subtitle
  $wp_customize->add_setting('btanks_more_body', [
    'default' => '',
    'sanitize_callback' => function ($v) { return wp_kses_post($v); },
  ]);
  $wp_customize->add_control('btanks_more_body', [
    'label' => __('More body text (optional)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'textarea',
  ]);

  // Card text as textarea (3)
  for ($i=1; $i<=3; $i++) {
    $wp_customize->add_setting("btanks_info_card{$i}_text_long", [
      'default' => '',
      'sanitize_callback' => function ($v) { return wp_kses_post($v); },
    ]);
    $wp_customize->add_control("btanks_info_card{$i}_text_long", [
      'label' => sprintf(__('Info card %d text (long)', 'btanks'), $i),
      'description' => __('If set, replaces Info card text.', 'btanks'),
      'section' => 'btanks_home_settings',
      'type' => 'textarea',
    ]);
  }

  // Slideshow images (up to 5)
  $wp_customize->add_setting('btanks_info_slideshow_enable', [
    'default' => 0,
    'sanitize_callback' => function ($v) { return $v ? 1 : 0; },
  ]);
  $wp_customize->add_control('btanks_info_slideshow_enable', [
    'label' => __('Enable "More" slideshow', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'checkbox',
  ]);

  for ($i=1; $i<=5; $i++) {
    $wp_customize->add_setting("btanks_info_slide{$i}", [
      'default' => '',
      'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "btanks_info_slide{$i}", [
      'label' => sprintf(__('More slideshow image %d', 'btanks'), $i),
      'section' => 'btanks_home_settings',
    ]));
  }

  $wp_customize->add_setting('btanks_info_slide_interval', [
    'default' => 4500,
    'sanitize_callback' => function ($v) { $n = intval($v); return ($n>=1500 && $n<=20000) ? $n : 4500; },
  ]);
  $wp_customize->add_control('btanks_info_slide_interval', [
    'label' => __('Slideshow interval (ms)', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'number',
    'input_attrs' => ['min' => 1500, 'max' => 20000, 'step' => 250],
  ]);
});

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_script(
    'btanks-slider',
    get_template_directory_uri() . '/assets/js/slider.js',
    [],
    btanks_asset_version('assets/js/slider.js'),
    true
  );
});

add_action('customize_register', function ($wp_customize) {
  $wp_customize->add_setting('btanks_download_paragraph', [
    'default' => 'Download the map file and place it in your Warcraft III Maps folder. Host the map in a custom game or join one hosted by the community.',
    'sanitize_callback' => function ($v) { return wp_kses_post($v); },
  ]);
  $wp_customize->add_control('btanks_download_paragraph', [
    'label' => __('Download paragraph', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'textarea',
  ]);

  $wp_customize->add_setting('btanks_download_banner_line1', [
    'default' => 'Epic battles, lane pushing, and high-skill plays.',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_download_banner_line1', [
    'label' => __('Download banner line 1', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_download_banner_line2', [
    'default' => 'Are you ready to join the battlefield?',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('btanks_download_banner_line2', [
    'label' => __('Download banner line 2', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'text',
  ]);

  $wp_customize->add_setting('btanks_primary_btn_style', [
    'default' => 'orange',
    'sanitize_callback' => function ($v) { return in_array($v, ['blue','orange'], true) ? $v : 'orange'; },
  ]);
  $wp_customize->add_control('btanks_primary_btn_style', [
    'label' => __('Primary button style', 'btanks'),
    'section' => 'btanks_home_settings',
    'type' => 'select',
    'choices' => ['orange' => 'Orange', 'blue' => 'Blue'],
  ]);
});


/* v17 Seasons CPT */
function btanks_season_cpt(){
 register_post_type('season',[
  'labels'=>['name'=>'Seasons','singular_name'=>'Season'],
  'public'=>true,
  'has_archive'=>true,
  'menu_icon'=>'dashicons-awards',
  'supports'=>['title','editor','thumbnail']
 ]);
}
add_action('init','btanks_season_cpt');
