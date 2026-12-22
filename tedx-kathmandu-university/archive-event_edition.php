<?php
/**
 * Previous Years' Events Archive template (/editions/).
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$editions = new WP_Query(array(
    'post_type'      => 'event_edition',
    'posts_per_page' => -1,
    'meta_key'       => '_tedxku_edition_year',
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
));
?>

<section class="page-hero">
    <div class="section-label">Archive</div>
    <h1>Previous Years&rsquo; <span>Events.</span></h1>
    <p>Explore past editions of TEDxKathmandu University — themes, speakers, moments, and ideas worth spreading from previous years.</p>
</section>

<section class="section-pad section-dark">
    <?php if ($editions->have_posts()) : ?>
        <div class="editions-grid">
            <?php while ($editions->have_posts()) : $editions->the_post();
                $year      = get_post_meta(get_the_ID(), '_tedxku_edition_year', true);
                $theme     = get_post_meta(get_the_ID(), '_tedxku_edition_theme', true);
                $date      = get_post_meta(get_the_ID(), '_tedxku_edition_date', true);
                $event_url = get_post_meta(get_the_ID(), '_tedxku_event_url', true);
                $video_url = get_post_meta(get_the_ID(), '_tedxku_video_url', true);
            ?>
                <div class="edition-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <a class="edition-card-media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('tedxku-banner'); ?></a>
                    <?php endif; ?>
                    <div class="edition-card-body">
                        <?php if ($year) : ?>
                            <span class="edition-year"><?php echo esc_html($year); ?></span>
                        <?php endif; ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <?php if ($theme) : ?>
                            <div class="edition-theme-name">&ldquo;<?php echo esc_html($theme); ?>&rdquo;</div>
                        <?php endif; ?>
                        <?php if ($date) : ?>
                            <p style="color:#888;font-size:13px;margin-bottom:16px;"><?php echo esc_html($date); ?></p>
                        <?php endif; ?>
                        <div class="speaker-card-footer" style="flex-wrap:wrap;gap:12px;">
                            <a href="<?php echo esc_url($event_url ?: get_permalink()); ?>"<?php if ($event_url) echo ' target="_blank" rel="noopener noreferrer"'; ?>>Event Page &nearr;</a>
                            <?php if ($video_url) : ?>
                                <a href="<?php echo esc_url($video_url); ?>" target="_blank" rel="noopener noreferrer">Watch Videos &nearr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3>No Past Editions Added Yet</h3>
            <p>Add previous editions under <strong>Previous Events &rarr; Add New Edition</strong> in the WordPress dashboard.</p>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
