<?php
/**
 * Default Single Post template.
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
    <div class="section-label"><?php echo esc_html(get_the_date()); ?></div>
    <h1><?php the_title(); ?></h1>
</section>

<section class="section-pad section-dark">
    <div class="single-speaker-body">
        <?php if (has_post_thumbnail()) : ?>
            <div style="margin-bottom:32px;"><?php the_post_thumbnail('large'); ?></div>
        <?php endif; ?>
        <?php the_content(); ?>
    </div>
</section>
<?php
endwhile;
get_footer();
