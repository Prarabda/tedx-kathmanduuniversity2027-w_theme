<?php
/**
 * 404 Not Found template.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<section class="page-hero" style="text-align:center;">
    <div class="section-label">Error 404</div>
    <h1>Page Not <span>Found.</span></h1>
    <p style="margin:0 auto 32px;">The page you are looking for may have been moved or does not exist.</p>
    <a class="button" href="<?php echo esc_url(home_url('/')); ?>">Back to Home</a>
</section>

<?php get_footer(); ?>
