<?php
/**
 * Single Previous Event Edition template (/editions/{slug}/).
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) : the_post();
    $year     = get_post_meta(get_the_ID(), '_tedxku_edition_year', true);
    $theme    = get_post_meta(get_the_ID(), '_tedxku_edition_theme', true);
    $date     = get_post_meta(get_the_ID(), '_tedxku_edition_date', true);
    $venue    = get_post_meta(get_the_ID(), '_tedxku_edition_venue', true);
    $speakers = get_post_meta(get_the_ID(), '_tedxku_edition_speakers', true);
    $sponsors  = get_post_meta(get_the_ID(), '_tedxku_edition_sponsors', true);
    $event_url = get_post_meta(get_the_ID(), '_tedxku_event_url', true);
    $video     = get_post_meta(get_the_ID(), '_tedxku_video_url', true);
    $embed     = tedxku_youtube_embed_url($video);
?>

<section class="page-hero">
    <div style="margin-bottom:24px;">
        <a class="social-chip" href="<?php echo esc_url(get_post_type_archive_link('event_edition')); ?>">&larr; All Previous Editions</a>
    </div>
    <?php if ($year) : ?>
        <div class="section-label">Edition &middot; <?php echo esc_html($year); ?></div>
    <?php endif; ?>
    <h1><?php the_title(); ?></h1>
    <?php if ($theme) : ?>
        <p style="font-family:var(--font-serif);font-style:italic;font-size:26px;color:var(--red);margin-top:8px;">&ldquo;<?php echo esc_html($theme); ?>&rdquo;</p>
    <?php endif; ?>
    <?php if ($event_url || $video) : ?>
        <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:24px;">
            <?php if ($event_url) : ?>
                <a class="button" href="<?php echo esc_url($event_url); ?>" target="_blank" rel="noopener noreferrer">Event Page &nearr;</a>
            <?php endif; ?>
            <?php if ($video) : ?>
                <a class="button button-outline" href="<?php echo esc_url($video); ?>" target="_blank" rel="noopener noreferrer">Watch Videos &nearr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($date || $venue) : ?>
<section class="event-strip">
    <div class="event-grid">
        <?php if ($date) : ?>
            <div class="event">
                <div class="event-icon" aria-hidden="true">&#9719;</div>
                <div>
                    <span class="event-label">Date</span>
                    <span class="event-value"><?php echo esc_html($date); ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($venue) : ?>
            <div class="event">
                <div class="event-icon" aria-hidden="true">&#8982;</div>
                <div>
                    <span class="event-label">Venue</span>
                    <span class="event-value"><?php echo esc_html($venue); ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="section-pad section-dark">
    <?php if (has_post_thumbnail()) : ?>
        <div style="margin-bottom:44px;border:1px solid var(--border);overflow:hidden;">
            <?php the_post_thumbnail('full'); ?>
        </div>
    <?php endif; ?>

    <?php if (get_the_content()) : ?>
        <div class="single-speaker-body" style="margin-bottom:48px;">
            <?php the_content(); ?>
        </div>
    <?php endif; ?>

    <?php if ($speakers || $sponsors) : ?>
        <div class="two-col">
            <?php if ($speakers) : ?>
                <div class="info-card">
                    <div class="section-label">Lineup</div>
                    <h3>Speakers</h3>
                    <p><?php echo nl2br(esc_html($speakers)); ?></p>
                </div>
            <?php endif; ?>
            <?php if ($sponsors) : ?>
                <div class="info-card">
                    <div class="section-label">Supporters</div>
                    <h3>Sponsors &amp; Partners</h3>
                    <p><?php echo nl2br(esc_html($sponsors)); ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($embed) : ?>
        <div class="video-embed-wrap">
            <iframe
                src="<?php echo esc_url($embed); ?>"
                title="<?php echo esc_attr(get_the_title()); ?>"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
            ></iframe>
        </div>
    <?php endif; ?>
</section>

<?php
endwhile;
get_footer();
