<?php
/**
 * Template Name: Registration (Tally Form)
 *
 * Allows embedding a Tally.so registration form without touching code:
 * paste your Tally URL in Appearance -> Customize -> TEDx Event & Hero Settings
 * ("Tally Form URL"), or paste a Tally embed directly in the page editor.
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
$tally_url  = trim((string) get_theme_mod('tedxku_tally_form_url', ''));

// Convert standard tally.so/r/ID link into an embeddable tally.so/embed/ID URL.
$tally_embed_url = '';
if ($tally_url) {
    if (preg_match('~tally\.so/(?:r|embed)/([a-zA-Z0-9]+)~', $tally_url, $matches)) {
        $tally_embed_url = 'https://tally.so/embed/' . $matches[1] . '?alignLeft=1&hideTitle=1&transparentBackground=1&dynamicHeight=1';
    } else {
        $tally_embed_url = $tally_url;
    }
}
?>

<section class="page-hero">
    <div class="section-label">Reserve Your Seat</div>
    <h1>Event <span>Registration.</span></h1>
    <p>Join us on <?php echo esc_html($event_date); ?> at <?php echo esc_html($venue); ?> for a day of ideas, conversations, and perspectives worth sharing.</p>
</section>

<section class="section-pad section-dark">
    <div class="two-col" style="grid-template-columns: minmax(0, 1fr) minmax(260px, 360px);">
        <div class="info-card" style="padding: 36px;">
            <div class="section-label">Registration Form</div>

            <?php if ($tally_embed_url) : ?>
                <iframe
                    data-tally-src="<?php echo esc_url($tally_embed_url); ?>"
                    loading="lazy"
                    width="100%"
                    height="560"
                    frameborder="0"
                    marginheight="0"
                    marginwidth="0"
                    title="TEDxKathmandu University Registration Form"
                    style="background:transparent;"
                ></iframe>
                <script>
                (function () {
                    var d = document, w = "https://tally.so/widgets/embed.js", v = function () {
                        if (typeof Tally !== "undefined") { Tally.loadEmbeds(); }
                        else {
                            d.querySelectorAll("iframe[data-tally-src]:not([src])").forEach(function (e) {
                                e.src = e.dataset.tallySrc;
                            });
                        }
                    };
                    if (typeof Tally !== "undefined") { v(); }
                    else if (d.querySelector('script[src="' + w + '"]') === null) {
                        var s = d.createElement("script"); s.src = w; s.onload = v; s.onerror = v; d.body.appendChild(s);
                    }
                })();
                </script>
            <?php else :
                $has_content = false;
                while (have_posts()) : the_post();
                    if (get_the_content()) {
                        $has_content = true;
                        the_content();
                    }
                endwhile;
                if (!$has_content) :
            ?>
                <div class="empty-state" style="border-style:dashed;">
                    <h3>Tally Form Coming Soon</h3>
                    <p>When your Tally form is ready, paste its URL (e.g. <code>https://tally.so/r/your-form-id</code>) in <strong>Appearance &rarr; Customize &rarr; TEDx Event &amp; Hero Settings &rarr; Tally Form URL</strong>, and it will appear here automatically.</p>
                </div>
            <?php
                endif;
            endif;
            ?>
        </div>

        <aside class="info-card">
            <div class="section-label">Event Details</div>
            <h3>TEDxKathmandu University 2027</h3>
            <p><strong>Date:</strong> <?php echo esc_html($event_date); ?></p>
            <p><strong>Venue:</strong> <?php echo esc_html($venue); ?></p>
            <p><strong>Theme:</strong> Perceiving Perspectives</p>
            <a class="button button-outline" style="width:100%;margin-top:16px;" href="<?php echo esc_url($event_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(get_theme_mod('tedxku_tedx_event_btn_text', 'TEDx Event Page')); ?></a>
        </aside>
    </div>
</section>

<?php get_footer(); ?>
