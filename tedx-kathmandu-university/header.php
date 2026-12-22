
<?php
/**
 * Header template for TEDxKathmandu University.
 *
 * @package tedxku
 */

if (!defined('ABSPATH')) {
    exit;
}

$cta_url      = get_theme_mod('tedxku_cta_url', home_url('/register/'));
$register_url = ($cta_url && $cta_url !== '#') ? $cta_url : home_url('/register/');

// Favicon: Uses the WordPress Site Icon if configured.
$favicon_url = get_site_icon_url(512);

if (!$favicon_url) {
    $favicon_url = get_template_directory_uri() . '/assets/images/favicon.png';
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO Meta Tags -->
    <meta name="description" content="Discover TEDxKathmandu University 2027, themed Perceiving Perspectives. Join inspiring talks, diverse ideas and meaningful conversations on 04 February 2027 at Kathmandu University, Dhulikhel, Nepal.">

    <meta name="author" content="TEDxKathmandu University Organizing Committee">
    <meta name="robots" content="index, follow">

    <!-- Website Favicon -->
    <?php if ($favicon_url) : ?>
        <link rel="icon" href="<?php echo esc_url($favicon_url); ?>">
        <link rel="apple-touch-icon" href="<?php echo esc_url($favicon_url); ?>">
    <?php endif; ?>

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="TEDxKathmandu University 2027 | Perceiving Perspectives">
    <meta property="og:description" content="Experience TEDxKathmandu University 2027 at Kathmandu University, Dhulikhel, Nepal.">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:site_name" content="TEDxKathmandu University">
    <meta property="og:image" content="https://tedxkathmanduuniversity.ku.edu.np/wp-content/uploads/2026/12/Theme-Logo.png">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="TEDxKathmandu University 2027 | Perceiving Perspectives">
    <meta name="twitter:description" content="Explore diverse ideas and perspectives at TEDxKathmandu University 2027, Dhulikhel, Nepal.">
    <meta name="twitter:image" content="https://tedxkathmanduuniversity.ku.edu.np/wp-content/uploads/2026/12/Theme-Logo.png">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
        <?php
        $logo_img = '';

        if (has_custom_logo()) {
            $logo_id  = get_theme_mod('custom_logo');
            $logo_img = wp_get_attachment_image_url($logo_id, 'full');
        }

        if (!$logo_img) {
            $logo_img = get_template_directory_uri() . '/assets/images/nav-logo.png';
        }
        ?>

        <img class="brand-logo"
             src="<?php echo esc_url($logo_img); ?>"
             alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
    </a>

    <button class="menu-toggle"
            type="button"
            aria-label="<?php esc_attr_e('Toggle menu', 'tedxku'); ?>"
            aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="main-nav" aria-label="<?php esc_attr_e('Primary navigation', 'tedxku'); ?>">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'nav-menu',
            'fallback_cb'    => 'tedxku_default_menu',
        ));
        ?>

        <?php if (get_theme_mod('tedxku_show_nav_register', false)) : ?>
            <a class="button nav-register-btn"
               href="<?php echo esc_url($register_url); ?>">
                <?php echo esc_html(get_theme_mod('tedxku_nav_cta_text', 'Register')); ?>
            </a>
        <?php endif; ?>
    </nav>
</header>

<main id="primary">
