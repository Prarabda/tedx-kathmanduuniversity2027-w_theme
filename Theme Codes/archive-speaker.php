<?php
/**
 * Speakers Archive template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$speakers = new WP_Query(array(
    'post_type'      => 'speaker',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
));
?>

<section class="page-hero">
    <div class="section-label">2027 Lineup</div>
    <h1>Our <span>Speakers.</span></h1>
    <p>Meet the thinkers, builders, storytellers, and changemakers bringing fresh perspectives to the TEDxKathmandu University stage.</p>
</section>

<section class="section-pad section-dark">
    <?php if ($speakers->have_posts()) : ?>
        <div class="cards-grid">
            <?php while ($speakers->have_posts()) : $speakers->the_post();
                $role = get_post_meta(get_the_ID(), '_tedxku_speaker_role', true);
                $org  = get_post_meta(get_the_ID(), '_tedxku_speaker_org', true);
                $talk = get_post_meta(get_the_ID(), '_tedxku_talk_title', true);
            ?>
                <a class="speaker-card" href="<?php the_permalink(); ?>">
                    <div class="speaker-card-media">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('tedxku-portrait'); ?>
                        <?php else : ?>
                            <div class="speaker-card-placeholder"><?php echo esc_html(mb_substr(get_the_title(), 0, 1)); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="speaker-card-body">
                        <?php if ($role) : ?>
                            <div class="speaker-card-role"><?php echo esc_html($role); ?></div>
                        <?php endif; ?>
                        <h3><?php the_title(); ?></h3>
                        <?php if ($talk) : ?>
                            <div class="speaker-card-talk">&ldquo;<?php echo esc_html($talk); ?>&rdquo;</div>
                        <?php elseif ($org) : ?>
                            <div class="speaker-card-talk"><?php echo esc_html($org); ?></div>
                        <?php endif; ?>
                        <div class="speaker-card-footer">
                            <span>View Profile</span>
                            <span aria-hidden="true">&rarr;</span>
                        </div>
                    </div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3>Speakers Coming Soon</h3>
            <p>Add speakers from the WordPress dashboard under <strong>Speakers &rarr; Add New Speaker</strong>. Upload their photo as the Featured Image and fill in their talk details.</p>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
