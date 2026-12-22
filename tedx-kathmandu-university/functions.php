<?php
/**
 * TEDxKathmandu University theme functions and definitions.
 *
 * @package tedxku
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TEDXKU_VERSION', '1.0.8');

/**
 * Theme setup.
 */
function tedxku_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'tedxku'),
        'footer'  => __('Footer Links', 'tedxku'),
    ));

    add_image_size('tedxku-portrait', 640, 720, true);
    add_image_size('tedxku-square', 600, 600, true);
    add_image_size('tedxku-banner', 1200, 675, true);
}
add_action('after_setup_theme', 'tedxku_setup');

/**
 * Enqueue styles and scripts.
 */
function tedxku_assets(): void {
    wp_enqueue_style(
        'tedxku-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,600;1,700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'tedxku-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('tedxku-fonts'),
        TEDXKU_VERSION
    );

    wp_enqueue_style(
        'tedxku-style',
        get_stylesheet_uri(),
        array('tedxku-main'),
        TEDXKU_VERSION
    );

    wp_enqueue_script(
        'tedxku-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        TEDXKU_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'tedxku_assets');

/**
 * Helper to check if a custom post type has at least one published entry.
 */
function tedxku_has_posts(string $post_type): bool {
    $counts = wp_count_posts($post_type);
    return isset($counts->publish) && (int) $counts->publish > 0;
}

/**
 * Default dynamic navigation menu ordered per specification:
 * Home, Theme, Speakers, Sponsors & Team, FAQ, Previous Years' Events.
 * Dynamically hides optional items when no published content exists.
 */
function tedxku_default_menu(): void {
    $base = is_front_page() ? '' : home_url('/');

    $items = array(
        'Home'  => home_url('/'),
        'Theme' => $base . '#theme',
    );

    if (tedxku_has_posts('speaker')) {
        $items['Speakers'] = $base . '#speakers';
    }

    if (tedxku_has_posts('sponsor')) {
        $items['Sponsors'] = $base . '#sponsors-team';
    }

    if (tedxku_has_posts('team_member')) {
        $items['Team'] = $base . '#team';
    }

    if (tedxku_has_posts('faq')) {
        $items['FAQ'] = $base . '#faq';
    }

    $editions = get_posts(array(
        'post_type'      => 'event_edition',
        'posts_per_page' => -1,
        'meta_key'       => '_tedxku_edition_year',
        'orderby'        => 'meta_value',
        'order'          => 'DESC',
    ));

    echo '<ul class="nav-menu">';
    foreach ($items as $label => $url) {
        if ($label === "Previous Years' Events") {
            continue;
        }
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }

    if (!empty($editions)) {
        $archive_url = get_post_type_archive_link('event_edition') ?: home_url('/editions/');
        echo '<li class="nav-dropdown">';
        echo '<a href="' . esc_url($archive_url) . '" class="nav-dropdown-toggle" aria-haspopup="true" aria-expanded="false">Previous Events <span aria-hidden="true">&#9662;</span></a>';
        echo '<ul class="nav-dropdown-menu">';
        foreach ($editions as $ed) {
            $year      = get_post_meta($ed->ID, '_tedxku_edition_year', true);
            $label     = $year ? $year : $ed->post_title;
            $event_url = get_post_meta($ed->ID, '_tedxku_event_url', true) ?: get_permalink($ed->ID);
            $video_url = get_post_meta($ed->ID, '_tedxku_video_url', true);
            echo '<li class="nav-subdropdown">';
            echo '<button type="button" class="nav-subdropdown-toggle" aria-haspopup="true" aria-expanded="false">';
            echo '<span>' . esc_html($label) . '</span><span class="nav-subdropdown-arrow" aria-hidden="true">&#9656;</span>';
            echo '</button>';
            echo '<ul class="nav-subdropdown-menu">';
            echo '<li><a href="' . esc_url($event_url) . '" target="_blank" rel="noopener noreferrer">Event Page</a></li>';
            if (!empty($video_url)) {
                echo '<li><a href="' . esc_url($video_url) . '" target="_blank" rel="noopener noreferrer">Watch Videos</a></li>';
            }
            echo '</ul>';
            echo '</li>';
        }
        echo '</ul>';
        echo '</li>';
    }
    echo '</ul>';
}

/**
 * Convert a YouTube URL into an embeddable URL.
 */
function tedxku_youtube_embed_url(string $url): string {
    if (empty($url)) {
        return '';
    }
    if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([a-zA-Z0-9_-]{11})~', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return '';
}

/**
 * Flush rewrite rules on theme activation so CPT URLs work immediately.
 */
function tedxku_rewrite_flush(): void {
    tedxku_register_post_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'tedxku_rewrite_flush');

require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/customizer.php';
