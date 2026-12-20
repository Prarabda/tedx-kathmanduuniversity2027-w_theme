<?php
/**
 * Single Speaker detail view template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) : the_post();
    $role         = get_post_meta(get_the_ID(), '_tedxku_speaker_role', true);
    $org          = get_post_meta(get_the_ID(), '_tedxku_speaker_org', true);
    $talk_title   = get_post_meta(get_the_ID(), '_tedxku_talk_title', true);
    $talk_summary = get_post_meta(get_the_ID(), '_tedxku_talk_summary', true);
    $session_time = get_post_meta(get_the_ID(), '_tedxku_session_time', true);
    $stage        = get_post_meta(get_the_ID(), '_tedxku_stage', true);
    $video_url    = get_post_meta(get_the_ID(), '_tedxku_video_url', true);
    $embed_url    = tedxku_youtube_embed_url($video_url);
    $linkedin     = get_post_meta(get_the_ID(), '_tedxku_linkedin', true);
    $instagram    = get_post_meta(get_the_ID(), '_tedxku_instagram', true);
    $website      = get_post_meta(get_the_ID(), '_tedxku_website', true);
?>

<section class="single-speaker-hero">
    <div style="margin-bottom: 32px;">
        <a class="social-chip" href="<?php echo esc_url(get_post_type_archive_link('speaker')); ?>">&larr; All Speakers</a>
    </div>

    <div class="single-speaker-grid">
        <div class="single-speaker-photo">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php else : ?>
                <div class="speaker-card-placeholder" style="font-size:88px;"><?php echo esc_html(mb_substr(get_the_title(), 0, 1)); ?></div>
            <?php endif; ?>
        </div>

        <div class="single-speaker-info">
            <?php if ($role) : ?>
                <div class="section-label"><?php echo esc_html($role); ?></div>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>

            <?php if ($org) : ?>
                <div class="single-speaker-org"><?php echo esc_html($org); ?></div>
            <?php endif; ?>

            <?php if ($talk_title) : ?>
                <div class="talk-badge-box">
                    <span class="talk-badge-label">TEDx Talk</span>
                    <p class="talk-badge-title">&ldquo;<?php echo esc_html($talk_title); ?>&rdquo;</p>
                    <?php if ($talk_summary) : ?>
                        <p style="margin:12px 0 0;color:#bbb;font-size:15px;line-height:1.7;"><?php echo esc_html($talk_summary); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($session_time || $stage) : ?>
                <div class="speaker-meta-row">
                    <?php if ($session_time) : ?>
                        <div class="speaker-meta-item">
                            <span>Session Time</span>
                            <strong><?php echo esc_html($session_time); ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if ($stage) : ?>
                        <div class="speaker-meta-item">
                            <span>Stage / Session</span>
                            <strong><?php echo esc_html($stage); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($linkedin || $instagram || $website) : ?>
                <div class="social-links-row">
                    <?php if ($linkedin) : ?>
                        <a class="social-chip" href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    <?php endif; ?>
                    <?php if ($instagram) : ?>
                        <a class="social-chip" href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <?php endif; ?>
                    <?php if ($website) : ?>
                        <a class="social-chip" href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener noreferrer">Website</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-pad section-dark">
    <div class="single-speaker-body">
        <?php if (get_the_content()) : ?>
            <div class="section-label">About the Speaker</div>
            <?php the_content(); ?>
        <?php elseif (has_excerpt()) : ?>
            <div class="section-label">About the Speaker</div>
            <p><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>

        <?php if ($embed_url) : ?>
            <div class="video-embed-wrap">
                <iframe
                    src="<?php echo esc_url($embed_url); ?>"
                    title="<?php echo esc_attr(get_the_title() . ' TEDx Talk'); ?>"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>
        <?php endif; ?>
    </div>

    <div class="speaker-nav">
        <?php
        $prev = get_previous_post();
        $next = get_next_post();
        if ($prev) :
        ?>
            <a class="button button-outline" href="<?php echo esc_url(get_permalink($prev)); ?>">&larr; <?php echo esc_html($prev->post_title); ?></a>
        <?php else : ?>
            <span></span>
        <?php endif; ?>

        <?php if ($next) : ?>
            <a class="button button-outline" href="<?php echo esc_url(get_permalink($next)); ?>"><?php echo esc_html($next->post_title); ?> &rarr;</a>
        <?php endif; ?>
    </div>
</section>

<?php
endwhile;
get_footer();
