<?php
/**
 * Main fallback template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<section class="page-hero">
    <div class="section-label">TEDxKathmandu University</div>
    <h1>Latest <span>Updates.</span></h1>
</section>

<section class="section-pad section-dark">
    <?php if (have_posts()) : ?>
        <div class="cards-grid">
            <?php while (have_posts()) : the_post(); ?>
                <a class="speaker-card" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="speaker-card-media"><?php the_post_thumbnail('medium_large'); ?></div>
                    <?php endif; ?>
                    <div class="speaker-card-body">
                        <div class="speaker-card-role"><?php echo esc_html(get_the_date()); ?></div>
                        <h3><?php the_title(); ?></h3>
                        <div class="speaker-card-talk"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></div>
                        <div class="speaker-card-footer">
                            <span>Read More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3>Nothing Here Yet</h3>
            <p>Check back soon for updates from TEDxKathmandu University.</p>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
