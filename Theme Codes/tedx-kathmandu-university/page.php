<?php
/**
 * Default Page template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) : the_post();
?>
<section class="page-hero">
    <div class="section-label">TEDxKathmandu University</div>
    <h1><?php the_title(); ?></h1>
</section>

<section class="section-pad section-dark">
    <div class="single-speaker-body">
        <?php the_content(); ?>
    </div>
</section>
<?php
endwhile;
get_footer();
