<?php
/**
 * Footer template for TEDxKathmandu University.
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

$instagram = get_theme_mod('tedxku_instagram', 'https://www.instagram.com/tedxkathmanduuniversity/');
$facebook  = get_theme_mod('tedxku_facebook', 'https://www.facebook.com/tedxkathmanduuniversity/');
$linkedin  = get_theme_mod('tedxku_linkedin', 'https://np.linkedin.com/company/tedxkathmanduuniversity');
$youtube   = get_theme_mod('tedxku_youtube', 'https://www.youtube.com/@tedxkathmanduuniversity6626');
?>
</main>

<footer class="site-footer">
    <div class="footer-main">
        <div>
            <div class="footer-brand">TEDx<span>Kathmandu University</span></div>
            <div class="footer-tagline">Ideas Worth Spreading</div>
        </div>

        <nav class="socials" aria-label="<?php esc_attr_e('Social media links', 'tedxku'); ?>">
            <?php if ($instagram) : ?>
                <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
            <?php endif; ?>
            <?php if ($facebook) : ?>
                <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
            <?php endif; ?>
            <?php if ($linkedin) : ?>
                <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <?php endif; ?>
            <?php if ($youtube) : ?>
                <a href="<?php echo esc_url($youtube); ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="footer-bottom">
        <p>TEDxKathmandu University &middot; 2027</p>
        <p>&copy; <?php echo esc_html(gmdate('Y')); ?> TEDxKathmandu University. This independent TEDx event is operated under license from TED.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
