
<?php
/**
 * Template Name: Registration (Tally Form)
 *
 * Displays a Tally registration form when configured.
 * Otherwise, displays the Registration Opening Soon announcement.
 *
 * Tally URL can be configured through:
 * Appearance -> Customize -> TEDX Event & Hero Settings -> Tally Form URL
 *
 * @package tedxku
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Event settings.
$event_date = get_theme_mod('tedxku_event_date', '04 February 2027');
$venue      = get_theme_mod('tedxku_venue', 'CV Raman Auditorium, Dhulikhel');
$tally_url  = trim((string) get_theme_mod('tedxku_tally_form_url', ''));

// Generate Tally embed URL.
$tally_embed_url = '';

if ($tally_url) {

    // Convert standard Tally URLs into embed URLs.
    if (preg_match('~tally\.so/(?:r|embed)/([a-zA-Z0-9]+)~', $tally_url, $matches)) {

        $tally_embed_url = 'https://tally.so/embed/' . $matches[1]
            . '?alignLeft=1&hideTitle=1&dynamicHeight=1';

    } elseif (wp_http_validate_url($tally_url)) {

        $tally_embed_url = $tally_url;

    }
}
?>

<!-- Registration Hero -->
<section class="page-hero">

    <div class="section-label">Reserve Your Seat</div>

    <h1>Event <span>Registration.</span></h1>

    <p>
        Join us on <?php echo esc_html($event_date); ?>
        at <?php echo esc_html($venue); ?>
        for a day of ideas, conversations, and perspectives worth sharing.
    </p>

</section>


<!-- Registration Content -->
<section class="section-pad section-dark">

    <div style="
        width:100%;
        max-width:900px;
        margin:0 auto;
    ">

        <?php if ($tally_embed_url) : ?>

            <!-- Tally Registration Form -->

            <div class="section-label" style="margin-bottom:24px;">
                Registration Form
            </div>

            <iframe
                data-tally-src="<?php echo esc_url($tally_embed_url); ?>"
                loading="lazy"
                width="100%"
                height="700"
                frameborder="0"
                marginheight="0"
                marginwidth="0"
                title="TEDxKathmanduUniversity Registration Form"
                style="
                    display:block;
                    width:100%;
                    min-height:700px;
                    border:0;
                    background:transparent;
                    color-scheme:normal;
                "
            ></iframe>

            <!-- Tally Embed Script -->
            <script>
            (function () {

                var d = document;
                var w = "https://tally.so/widgets/embed.js";

                function loadTally() {

                    if (typeof Tally !== "undefined") {

                        Tally.loadEmbeds();

                    } else {

                        d.querySelectorAll(
                            "iframe[data-tally-src]:not([src])"
                        ).forEach(function (iframe) {

                            iframe.src = iframe.dataset.tallySrc;

                        });

                    }
                }

                if (typeof Tally !== "undefined") {

                    loadTally();

                } else if (!d.querySelector('script[src="' + w + '"]')) {

                    var script = d.createElement("script");

                    script.src = w;
                    script.onload = loadTally;
                    script.onerror = loadTally;

                    d.body.appendChild(script);

                }

            })();
            </script>


        <?php else : ?>

            <!-- Registration Opening Soon Announcement -->

            <div class="empty-state" style="
                text-align:Justify;
                max-width:760px;
                margin:0 auto;
                padding:60px 30px;
                border:0;
            ">

                <div class="section-label">
                   Stay Tuned
                </div>

                <h2 style="text-align: center;">
                Registration Opens Soon.
                </h2>

                <p>
                    Great ideas deserve an audience.
                    And we'd love for you to be part of ours.
                </p>

                <p>
                    TEDxKathmanduUniversity is bringing together inspiring
                    voices, fresh perspectives, and ideas worth spreading.
                    Get ready for a day of curiosity, connection, and
                    conversations that could change the way you see the world.
                </p>

                <p>
                    <strong>We're getting things ready. Are you?</strong>
                </p>

                <p>
                    Registration details will be announced soon.
                    Keep an eye on our website and social media channels
                    so you don't miss your chance to be part of the experience.
                </p>

                <p style="margin-top:28px;">

                    <a
                        href="https://tedxkathmanduuniversity.ku.edu.np"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <strong>Visit Our Official Website →</strong>
                    </a>

                </p>

                <p>
                    Have questions? Reach us at
                    <a href="mailto:tedxkathmanduuniversity@ku.edu.np">
                        <strong>
                            tedxkathmanduuniversity@ku.edu.np
                        </strong>
                    </a>.
                </p>

                <p style="margin-top:28px;">
                    <strong>
                        Stay curious. Stay inspired. See you soon!
                    </strong>
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>
