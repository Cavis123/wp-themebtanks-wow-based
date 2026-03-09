<?php
if (!get_theme_mod('btanks_show_download', 1)) return;

$uri = get_template_directory_uri();
$title = get_theme_mod('btanks_download_title', 'Download & Play');
$subtitle = get_theme_mod('btanks_download_subtitle', 'Get the latest version of Battle Tanks and join the battle in Warcraft III.');

$paragraph = trim((string)get_theme_mod('btanks_download_paragraph', ''));
if ($paragraph === '') {
  $paragraph = 'Download the map file, place it in your Warcraft III Maps folder and join the battlefield through hosted custom games.';
}

$banner = get_theme_mod('btanks_download_banner', '');
$banner_url = $banner ? $banner : $uri . '/assets/img/banner.jpg';

$items = [];
for ($i=1; $i<=5; $i++) {
  $v = trim((string)get_theme_mod("btanks_download_item{$i}", ''));
  if ($v !== '') $items[] = $v;
}

$btn_label = get_theme_mod('btanks_download_btn1_label', 'Download Latest Map');
$btn_link  = get_theme_mod('btanks_download_btn1_link', 'https://btanks.net/wordpress/downloads/');

$align = get_theme_mod('btanks_section_align', 'left');
$line1 = get_theme_mod('btanks_download_banner_line1', 'Enter the battlefield');
$line2 = get_theme_mod('btanks_download_banner_line2', 'Prepare your build, master the lane and push for victory.');
$primary_style = get_theme_mod('btanks_primary_btn_style', 'orange');
$btn_class = $primary_style === 'blue' ? 'btn-primary' : 'btn-primary btn-orange';
?>
<section class="section" id="download">
  <div class="container">
    <div class="download-layout-2">
      <div class="download-left">
        <div class="section-kicker">Ready to Join?</div>
        <header class="section-header align-<?php echo esc_attr($align); ?>">
          <h2><?php echo esc_html($title); ?></h2>
          <p class="muted"><?php echo esc_html($subtitle); ?></p>
        </header>

        <p class="download-paragraph"><?php echo wp_kses_post($paragraph); ?></p>

        <?php if (!empty($items)): ?>
          <ul class="download-bullets">
            <?php foreach ($items as $it): ?>
              <li><?php echo esc_html($it); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="download-actions">
          <a class="btn <?php echo esc_attr($btn_class); ?>" href="<?php echo esc_url($btn_link); ?>"><?php echo esc_html($btn_label); ?></a>
        </div>
      </div>

      <div class="download-right">
        <div class="download-media" style="background-image:url('<?php echo esc_url($banner_url); ?>');">
          <div class="download-media-overlay"></div>
          <div class="download-media-text">
            <div class="download-media-line1"><?php echo esc_html($line1); ?></div>
            <div class="download-media-line2"><?php echo esc_html($line2); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
