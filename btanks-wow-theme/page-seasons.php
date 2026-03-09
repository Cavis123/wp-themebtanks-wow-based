
<?php
get_header();
?>

<section class="section">
<div class="container">
<h2>Season Stats</h2>
<p>Browse historical data, records and rankings for each Battle Tanks season.</p>

<div class="seasons-grid">

<?php
$q=new WP_Query(['post_type'=>'season','posts_per_page'=>-1,'orderby'=>'date','order'=>'DESC']);
while($q->have_posts()):$q->the_post();
?>

<div class="season-card">
<h3><?php the_title(); ?></h3>
<p><?php the_excerpt(); ?></p>
<a class="season-btn" href="<?php the_permalink(); ?>">View Season</a>
</div>

<?php endwhile; wp_reset_postdata(); ?>

</div>
</div>
</section>

<?php get_footer(); ?>
