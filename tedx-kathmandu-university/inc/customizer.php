<?php
/**
 * WordPress Customizer settings for TEDxKathmandu University.
 *
 * @package tedxku
 */

if (!defined('ABSPATH')) {
    exit;
}

function tedxku_customize_register(WP_Customize_Manager $wp_customize): void {
    // Event & Hero Section
    $wp_customize->add_section('tedxku_event_section', array(
        'title'    => __('TEDx Event & Hero Settings', 'tedxku'),
        'priority' => 30,
    ));

    $settings = array(
        'tedxku_eyebrow' => array(
            'label'   => __('Hero Eyebrow', 'tedxku'),
            'default' => 'Kathmandu University Presents',
            'type'    => 'text',
        ),
        'tedxku_hero_line1' => array(
            'label'   => __('Hero Title Line 1', 'tedxku'),
            'default' => 'Perceiving',
            'type'    => 'text',
        ),
        'tedxku_hero_line2' => array(
            'label'   => __('Hero Title Line 2 (Red Italic)', 'tedxku'),
            'default' => 'Perspectives.',
            'type'    => 'text',
        ),
        'tedxku_hero_desc' => array(
            'label'   => __('Hero Description', 'tedxku'),
            'default' => 'We see the world through different lenses. Our experiences shape what we believe, how we understand, and the possibilities we recognise. What happens when we begin to see things differently?',
            'type'    => 'textarea',
        ),
        'tedxku_event_date' => array(
            'label'   => __('Event Date', 'tedxku'),
            'default' => '04 February 2027',
            'type'    => 'text',
        ),
        'tedxku_event_location_short' => array(
            'label'   => __('Short Location (Hero)', 'tedxku'),
            'default' => 'Dhulikhel',
            'type'    => 'text',
        ),
        'tedxku_venue' => array(
            'label'   => __('Full Venue', 'tedxku'),
            'default' => 'CV Raman Auditorium, Dhulikhel',
            'type'    => 'text',
        ),
        'tedxku_cta_text' => array(
            'label'   => __('Registration Button Text', 'tedxku'),
            'default' => 'Registration Opening Soon',
            'type'    => 'text',
        ),
        'tedxku_cta_url' => array(
            'label'   => __('Registration Button URL', 'tedxku'),
            'default' => '#',
            'type'    => 'url',
        ),
        'tedxku_show_nav_register' => array(
            'label'   => __('Show Register Button in Navbar (turn on when registration starts)', 'tedxku'),
            'default' => false,
            'type'    => 'checkbox',
        ),
        'tedxku_nav_cta_text' => array(
            'label'   => __('Navbar Register Button Text', 'tedxku'),
            'default' => 'Register',
            'type'    => 'text',
        ),
        'tedxku_tally_form_url' => array(
            'label'   => __('Tally Form URL (for Registration Page)', 'tedxku'),
            'default' => '',
            'type'    => 'url',
        ),
        'tedxku_tedx_event_url' => array(
            'label'   => __('TEDx Official Event Page URL', 'tedxku'),
            'default' => 'https://www.ted.com/tedx/events/71302',
            'type'    => 'url',
        ),
        'tedxku_tedx_event_btn_text' => array(
            'label'   => __('TEDx Event Page Button Text', 'tedxku'),
            'default' => 'TEDx Event Page',
            'type'    => 'text',
        ),
        'tedxku_theme_tagline' => array(
            'label'   => __('Theme Tagline', 'tedxku'),
            'default' => 'One world. Different lenses. Infinite possibilities.',
            'type'    => 'text',
        ),
        'tedxku_theme_copy_1' => array(
            'label'   => __('Theme Description Paragraph 1', 'tedxku'),
            'default' => 'Every individual experiences the world differently. Our backgrounds, beliefs, cultures, and experiences influence the way we interpret the things around us.',
            'type'    => 'textarea',
        ),
        'tedxku_theme_copy_2' => array(
            'label'   => __('Theme Description Paragraph 2', 'tedxku'),
            'default' => 'Perceiving Perspectives invites us to challenge our assumptions, explore unfamiliar viewpoints, and look beyond what we already know.',
            'type'    => 'textarea',
        ),
        'tedxku_theme_copy_3' => array(
            'label'   => __('Theme Description Paragraph 3', 'tedxku'),
            'default' => 'Because sometimes, a different perspective is all it takes to discover a possibility we never imagined.',
            'type'    => 'textarea',
        ),
    );

    foreach ($settings as $id => $cfg) {
        $sanitize = ($cfg['type'] === 'checkbox') ? 'wp_validate_boolean' : (($cfg['type'] === 'url') ? 'esc_url_raw' : (($cfg['type'] === 'textarea') ? 'sanitize_textarea_field' : 'sanitize_text_field'));
        $wp_customize->add_setting($id, array(
            'default'           => $cfg['default'],
            'sanitize_callback' => $sanitize,
        ));
        $wp_customize->add_control($id, array(
            'label'   => $cfg['label'],
            'section' => 'tedxku_event_section',
            'type'    => $cfg['type'],
        ));
    }

    // Uploadable / Replaceable / Removable Event Theme Logo
    $wp_customize->add_setting('tedxku_theme_logo', array(
        'default'           => 'https://tedxkathmanduuniversity.ku.edu.np/wp-content/uploads/2026/12/Theme-Logo.png',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'tedxku_theme_logo', array(
        'label'       => __('Event Theme Logo (Upload / Replace / Remove)', 'tedxku'),
        'description' => __('Upload or replace the event theme logo used on the hero section.', 'tedxku'),
        'section'     => 'tedxku_event_section',
    )));

    // Speakers Carousel Autoplay Speed
    $wp_customize->add_setting('tedxku_carousel_autoplay_ms', array(
        'default'           => 5500,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('tedxku_carousel_autoplay_ms', array(
        'label'       => __('Speakers Carousel Speed (ms)', 'tedxku'),
        'description' => __('Time between slides in milliseconds (e.g. 5500 = 5.5s). Set to 0 to disable autoplay.', 'tedxku'),
        'section'     => 'tedxku_event_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'step' => 500,
        ),
    ));

    // Social Links Section
    $wp_customize->add_section('tedxku_socials_section', array(
        'title'    => __('TEDx Social Media Links', 'tedxku'),
        'priority' => 35,
    ));

    $socials = array(
        'tedxku_instagram' => array('Instagram URL', 'https://www.instagram.com/tedxkathmanduuniversity/'),
        'tedxku_facebook'  => array('Facebook URL', 'https://www.facebook.com/tedxkathmanduuniversity/'),
        'tedxku_linkedin'  => array('LinkedIn URL', 'https://np.linkedin.com/company/tedxkathmanduuniversity'),
        'tedxku_youtube'   => array('YouTube URL', 'https://www.youtube.com/@tedxkathmanduuniversity6626'),
    );

    foreach ($socials as $id => $data) {
        $wp_customize->add_setting($id, array(
            'default'           => $data[1],
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control($id, array(
            'label'   => __($data[0], 'tedxku'),
            'section' => 'tedxku_socials_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'tedxku_customize_register');
