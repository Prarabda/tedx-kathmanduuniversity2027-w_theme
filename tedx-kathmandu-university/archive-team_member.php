<?php
/**
 * Organizing Committee (Team) Archive template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$departments = get_terms(array(
    'taxonomy'   => 'team_department',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
));

$all_members = new WP_Query(array(
    'post_type'      => 'team_member',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
));

function tedxku_render_team_card(int $post_id): void {
    $role      = get_post_meta($post_id, '_tedxku_team_role', true);
    $linkedin  = get_post_meta($post_id, '_tedxku_linkedin', true);
    $instagram = get_post_meta($post_id, '_tedxku_instagram', true);
    $email     = get_post_meta($post_id, '_tedxku_email', true);
    ?>
    <article class="team-card">
        <div class="team-photo">
            <?php if (has_post_thumbnail($post_id)) : ?>
                <?php echo get_the_post_thumbnail($post_id, 'tedxku-square'); ?>
            <?php else : ?>
                <div class="speaker-card-placeholder"><?php echo esc_html(mb_substr(get_the_title($post_id), 0, 1)); ?></div>
            <?php endif; ?>
        </div>
        <div class="team-info">
            <?php if ($role) : ?>
                <div class="team-role"><?php echo esc_html($role); ?></div>
            <?php endif; ?>
            <h3><?php echo esc_html(get_the_title($post_id)); ?></h3>
            <?php if (has_excerpt($post_id)) : ?>
                <p class="team-bio"><?php echo esc_html(get_the_excerpt($post_id)); ?></p>
            <?php endif; ?>
            <?php if ($linkedin || $instagram || $email) : ?>
                <div class="team-links">
                    <?php if ($linkedin) : ?>
                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    <?php endif; ?>
                    <?php if ($instagram) : ?>
                        <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <?php endif; ?>
                    <?php if ($email) : ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>">Email</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
    <?php
}
?>

<section class="page-hero">
    <div class="section-label">The People Behind It</div>
    <h1>Organizing <span>Committee.</span></h1>
    <p>Meet the dedicated team of students, curators, designers, and organizers bringing TEDxKathmandu University 2027 to life.</p>
</section>

<section class="section-pad section-dark">
    <?php if (!empty($departments) && !is_wp_error($departments)) : ?>
        <?php foreach ($departments as $dept) :
            $dept_query = new WP_Query(array(
                'post_type'      => 'team_member',
                'posts_per_page' => -1,
                'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'team_department',
                        'field'    => 'term_id',
                        'terms'    => $dept->term_id,
                    ),
                ),
            ));
            if (!$dept_query->have_posts()) {
                continue;
            }
        ?>
            <div class="group-block">
                <h2 class="group-title"><?php echo esc_html($dept->name); ?></h2>
                <div class="team-grid">
                    <?php while ($dept_query->have_posts()) : $dept_query->the_post();
                        tedxku_render_team_card(get_the_ID());
                    endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php elseif ($all_members->have_posts()) : ?>
        <div class="team-grid">
            <?php while ($all_members->have_posts()) : $all_members->the_post();
                tedxku_render_team_card(get_the_ID());
            endwhile; wp_reset_postdata(); ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3>Committee Members Coming Soon</h3>
            <p>Add members from the WordPress dashboard under <strong>Team / Committee &rarr; Add Committee Member</strong>. Upload their photo as the Featured Image and assign a Department.</p>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
