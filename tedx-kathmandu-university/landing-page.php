<?php

/**
 * Template Name: TEDx Landing Page
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}
 * Front Page template — fully dynamic WordPress landing page with
 * conditional section visibility and strict committee hierarchy.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$eyebrow       = get_theme_mod('tedxku_eyebrow', 'Kathmandu University Presents');
$hero_line1    = get_theme_mod('tedxku_hero_line1', 'Perceiving');
$hero_line2    = get_theme_mod('tedxku_hero_line2', 'Perspectives.');
$hero_desc     = get_theme_mod('tedxku_hero_desc', 'We see the world through different lenses. Our experiences shape what we believe, how we understand, and the possibilities we recognise. What happens when we begin to see things differently?');
$event_date    = get_theme_mod('tedxku_event_date', '04 February 2027');
$location_sm   = get_theme_mod('tedxku_event_location_short', 'Dhulikhel');
$venue         = get_theme_mod('tedxku_venue', 'CV Raman Auditorium, Dhulikhel');
$cta_text      = get_theme_mod('tedxku_cta_text', 'Registration Opening Soon');
$cta_url       = get_theme_mod('tedxku_cta_url', home_url('/register/'));
$register_url  = ($cta_url && $cta_url !== '#') ? $cta_url : home_url('/register/');
$event_url     = get_theme_mod('tedxku_tedx_event_url', 'https://www.ted.com/tedx/events/71302');
$theme_logo    = get_theme_mod('tedxku_theme_logo', 'https://tedxkathmanduuniversity.ku.edu.np/wp-content/uploads/2026/12/Theme-Logo.png');
$theme_tagline = get_theme_mod('tedxku_theme_tagline', 'One world. Different lenses. Infinite possibilities.');
$theme_copy_1  = get_theme_mod('tedxku_theme_copy_1', 'Every individual experiences the world differently. Our backgrounds, beliefs, cultures, and experiences influence the way we interpret the things around us.');
$theme_copy_2  = get_theme_mod('tedxku_theme_copy_2', 'Perceiving Perspectives invites us to challenge our assumptions, explore unfamiliar viewpoints, and look beyond what we already know.');
$theme_copy_3  = get_theme_mod('tedxku_theme_copy_3', 'Because sometimes, a different perspective is all it takes to discover a possibility we never imagined.');

/**
 * Helper to render a committee member card.
 */
function tedxku_front_team_card(WP_Post $member, bool $is_leader = false): void {
    $role      = get_post_meta($member->ID, '_tedxku_team_role', true);
    $linkedin  = get_post_meta($member->ID, '_tedxku_linkedin', true);
    $instagram = get_post_meta($member->ID, '_tedxku_instagram', true);
    $email     = get_post_meta($member->ID, '_tedxku_email', true);
    $card_cls  = $is_leader ? 'team-card team-card-leader' : 'team-card';
    ?>
    <article class="<?php echo esc_attr($card_cls); ?>">
        <div class="team-photo">
            <?php if (has_post_thumbnail($member->ID)) : ?>
                <?php echo get_the_post_thumbnail($member->ID, 'tedxku-square'); ?>
            <?php else : ?>
                <div class="speaker-card-placeholder"><?php echo esc_html(mb_substr($member->post_title, 0, 1)); ?></div>
            <?php endif; ?>
        </div>
        <div class="team-info">
            <?php if ($role) : ?>
                <div class="team-role"><?php echo esc_html($role); ?></div>
            <?php endif; ?>
            <h3><?php echo esc_html($member->post_title); ?></h3>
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

<!-- HERO -->
<section class="hero" id="top">
    <div class="hero-content">
        <div class="eyebrow"><?php echo esc_html($eyebrow); ?></div>

        <h1>
            <?php echo esc_html($hero_line1); ?>
            <span><?php echo esc_html($hero_line2); ?></span>
        </h1>

        <p class="description"><?php echo esc_html($hero_desc); ?></p>

        <div class="actions">
            <a class="button" href="<?php echo esc_url($register_url); ?>">
                <?php echo esc_html($cta_text); ?>
            </a>
            <span class="date-label"><?php echo esc_html($event_date . ' · ' . $location_sm); ?></span>
        </div>
    </div>

    <div class="visual">
        <div class="orbit one"></div>
        <div class="orbit two"></div>
        <?php if ($theme_logo) : ?>
            <img class="hero-logo" src="<?php echo esc_url($theme_logo); ?>" alt="<?php echo esc_attr($hero_line1 . ' ' . $hero_line2); ?>">
        <?php endif; ?>
    </div>
</section>

<!-- EVENT DETAILS STRIP -->
<section class="event-strip">
    <div class="event-grid event-grid-two">
        <div class="event">
            <div class="event-icon" aria-hidden="true">&#9719;</div>
            <div>
                <span class="event-label">Date</span>
                <span class="event-value"><?php echo esc_html($event_date); ?></span>
            </div>
        </div>
        <div class="event">
            <div class="event-icon" aria-hidden="true">&#8982;</div>
            <div>
                <span class="event-label">Venue</span>
                <span class="event-value"><?php echo esc_html($venue); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- THEME -->
<section class="theme" id="theme">
    <div>
        <div class="section-label">The Theme</div>
        <h2>
            <?php echo esc_html($hero_line1); ?>
            <span><?php echo esc_html($hero_line2); ?></span>
        </h2>
        <?php if ($theme_tagline) : ?>
            <div class="tagline"><?php echo esc_html($theme_tagline); ?></div>
        <?php endif; ?>
    </div>

    <div class="theme-copy">
        <?php if ($theme_copy_1) : ?><p><?php echo esc_html($theme_copy_1); ?></p><?php endif; ?>
        <?php if ($theme_copy_2) : ?><p><?php echo esc_html($theme_copy_2); ?></p><?php endif; ?>
        <?php if ($theme_copy_3) : ?><p><?php echo esc_html($theme_copy_3); ?></p><?php endif; ?>
    </div>
</section>

<?php
// SPEAKERS — hidden completely if no speakers are published.
$speakers = new WP_Query(array(
    'post_type'      => 'speaker',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
));
if ($speakers->have_posts()) :
?>
<section class="section-pad section-dark" id="speakers">
    <div class="section-heading">
        <div>
            <div class="section-label">Lineup</div>
            <h2>Our <span>Speakers.</span></h2>
        </div>
    </div>

    <?php $carousel_speed = absint(get_theme_mod('tedxku_carousel_autoplay_ms', 5500)); ?>
    <div class="speakers-carousel" data-autoplay="<?php echo esc_attr($carousel_speed); ?>">
        <button class="carousel-btn carousel-prev" type="button" aria-label="Previous speaker">&#8249;</button>
        <div class="speakers-viewport">
            <div class="speakers-track">
                <?php while ($speakers->have_posts()) : $speakers->the_post();
                    $role = get_post_meta(get_the_ID(), '_tedxku_speaker_role', true);
                    $talk = get_post_meta(get_the_ID(), '_tedxku_talk_title', true);
                ?>
                    <a class="speaker-card carousel-slide" href="<?php the_permalink(); ?>">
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
                            <?php endif; ?>
                            <div class="speaker-card-footer">
                                <span>View Profile</span>
                                <span aria-hidden="true">&rarr;</span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <button class="carousel-btn carousel-next" type="button" aria-label="Next speaker">&#8250;</button>
        <div class="carousel-dots" aria-label="Speaker slides"></div>
    </div>
</section>
<?php endif; ?>

<?php
// SPONSORS & TEAM — combined section, hidden completely if both are empty.
$sponsors = new WP_Query(array(
    'post_type'      => 'sponsor',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
));

$team_posts = get_posts(array(
    'post_type'      => 'team_member',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
));

$has_sponsors = $sponsors->have_posts();
$has_team     = !empty($team_posts);

if ($has_sponsors || $has_team) :
?>
<section class="section-pad section-alt" id="sponsors-team">

    <?php if ($has_sponsors) : ?>
        <div class="section-heading">
            <div>
                <div class="section-label">Our Supporters</div>
                <h2>Sponsors &amp; <span>Partners.</span></h2>
            </div>
        </div>

        <?php
        $tier_order = array(
            'platinum'        => array('label' => 'Platinum Sponsors', 'class' => 'sponsor-tier-platinum'),
            'gold'            => array('label' => 'Gold Sponsors', 'class' => 'sponsor-tier-gold'),
            'silver'          => array('label' => 'Silver Sponsors', 'class' => 'sponsor-tier-silver'),
            'general'         => array('label' => 'General Sponsors', 'class' => 'sponsor-tier-general'),
            'in-kind-partner' => array('label' => 'In-Kind Partners', 'class' => 'sponsor-tier-inkind'),
        );
        $grouped_sponsors = array(
            'platinum'        => array(),
            'gold'            => array(),
            'silver'          => array(),
            'general'         => array(),
            'in-kind-partner' => array(),
            'other'           => array(),
        );
        while ($sponsors->have_posts()) : $sponsors->the_post();
            $terms = get_the_terms(get_the_ID(), 'sponsor_tier');
            $slug  = ($terms && !is_wp_error($terms)) ? strtolower($terms[0]->slug) : '';
            $name  = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
            $key   = 'other';
            if (strpos($slug, 'platinum') !== false) {
                $key = 'platinum';
            } elseif (strpos($slug, 'gold') !== false) {
                $key = 'gold';
            } elseif (strpos($slug, 'silver') !== false) {
                $key = 'silver';
            } elseif (strpos($slug, 'general') !== false) {
                $key = 'general';
            } elseif (strpos($slug, 'kind') !== false) {
                $key = 'in-kind-partner';
            }
            $grouped_sponsors[$key][] = array(
                'id'      => get_the_ID(),
                'title'   => get_the_title(),
                'website' => get_post_meta(get_the_ID(), '_tedxku_website', true),
                'tier'    => $name,
            );
        endwhile;
        wp_reset_postdata();

        foreach ($tier_order as $slug => $meta) :
            if (empty($grouped_sponsors[$slug])) {
                continue;
            }
        ?>
            <div class="group-block">
                <h3 class="group-title"><?php echo esc_html($meta['label']); ?></h3>
                <div class="sponsors-grid <?php echo esc_attr($meta['class']); ?>">
                    <?php foreach ($grouped_sponsors[$slug] as $sp) : ?>
                        <div class="sponsor-card">
                            <?php if ($sp['website']) : ?><a href="<?php echo esc_url($sp['website']); ?>" target="_blank" rel="noopener noreferrer" style="width:100%;"><?php endif; ?>
                            <?php if (has_post_thumbnail($sp['id'])) : ?>
                                <div class="sponsor-logo-box"><?php echo get_the_post_thumbnail($sp['id'], 'medium_large'); ?></div>
                            <?php endif; ?>
                            <?php if ($sp['website']) : ?></a><?php endif; ?>
                            <?php if ($sp['tier']) : ?>
                                <span class="sponsor-tier"><?php echo esc_html($sp['tier']); ?></span>
                            <?php endif; ?>
                            <h3 class="sponsor-name"><?php echo esc_html($sp['title']); ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!empty($grouped_sponsors['other'])) : ?>
            <div class="group-block">
                <h3 class="group-title">Partners</h3>
                <div class="sponsors-grid sponsor-tier-inkind">
                    <?php foreach ($grouped_sponsors['other'] as $sp) : ?>
                        <div class="sponsor-card">
                            <?php if ($sp['website']) : ?><a href="<?php echo esc_url($sp['website']); ?>" target="_blank" rel="noopener noreferrer" style="width:100%;"><?php endif; ?>
                            <?php if (has_post_thumbnail($sp['id'])) : ?>
                                <div class="sponsor-logo-box"><?php echo get_the_post_thumbnail($sp['id'], 'medium'); ?></div>
                            <?php endif; ?>
                            <?php if ($sp['website']) : ?></a><?php endif; ?>
                            <?php if ($sp['tier']) : ?>
                                <span class="sponsor-tier"><?php echo esc_html($sp['tier']); ?></span>
                            <?php endif; ?>
                            <h3 class="sponsor-name"><?php echo esc_html($sp['title']); ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($has_sponsors && $has_team) : ?>
        <div class="subsection-divider"></div>
    <?php endif; ?>

    <?php if ($has_team) :
        $organizers = array();
        $curators   = array();
        $operations = array();
        $finance    = array();
        $design     = array();
        $marketing  = array();
        $others     = array();

        foreach ($team_posts as $member) {
            $group = get_post_meta($member->ID, '_tedxku_team_group', true) ?: 'other';
            if ($group === 'organizer' || $group === 'co-organizer') {
                $organizers[] = $member;
            } elseif ($group === 'curator') {
                $curators[] = $member;
            } elseif ($group === 'operations') {
                $operations[] = $member;
            } elseif ($group === 'finance') {
                $finance[] = $member;
            } elseif ($group === 'design') {
                $design[] = $member;
            } elseif ($group === 'marketing') {
                $marketing[] = $member;
            } else {
                $others[] = $member;
            }
        }
    ?>
        <div class="section-heading" id="team">
            <div>
                <div class="section-label">The People Behind It</div>
                <h2>Organizing <span>Committee.</span></h2>
            </div>
        </div>

        <?php if (!empty($organizers)) : ?>
            <div class="group-block">
                <h3 class="group-title">Leadership</h3>
                <div class="committee-row-leaders">
                    <?php foreach ($organizers as $leader) {
                        tedxku_front_team_card($leader, true);
                    } ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($curators)) : ?>
            <div class="group-block">
                <div class="committee-row-curator">
                    <?php foreach ($curators as $curator) {
                        tedxku_front_team_card($curator, false);
                    } ?>
                </div>
            </div>
        <?php endif; ?>

        <?php
        $members = array_merge($operations, $finance, $design, $marketing, $others);
        if (!empty($members)) : ?>
            <div class="group-block">
                <div class="team-grid team-grid-six">
                    <?php foreach ($members as $member) {
                        tedxku_front_team_card($member, false);
                    } ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</section>
<?php endif; ?>

<?php
// FAQ — hidden completely if no FAQs are published.
$faqs = new WP_Query(array(
    'post_type'      => 'faq',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
));
if ($faqs->have_posts()) :
?>
<section class="section-pad section-dark" id="faq">
    <div class="section-heading" style="justify-content:center;text-align:center;">
        <div>
            <div class="section-label">Common Questions</div>
            <h2>Frequently <span>Asked.</span></h2>
        </div>
    </div>

    <div class="faq-list">
        <?php while ($faqs->have_posts()) : $faqs->the_post(); ?>
            <details class="faq-item">
                <summary><?php the_title(); ?></summary>
                <div class="faq-answer"><?php the_content(); ?></div>
            </details>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>

<!-- RSVP / FINAL CTA -->
<section class="rsvp">
    <div class="section-label">Be Part of the Conversation</div>
    <h2>Ideas are better<br><span>when shared.</span></h2>
    <p>Join us for a day of ideas, conversations, and perspectives worth sharing.</p>
    <div class="actions" style="justify-content:center;">
        <a class="button" href="<?php echo esc_url($register_url); ?>"><?php echo esc_html($cta_text); ?></a>
        <a class="button button-outline" href="<?php echo esc_url($event_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(get_theme_mod('tedxku_tedx_event_btn_text', 'TEDx Event Page')); ?></a>
    </div>
</section>

<?php get_footer(); ?>
