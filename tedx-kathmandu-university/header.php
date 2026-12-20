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
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <img class="brand-logo" src="<?php echo esc_url($logo_img); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
    </a>

    <button class="menu-toggle" type="button" aria-label="<?php esc_attr_e('Toggle menu', 'tedxku'); ?>" aria-expanded="false">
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
            <a class="button nav-register-btn" href="<?php echo esc_url($register_url); ?>"><?php echo esc_html(get_theme_mod('tedxku_nav_cta_text', 'Register')); ?></a>
        <?php endif; ?>
    </nav>
</header>

<main id="primary">
