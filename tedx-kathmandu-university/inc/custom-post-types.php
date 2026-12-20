<?php
/**
 * Custom Post Types, Taxonomies, and Meta Boxes for TEDxKathmandu University.
 *
 * Allows managing Speakers, Organizing Committee Members, and Sponsors
 * directly from the WordPress Admin Dashboard without editing code.
 *
 * @package tedxku
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register CPTs and Taxonomies.
 */
function tedxku_register_post_types(): void {
    // SPEAKERS
    register_post_type('speaker', array(
        'labels' => array(
            'name'          => __('Speakers', 'tedxku'),
            'singular_name' => __('Speaker', 'tedxku'),
            'add_new_item'  => __('Add New Speaker', 'tedxku'),
            'edit_item'     => __('Edit Speaker', 'tedxku'),
            'all_items'     => __('All Speakers', 'tedxku'),
            'menu_name'     => __('Speakers', 'tedxku'),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'speakers'),
        'menu_icon'     => 'dashicons-microphone',
        'menu_position' => 5,
        'show_in_rest'  => false,
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
    ));

    // ORGANIZING COMMITTEE (TEAM MEMBERS)
    register_post_type('team_member', array(
        'labels' => array(
            'name'          => __('Organizing Committee', 'tedxku'),
            'singular_name' => __('Committee Member', 'tedxku'),
            'add_new_item'  => __('Add Committee Member', 'tedxku'),
            'edit_item'     => __('Edit Committee Member', 'tedxku'),
            'all_items'     => __('All Members', 'tedxku'),
            'menu_name'     => __('Team / Committee', 'tedxku'),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'team'),
        'menu_icon'     => 'dashicons-groups',
        'menu_position' => 6,
        'show_in_rest'  => true,
        'supports'      => array('title', 'thumbnail', 'excerpt', 'page-attributes'),
    ));

    register_taxonomy('team_department', 'team_member', array(
        'labels' => array(
            'name'          => __('Departments / Teams', 'tedxku'),
            'singular_name' => __('Department', 'tedxku'),
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array('slug' => 'team-department'),
    ));

    // SPONSORS
    register_post_type('sponsor', array(
        'labels' => array(
            'name'          => __('Sponsors', 'tedxku'),
            'singular_name' => __('Sponsor', 'tedxku'),
            'add_new_item'  => __('Add New Sponsor', 'tedxku'),
            'edit_item'     => __('Edit Sponsor', 'tedxku'),
            'all_items'     => __('All Sponsors', 'tedxku'),
            'menu_name'     => __('Sponsors', 'tedxku'),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'sponsors'),
        'menu_icon'     => 'dashicons-awards',
        'menu_position' => 7,
        'show_in_rest'  => true,
        'supports'      => array('title', 'thumbnail', 'excerpt', 'page-attributes'),
    ));

    register_taxonomy('sponsor_tier', 'sponsor', array(
        'labels' => array(
            'name'          => __('Sponsor Tiers', 'tedxku'),
            'singular_name' => __('Sponsor Tier', 'tedxku'),
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array('slug' => 'sponsor-tier'),
    ));

    // FAQ
    register_post_type('faq', array(
        'labels' => array(
            'name'          => __('FAQs', 'tedxku'),
            'singular_name' => __('FAQ', 'tedxku'),
            'add_new_item'  => __('Add New FAQ', 'tedxku'),
            'edit_item'     => __('Edit FAQ', 'tedxku'),
            'all_items'     => __('All FAQs', 'tedxku'),
            'menu_name'     => __('FAQs', 'tedxku'),
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-editor-help',
        'menu_position' => 8,
        'show_in_rest'  => false,
        'supports'      => array('title', 'editor', 'page-attributes'),
    ));

    // PREVIOUS YEARS' EVENTS (EDITIONS)
    register_post_type('event_edition', array(
        'labels' => array(
            'name'          => __('Previous Editions', 'tedxku'),
            'singular_name' => __('Event Edition', 'tedxku'),
            'add_new_item'  => __('Add New Edition', 'tedxku'),
            'edit_item'     => __('Edit Edition', 'tedxku'),
            'all_items'     => __('All Editions', 'tedxku'),
            'menu_name'     => __('Previous Events', 'tedxku'),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'editions'),
        'menu_icon'     => 'dashicons-calendar-alt',
        'menu_position' => 9,
        'show_in_rest'  => false,
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
    ));
}
add_action('init', 'tedxku_register_post_types');

/**
 * Add Meta Boxes for Speaker, Team Member, and Sponsor details.
 */
function tedxku_add_meta_boxes(): void {
    add_meta_box(
        'tedxku_speaker_details',
        __('Speaker & Talk Details', 'tedxku'),
        'tedxku_render_speaker_meta_box',
        'speaker',
        'normal',
        'high'
    );

    add_meta_box(
        'tedxku_team_details',
        __('Member Details & Links', 'tedxku'),
        'tedxku_render_team_meta_box',
        'team_member',
        'normal',
        'high'
    );

    add_meta_box(
        'tedxku_sponsor_details',
        __('Sponsor Details & Optional Photo', 'tedxku'),
        'tedxku_render_sponsor_meta_box',
        'sponsor',
        'normal',
        'high'
    );

    add_meta_box(
        'tedxku_edition_details',
        __('Previous Event Edition Details', 'tedxku'),
        'tedxku_render_edition_meta_box',
        'event_edition',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'tedxku_add_meta_boxes');

/**
 * Helper to render a clean admin input row.
 */
function tedxku_meta_field(string $label, string $name, string $value, string $type = 'text', string $placeholder = ''): void {
    echo '<p style="margin-bottom:14px;">';
    echo '<label for="' . esc_attr($name) . '" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html($label) . '</label>';
    if ($type === 'textarea') {
        echo '<textarea id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" rows="3" style="width:100%;" placeholder="' . esc_attr($placeholder) . '">' . esc_textarea($value) . '</textarea>';
    } else {
        echo '<input type="' . esc_attr($type) . '" id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" style="width:100%;" placeholder="' . esc_attr($placeholder) . '" />';
    }
    echo '</p>';
}

function tedxku_render_speaker_meta_box(WP_Post $post): void {
    wp_nonce_field('tedxku_save_meta', 'tedxku_meta_nonce');
    echo '<p style="color:#666;margin-bottom:16px;">' . esc_html__('Upload the speaker photo using the "Featured Image" panel on the right. Use the main editor above for the full speaker bio.', 'tedxku') . '</p>';

    tedxku_meta_field('Designation / Role', '_tedxku_speaker_role', get_post_meta($post->ID, '_tedxku_speaker_role', true), 'text', 'e.g. Neuroscientist & Author');
    tedxku_meta_field('Organization / Affiliation', '_tedxku_speaker_org', get_post_meta($post->ID, '_tedxku_speaker_org', true), 'text', 'e.g. Kathmandu University');
    tedxku_meta_field('Talk Title', '_tedxku_talk_title', get_post_meta($post->ID, '_tedxku_talk_title', true), 'text', 'e.g. Seeing Through the Noise');
    tedxku_meta_field('Short Talk Summary', '_tedxku_talk_summary', get_post_meta($post->ID, '_tedxku_talk_summary', true), 'textarea', 'One or two sentences about the talk.');
    tedxku_meta_field('Session Time', '_tedxku_session_time', get_post_meta($post->ID, '_tedxku_session_time', true), 'text', 'e.g. 11:30 AM – 11:48 AM');
    tedxku_meta_field('Stage / Session', '_tedxku_stage', get_post_meta($post->ID, '_tedxku_stage', true), 'text', 'e.g. Session 1 · Main Auditorium');
    tedxku_meta_field('YouTube Talk Video URL (optional)', '_tedxku_video_url', get_post_meta($post->ID, '_tedxku_video_url', true), 'url', 'https://www.youtube.com/watch?v=...');
    tedxku_meta_field('LinkedIn URL', '_tedxku_linkedin', get_post_meta($post->ID, '_tedxku_linkedin', true), 'url', 'https://linkedin.com/in/...');
    tedxku_meta_field('Instagram URL', '_tedxku_instagram', get_post_meta($post->ID, '_tedxku_instagram', true), 'url', 'https://instagram.com/...');
    tedxku_meta_field('Website URL', '_tedxku_website', get_post_meta($post->ID, '_tedxku_website', true), 'url', 'https://...');
}

function tedxku_render_team_meta_box(WP_Post $post): void {
    wp_nonce_field('tedxku_save_meta', 'tedxku_meta_nonce');
    $current_group = get_post_meta($post->ID, '_tedxku_team_group', true) ?: 'other';
    $groups = array(
        'organizer'    => 'Organizer / Licensee (Leadership)',
        'co-organizer' => 'Co-Organizer (Leadership)',
        'curator'      => 'Curator',
        'operations'   => 'Operation and Management',
        'finance'      => 'Finance and Partnership',
        'design'       => 'Design and Creative',
        'marketing'    => 'Marketing',
        'other'        => 'Other / Supporting Team',
    );

    echo '<p style="color:#666;margin-bottom:16px;">' . esc_html__('Upload the member photo using the "Featured Image" panel on the right, choose their Hierarchy Group below, and optionally assign a Department/Team.', 'tedxku') . '</p>';

    echo '<p style="margin-bottom:14px;">';
    echo '<label for="_tedxku_team_group" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html__('Hierarchy Group', 'tedxku') . '</label>';
    echo '<select id="_tedxku_team_group" name="_tedxku_team_group" style="width:100%;">';
    foreach ($groups as $val => $label) {
        echo '<option value="' . esc_attr($val) . '" ' . selected($current_group, $val, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select></p>';

    tedxku_meta_field('Role / Position', '_tedxku_team_role', get_post_meta($post->ID, '_tedxku_team_role', true), 'text', 'e.g. Organizer & Licensee');
    tedxku_meta_field('LinkedIn URL', '_tedxku_linkedin', get_post_meta($post->ID, '_tedxku_linkedin', true), 'url', 'https://linkedin.com/in/...');
    tedxku_meta_field('Instagram URL', '_tedxku_instagram', get_post_meta($post->ID, '_tedxku_instagram', true), 'url', 'https://instagram.com/...');
    tedxku_meta_field('Email Address', '_tedxku_email', get_post_meta($post->ID, '_tedxku_email', true), 'email', 'name@ku.edu.np');
}

function tedxku_render_sponsor_meta_box(WP_Post $post): void {
    wp_nonce_field('tedxku_save_meta', 'tedxku_meta_nonce');
    echo '<p style="color:#666;margin-bottom:16px;">' . esc_html__('Upload the sponsor logo using the "Featured Image" panel on the right, and assign a Sponsor Tier (e.g. Title Sponsor, Gold Partner, Media Partner).', 'tedxku') . '</p>';

    tedxku_meta_field('Website URL', '_tedxku_website', get_post_meta($post->ID, '_tedxku_website', true), 'url', 'https://...');
    tedxku_meta_field('Optional Sponsor Photo / Banner URL', '_tedxku_sponsor_photo', get_post_meta($post->ID, '_tedxku_sponsor_photo', true), 'url', 'Paste a Media Library image URL (optional)');
}

function tedxku_render_edition_meta_box(WP_Post $post): void {
    wp_nonce_field('tedxku_save_meta', 'tedxku_meta_nonce');
    echo '<p style="color:#666;margin-bottom:16px;">' . esc_html__('Upload the event banner/photo as the "Featured Image". Use the main editor above for full event highlights, gallery photos, and speaker recap.', 'tedxku') . '</p>';

    tedxku_meta_field('Year (e.g. 2026)', '_tedxku_edition_year', get_post_meta($post->ID, '_tedxku_edition_year', true), 'text', '2026');
    tedxku_meta_field('Theme Title', '_tedxku_edition_theme', get_post_meta($post->ID, '_tedxku_edition_theme', true), 'text', 'e.g. Uncharted Horizons');
    tedxku_meta_field('Event Date', '_tedxku_edition_date', get_post_meta($post->ID, '_tedxku_edition_date', true), 'text', 'e.g. 12 February 2026');
    tedxku_meta_field('Venue', '_tedxku_edition_venue', get_post_meta($post->ID, '_tedxku_edition_venue', true), 'text', 'e.g. CV Raman Auditorium, Dhulikhel');
    tedxku_meta_field('Speakers Highlight / List', '_tedxku_edition_speakers', get_post_meta($post->ID, '_tedxku_edition_speakers', true), 'textarea', 'Comma or line-separated speaker names from this edition.');
    tedxku_meta_field('Sponsors Highlight / List', '_tedxku_edition_sponsors', get_post_meta($post->ID, '_tedxku_edition_sponsors', true), 'textarea', 'Comma or line-separated sponsors from this edition.');
    tedxku_meta_field('YouTube Playlist / Talk Video URL', '_tedxku_video_url', get_post_meta($post->ID, '_tedxku_video_url', true), 'url', 'https://www.youtube.com/...');
}

/**
 * Save Meta Box values safely.
 */
function tedxku_save_meta_boxes(int $post_id): void {
    if (!isset($_POST['tedxku_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tedxku_meta_nonce'])), 'tedxku_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_fields = array(
        '_tedxku_speaker_role',
        '_tedxku_speaker_org',
        '_tedxku_talk_title',
        '_tedxku_session_time',
        '_tedxku_stage',
        '_tedxku_team_role',
        '_tedxku_team_group',
        '_tedxku_edition_year',
        '_tedxku_edition_theme',
        '_tedxku_edition_date',
        '_tedxku_edition_venue',
    );
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }

    foreach (array('_tedxku_talk_summary', '_tedxku_edition_speakers', '_tedxku_edition_sponsors') as $ta_field) {
        if (isset($_POST[$ta_field])) {
            update_post_meta($post_id, $ta_field, sanitize_textarea_field(wp_unslash($_POST[$ta_field])));
        }
    }

    $url_fields = array(
        '_tedxku_video_url',
        '_tedxku_linkedin',
        '_tedxku_instagram',
        '_tedxku_website',
        '_tedxku_sponsor_photo',
    );
    foreach ($url_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, esc_url_raw(wp_unslash($_POST[$field])));
        }
    }

    if (isset($_POST['_tedxku_email'])) {
        update_post_meta($post_id, '_tedxku_email', sanitize_email(wp_unslash($_POST['_tedxku_email'])));
    }
}
add_action('save_post', 'tedxku_save_meta_boxes');
