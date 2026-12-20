<?php
/**
 * Template Name: Contact & Venue
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$event_date = get_theme_mod('tedxku_event_date', '04 February 2027');
$venue      = get_theme_mod('tedxku_venue', 'CV Raman Auditorium, Dhulikhel');
$event_url  = get_theme_mod('tedxku_tedx_event_url', 'https://www.ted.com/tedx/events/71302');
?>

<section class="page-hero">
    <div class="section-label">Get In Touch</div>
    <h1>Contact <span>Us.</span></h1>
    <p>Questions about registration, speaking, or sponsoring TEDxKathmandu University 2027? Reach out to our organizing committee.</p>
</section>

<section class="section-pad section-dark">
    <div class="two-col">
        <div class="info-card">
            <div class="section-label">Event Details</div>
            <h3><?php echo esc_html($venue); ?></h3>
            <p><strong>Date:</strong> <?php echo esc_html($event_date); ?></p>
            <p><strong>Location:</strong> Kathmandu University, Dhulikhel, Kavre, Nepal</p>
            <a class="button" style="margin-top:16px;" href="<?php echo esc_url($event_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(get_theme_mod('tedxku_tedx_event_btn_text', 'TEDx Event Page')); ?></a>
        </div>

        <div class="info-card">
            <div class="section-label">Message</div>
            <h3>Connect With the Team</h3>
            <?php
            $has_content = false;
            while (have_posts()) : the_post();
                if (get_the_content()) {
                    $has_content = true;
                    the_content();
                }
            endwhile;
            if (!$has_content) :
            ?>
                <p>You can embed any WordPress contact form (such as WPForms or Contact Form 7) directly on this page in the WordPress editor without changing code.</p>
                <p>Follow us on Instagram, Facebook, LinkedIn, or YouTube using the links in the footer for the latest announcements.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
