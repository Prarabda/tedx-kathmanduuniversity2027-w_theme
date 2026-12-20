<?php
/**
 * Sponsors & Partners Archive template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$tiers = get_terms(array(
    'taxonomy'   => 'sponsor_tier',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
));

$all_sponsors = new WP_Query(array(
    'post_type'      => 'sponsor',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
));

function tedxku_render_sponsor_card(int $post_id): void {
    $website = get_post_meta($post_id, '_tedxku_website', true);
    $photo   = get_post_meta($post_id, '_tedxku_sponsor_photo', true);
    $terms   = get_the_terms($post_id, 'sponsor_tier');
    $tier    = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
    ?>
    <article class="sponsor-card">
        <?php if ($website) : ?><a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener noreferrer" style="width:100%;"><?php endif; ?>
        <?php if (has_post_thumbnail($post_id)) : ?>
            <div class="sponsor-logo-box"><?php echo get_the_post_thumbnail($post_id, 'medium'); ?></div>
        <?php endif; ?>
        <?php if ($website) : ?></a><?php endif; ?>

        <?php if ($photo) : ?>
            <img class="sponsor-banner" src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr(get_the_title($post_id)); ?>">
        <?php endif; ?>

        <?php if ($tier) : ?>
            <span class="sponsor-tier"><?php echo esc_html($tier); ?></span>
        <?php endif; ?>

        <h3 class="sponsor-name"><?php echo esc_html(get_the_title($post_id)); ?></h3>

        <?php if (has_excerpt($post_id)) : ?>
            <p class="sponsor-desc"><?php echo esc_html(get_the_excerpt($post_id)); ?></p>
        <?php endif; ?>

        <?php if ($website) : ?>
            <a class="social-chip" href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener noreferrer">Visit Website</a>
        <?php endif; ?>
    </article>
    <?php
}
?>

<section class="page-hero">
    <div class="section-label">Our Supporters</div>
    <h1>Sponsors &amp; <span>Partners.</span></h1>
    <p>TEDxKathmandu University is made possible by the generous support of organizations and partners who believe in spreading ideas worth sharing.</p>
</section>

<section class="section-pad section-dark">
    <?php if (!empty($tiers) && !is_wp_error($tiers)) : ?>
        <?php foreach ($tiers as $tier) :
            $tier_query = new WP_Query(array(
                'post_type'      => 'sponsor',
                'posts_per_page' => -1,
                'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'sponsor_tier',
                        'field'    => 'term_id',
                        'terms'    => $tier->term_id,
                    ),
                ),
            ));
            if (!$tier_query->have_posts()) {
                continue;
            }
        ?>
            <div class="group-block">
                <h2 class="group-title"><?php echo esc_html($tier->name); ?></h2>
                <div class="sponsors-grid">
                    <?php while ($tier_query->have_posts()) : $tier_query->the_post();
                        tedxku_render_sponsor_card(get_the_ID());
                    endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php elseif ($all_sponsors->have_posts()) : ?>
        <div class="sponsors-grid">
            <?php while ($all_sponsors->have_posts()) : $all_sponsors->the_post();
                tedxku_render_sponsor_card(get_the_ID());
            endwhile; wp_reset_postdata(); ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3>Sponsors Coming Soon</h3>
            <p>Add sponsors from the WordPress dashboard under <strong>Sponsors &rarr; Add New Sponsor</strong>. Upload their logo as the Featured Image, add an optional photo URL, and assign a Sponsor Tier.</p>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
