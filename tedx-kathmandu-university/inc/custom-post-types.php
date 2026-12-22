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
        'supports'      => array('title', 'thumbnail'),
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

    // Seed default sponsor tiers so they are always available when adding a sponsor.
    $default_sponsor_tiers = array(
        'platinum'        => 'Platinum Sponsor',
        'gold'            => 'Gold Sponsor',
        'silver'          => 'Silver Sponsor',
        'general'         => 'General Sponsor',
        'in-kind-partner' => 'In-Kind Partner',
    );
    foreach ($default_sponsor_tiers as $slug => $label) {
        if (!term_exists($slug, 'sponsor_tier')) {
            wp_insert_term($label, 'sponsor_tier', array('slug' => $slug));
        }
    }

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
        'supports'      => array('title'),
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
        'supports'      => array('title', 'thumbnail'),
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

    add_meta_box(
        'tedxku_faq_details',
        __('FAQ Answer & Order', 'tedxku'),
        'tedxku_render_faq_meta_box',
        'faq',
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
    $current_terms = wp_get_post_terms($post->ID, 'sponsor_tier', array('fields' => 'slugs'));
    $current_tier  = (!is_wp_error($current_terms) && !empty($current_terms)) ? $current_terms[0] : '';
    $tier_options  = get_terms(array(
        'taxonomy'   => 'sponsor_tier',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));

    echo '<p style="color:#666;margin-bottom:16px;">' . esc_html__('Upload the sponsor logo using the "Featured Image" panel on the right, and select the Sponsor Tier below.', 'tedxku') . '</p>';

    echo '<p style="margin-bottom:14px;">';
    echo '<label for="_tedxku_sponsor_tier_select" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html__('Sponsor Tier', 'tedxku') . '</label>';
    echo '<select id="_tedxku_sponsor_tier_select" name="_tedxku_sponsor_tier_select" style="width:100%;">';
    echo '<option value="">' . esc_html__('— Select Sponsor Tier —', 'tedxku') . '</option>';
    if (!is_wp_error($tier_options) && !empty($tier_options)) {
        foreach ($tier_options as $term) {
            echo '<option value="' . esc_attr($term->slug) . '" ' . selected($current_tier, $term->slug, false) . '>' . esc_html($term->name) . '</option>';
        }
    }
    echo '</select></p>';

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
    tedxku_meta_field('Official TEDx Event Page URL', '_tedxku_event_url', get_post_meta($post->ID, '_tedxku_event_url', true), 'url', 'https://www.ted.com/tedx/events/...');
    tedxku_meta_field('YouTube Playlist / Talk Video URL', '_tedxku_video_url', get_post_meta($post->ID, '_tedxku_video_url', true), 'url', 'https://www.youtube.com/...');
}

function tedxku_render_faq_meta_box(WP_Post $post): void {
    wp_nonce_field('tedxku_save_meta', 'tedxku_meta_nonce');
    echo '<p style="margin-bottom:14px;">';
    echo '<label for="tedxku_faq_answer" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html__('Answer *', 'tedxku') . '</label>';
    echo '<textarea id="tedxku_faq_answer" name="tedxku_faq_answer" rows="5" style="width:100%;" placeholder="Write the answer here...">' . esc_textarea($post->post_content) . '</textarea>';
    echo '</p>';

    echo '<p style="margin-bottom:14px;">';
    echo '<label for="tedxku_faq_order" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html__('Display Order (optional)', 'tedxku') . '</label>';
    echo '<input type="number" id="tedxku_faq_order" name="tedxku_faq_order" value="' . esc_attr((string) $post->menu_order) . '" style="width:120px;" />';
    echo '</p>';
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
        '_tedxku_event_url',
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

    if (isset($_POST['_tedxku_sponsor_tier_select'])) {
        $selected_tier = sanitize_title(wp_unslash($_POST['_tedxku_sponsor_tier_select']));
        if ($selected_tier !== '') {
            wp_set_object_terms($post_id, array($selected_tier), 'sponsor_tier', false);
        } else {
            wp_set_object_terms($post_id, array(), 'sponsor_tier', false);
        }
    }

    if (get_post_type($post_id) === 'faq' && (isset($_POST['tedxku_faq_answer']) || isset($_POST['tedxku_faq_order']))) {
        $update_data = array('ID' => $post_id);
        if (isset($_POST['tedxku_faq_answer'])) {
            $update_data['post_content'] = wp_kses_post(wp_unslash($_POST['tedxku_faq_answer']));
        }
        if (isset($_POST['tedxku_faq_order'])) {
            $update_data['menu_order'] = intval($_POST['tedxku_faq_order']);
        }
        remove_action('save_post', 'tedxku_save_meta_boxes');
        wp_update_post($update_data);
        add_action('save_post', 'tedxku_save_meta_boxes');
    }
}
add_action('save_post', 'tedxku_save_meta_boxes');

/**
 * Replace default "Add New Edition" submenu with the simple "Quick Add Previous Event" form.
 */
function tedxku_register_quick_add_edition_page(): void {
    remove_submenu_page('edit.php?post_type=event_edition', 'post-new.php?post_type=event_edition');
    add_submenu_page(
        'edit.php?post_type=event_edition',
        __('Quick Add Previous Event', 'tedxku'),
        __('Quick Add Previous Event', 'tedxku'),
        'edit_posts',
        'tedxku-quick-add-edition',
        'tedxku_render_quick_add_edition_page'
    );
}
add_action('admin_menu', 'tedxku_register_quick_add_edition_page', 99);

function tedxku_render_quick_add_edition_page(): void {
    if (!current_user_can('edit_posts')) {
        return;
    }

    $message = '';
    $error   = '';

    if (isset($_POST['tedxku_quick_add_submit'])) {
        if (!isset($_POST['tedxku_quick_add_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tedxku_quick_add_nonce'])), 'tedxku_quick_add_edition')) {
            $error = __('Security check failed. Please try again.', 'tedxku');
        } else {
            $title     = isset($_POST['event_title']) ? sanitize_text_field(wp_unslash($_POST['event_title'])) : '';
            $year      = isset($_POST['event_year']) ? sanitize_text_field(wp_unslash($_POST['event_year'])) : '';
            $event_url = isset($_POST['event_url']) ? esc_url_raw(wp_unslash($_POST['event_url'])) : '';
            $video_url = isset($_POST['video_url']) ? esc_url_raw(wp_unslash($_POST['video_url'])) : '';
            $theme     = isset($_POST['event_theme']) ? sanitize_text_field(wp_unslash($_POST['event_theme'])) : '';
            $date      = isset($_POST['event_date']) ? sanitize_text_field(wp_unslash($_POST['event_date'])) : '';
            $venue     = isset($_POST['event_venue']) ? sanitize_text_field(wp_unslash($_POST['event_venue'])) : '';

            if (empty($title) || empty($year)) {
                $error = __('Please enter both the Event Title and Year.', 'tedxku');
            } else {
                $post_id = wp_insert_post(array(
                    'post_type'   => 'event_edition',
                    'post_title'  => $title,
                    'post_status' => 'publish',
                ), true);

                if (is_wp_error($post_id)) {
                    $error = $post_id->get_error_message();
                } else {
                    update_post_meta($post_id, '_tedxku_edition_year', $year);
                    if ($event_url) {
                        update_post_meta($post_id, '_tedxku_event_url', $event_url);
                    }
                    if ($video_url) {
                        update_post_meta($post_id, '_tedxku_video_url', $video_url);
                    }
                    if ($theme) {
                        update_post_meta($post_id, '_tedxku_edition_theme', $theme);
                    }
                    if ($date) {
                        update_post_meta($post_id, '_tedxku_edition_date', $date);
                    }
                    if ($venue) {
                        update_post_meta($post_id, '_tedxku_edition_venue', $venue);
                    }
                    $edit_link = get_edit_post_link($post_id);
                    $message   = sprintf(
                        __('Event "%s" published and added to the Previous Events navbar! %s', 'tedxku'),
                        esc_html($title),
                        $edit_link ? '<a href="' . esc_url($edit_link) . '">' . esc_html__('Edit full details', 'tedxku') . '</a>' : ''
                    );
                }
            }
        }
    }
    ?>
    <div class="wrap" style="max-width:680px;">
        <h1><?php esc_html_e('Quick Add Previous Event', 'tedxku'); ?></h1>
        <p style="color:#555;"><?php esc_html_e('Fill out this simple form to publish a past event directly into the Previous Events navbar dropdown.', 'tedxku'); ?></p>

        <?php if ($message) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo wp_kses_post($message); ?></p></div>
        <?php endif; ?>
        <?php if ($error) : ?>
            <div class="notice notice-error is-dismissible"><p><?php echo esc_html($error); ?></p></div>
        <?php endif; ?>

        <form method="post" style="background:#fff;border:1px solid #ccd0d4;padding:20px 24px;margin-top:16px;">
            <?php wp_nonce_field('tedxku_quick_add_edition', 'tedxku_quick_add_nonce'); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="event_title"><?php esc_html_e('Event Title *', 'tedxku'); ?></label></th>
                    <td><input type="text" id="event_title" name="event_title" class="regular-text" style="width:100%;" placeholder="e.g. TEDxKathmandu University 2024" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="event_year"><?php esc_html_e('Year *', 'tedxku'); ?></label></th>
                    <td><input type="text" id="event_year" name="event_year" class="regular-text" style="width:100%;" placeholder="e.g. 2024" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="event_url"><?php esc_html_e('TEDx Event Page URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="event_url" name="event_url" class="regular-text" style="width:100%;" placeholder="https://www.ted.com/tedx/events/..."></td>
                </tr>
                <tr>
                    <th scope="row"><label for="video_url"><?php esc_html_e('YouTube Playlist / Video URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="video_url" name="video_url" class="regular-text" style="width:100%;" placeholder="https://www.youtube.com/playlist?list=..."></td>
                </tr>
                <tr>
                    <th scope="row"><label for="event_theme"><?php esc_html_e('Theme Title (optional)', 'tedxku'); ?></label></th>
                    <td><input type="text" id="event_theme" name="event_theme" class="regular-text" style="width:100%;" placeholder="e.g. Uncharted Horizons"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="event_date"><?php esc_html_e('Event Date (optional)', 'tedxku'); ?></label></th>
                    <td><input type="text" id="event_date" name="event_date" class="regular-text" style="width:100%;" placeholder="e.g. 12 February 2024"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="event_venue"><?php esc_html_e('Venue (optional)', 'tedxku'); ?></label></th>
                    <td><input type="text" id="event_venue" name="event_venue" class="regular-text" style="width:100%;" placeholder="e.g. CV Raman Auditorium, Dhulikhel"></td>
                </tr>
            </table>

            <p class="submit">
                <button type="submit" name="tedxku_quick_add_submit" class="button button-primary button-large"><?php esc_html_e('Publish Event', 'tedxku'); ?></button>
            </p>
        </form>
    </div>
    <?php
}

/**
 * Replace default "Add New FAQ" submenu with the simple "Quick Add FAQ" form.
 */
function tedxku_register_quick_add_faq_page(): void {
    remove_submenu_page('edit.php?post_type=faq', 'post-new.php?post_type=faq');
    add_submenu_page(
        'edit.php?post_type=faq',
        __('Quick Add FAQ', 'tedxku'),
        __('Quick Add FAQ', 'tedxku'),
        'edit_posts',
        'tedxku-quick-add-faq',
        'tedxku_render_quick_add_faq_page'
    );
}
add_action('admin_menu', 'tedxku_register_quick_add_faq_page', 99);

function tedxku_render_quick_add_faq_page(): void {
    if (!current_user_can('edit_posts')) {
        return;
    }

    $message = '';
    $error   = '';

    if (isset($_POST['tedxku_quick_add_faq_submit'])) {
        if (!isset($_POST['tedxku_quick_add_faq_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tedxku_quick_add_faq_nonce'])), 'tedxku_quick_add_faq')) {
            $error = __('Security check failed. Please try again.', 'tedxku');
        } else {
            $question = isset($_POST['faq_question']) ? sanitize_text_field(wp_unslash($_POST['faq_question'])) : '';
            $answer   = isset($_POST['faq_answer']) ? wp_kses_post(wp_unslash($_POST['faq_answer'])) : '';
            $order    = isset($_POST['faq_order']) ? intval($_POST['faq_order']) : 0;

            if (empty($question) || empty($answer)) {
                $error = __('Please enter both the Question and the Answer.', 'tedxku');
            } else {
                $post_id = wp_insert_post(array(
                    'post_type'    => 'faq',
                    'post_title'   => $question,
                    'post_content' => $answer,
                    'post_status'  => 'publish',
                    'menu_order'   => $order,
                ), true);

                if (is_wp_error($post_id)) {
                    $error = $post_id->get_error_message();
                } else {
                    $edit_link = get_edit_post_link($post_id);
                    $message   = sprintf(
                        __('FAQ "%s" published! %s', 'tedxku'),
                        esc_html($question),
                        $edit_link ? '<a href="' . esc_url($edit_link) . '">' . esc_html__('Edit', 'tedxku') . '</a>' : ''
                    );
                }
            }
        }
    }
    ?>
    <div class="wrap" style="max-width:680px;">
        <h1><?php esc_html_e('Quick Add FAQ', 'tedxku'); ?></h1>
        <p style="color:#555;"><?php esc_html_e('Enter a Question and Answer below to publish it straight to the FAQ section.', 'tedxku'); ?></p>

        <?php if ($message) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo wp_kses_post($message); ?></p></div>
        <?php endif; ?>
        <?php if ($error) : ?>
            <div class="notice notice-error is-dismissible"><p><?php echo esc_html($error); ?></p></div>
        <?php endif; ?>

        <form method="post" style="background:#fff;border:1px solid #ccd0d4;padding:20px 24px;margin-top:16px;">
            <?php wp_nonce_field('tedxku_quick_add_faq', 'tedxku_quick_add_faq_nonce'); ?>

            <p style="margin-bottom:16px;">
                <label for="faq_question" style="display:block;font-weight:600;margin-bottom:6px;"><?php esc_html_e('Question *', 'tedxku'); ?></label>
                <input type="text" id="faq_question" name="faq_question" style="width:100%;" placeholder="e.g. Where is the event held?" required>
            </p>

            <p style="margin-bottom:16px;">
                <label for="faq_answer" style="display:block;font-weight:600;margin-bottom:6px;"><?php esc_html_e('Answer *', 'tedxku'); ?></label>
                <textarea id="faq_answer" name="faq_answer" rows="5" style="width:100%;" placeholder="Write the answer here..." required></textarea>
            </p>

            <p style="margin-bottom:16px;">
                <label for="faq_order" style="display:block;font-weight:600;margin-bottom:6px;"><?php esc_html_e('Display Order (optional)', 'tedxku'); ?></label>
                <input type="number" id="faq_order" name="faq_order" value="0" style="width:120px;">
            </p>

            <p class="submit">
                <button type="submit" name="tedxku_quick_add_faq_submit" class="button button-primary button-large"><?php esc_html_e('Publish FAQ', 'tedxku'); ?></button>
            </p>
        </form>
    </div>
    <?php
}

/**
 * Replace default "Add New Speaker" submenu with the simple "Quick Add Speaker" form.
 */
function tedxku_register_quick_add_speaker_page(): void {
    remove_submenu_page('edit.php?post_type=speaker', 'post-new.php?post_type=speaker');
    add_submenu_page(
        'edit.php?post_type=speaker',
        __('Quick Add Speaker', 'tedxku'),
        __('Quick Add Speaker', 'tedxku'),
        'edit_posts',
        'tedxku-quick-add-speaker',
        'tedxku_render_quick_add_speaker_page'
    );
}
add_action('admin_menu', 'tedxku_register_quick_add_speaker_page', 99);

function tedxku_render_quick_add_speaker_page(): void {
    if (!current_user_can('edit_posts')) {
        return;
    }

    $message = '';
    $error   = '';

    if (isset($_POST['tedxku_quick_add_speaker_submit'])) {
        if (!isset($_POST['tedxku_quick_add_speaker_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tedxku_quick_add_speaker_nonce'])), 'tedxku_quick_add_speaker')) {
            $error = __('Security check failed. Please try again.', 'tedxku');
        } else {
            $name         = isset($_POST['speaker_name']) ? sanitize_text_field(wp_unslash($_POST['speaker_name'])) : '';
            $role         = isset($_POST['speaker_role']) ? sanitize_text_field(wp_unslash($_POST['speaker_role'])) : '';
            $org          = isset($_POST['speaker_org']) ? sanitize_text_field(wp_unslash($_POST['speaker_org'])) : '';
            $talk_title   = isset($_POST['talk_title']) ? sanitize_text_field(wp_unslash($_POST['talk_title'])) : '';
            $talk_summary = isset($_POST['talk_summary']) ? sanitize_textarea_field(wp_unslash($_POST['talk_summary'])) : '';
            $bio          = isset($_POST['speaker_bio']) ? wp_kses_post(wp_unslash($_POST['speaker_bio'])) : '';
            $video_url    = isset($_POST['video_url']) ? esc_url_raw(wp_unslash($_POST['video_url'])) : '';
            $linkedin     = isset($_POST['linkedin']) ? esc_url_raw(wp_unslash($_POST['linkedin'])) : '';
            $instagram    = isset($_POST['instagram']) ? esc_url_raw(wp_unslash($_POST['instagram'])) : '';
            $website      = isset($_POST['website']) ? esc_url_raw(wp_unslash($_POST['website'])) : '';

            if (empty($name)) {
                $error = __('Please enter the Speaker Name.', 'tedxku');
            } else {
                $post_id = wp_insert_post(array(
                    'post_type'    => 'speaker',
                    'post_title'   => $name,
                    'post_content' => $bio,
                    'post_status'  => 'publish',
                ), true);

                if (is_wp_error($post_id)) {
                    $error = $post_id->get_error_message();
                } else {
                    foreach (array(
                        '_tedxku_speaker_role' => $role,
                        '_tedxku_speaker_org'  => $org,
                        '_tedxku_talk_title'   => $talk_title,
                        '_tedxku_talk_summary' => $talk_summary,
                        '_tedxku_video_url'    => $video_url,
                        '_tedxku_linkedin'     => $linkedin,
                        '_tedxku_instagram'    => $instagram,
                        '_tedxku_website'      => $website,
                    ) as $key => $val) {
                        if ($val !== '') {
                            update_post_meta($post_id, $key, $val);
                        }
                    }

                    if (!empty($_FILES['speaker_photo']['name'])) {
                        require_once ABSPATH . 'wp-admin/includes/image.php';
                        require_once ABSPATH . 'wp-admin/includes/file.php';
                        require_once ABSPATH . 'wp-admin/includes/media.php';
                        $attach_id = media_handle_upload('speaker_photo', $post_id);
                        if (!is_wp_error($attach_id)) {
                            set_post_thumbnail($post_id, $attach_id);
                        }
                    }

                    $edit_link = get_edit_post_link($post_id);
                    $message   = sprintf(
                        __('Speaker "%s" published! %s', 'tedxku'),
                        esc_html($name),
                        $edit_link ? '<a href="' . esc_url($edit_link) . '">' . esc_html__('Edit full details', 'tedxku') . '</a>' : ''
                    );
                }
            }
        }
    }
    ?>
    <div class="wrap" style="max-width:700px;">
        <h1><?php esc_html_e('Quick Add Speaker', 'tedxku'); ?></h1>
        <p style="color:#555;"><?php esc_html_e('Add a speaker quickly with their photo and talk details.', 'tedxku'); ?></p>

        <?php if ($message) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo wp_kses_post($message); ?></p></div>
        <?php endif; ?>
        <?php if ($error) : ?>
            <div class="notice notice-error is-dismissible"><p><?php echo esc_html($error); ?></p></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" style="background:#fff;border:1px solid #ccd0d4;padding:20px 24px;margin-top:16px;">
            <?php wp_nonce_field('tedxku_quick_add_speaker', 'tedxku_quick_add_speaker_nonce'); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="speaker_name"><?php esc_html_e('Speaker Name *', 'tedxku'); ?></label></th>
                    <td><input type="text" id="speaker_name" name="speaker_name" class="regular-text" style="width:100%;" placeholder="e.g. Dr. Aayusha Sharma" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="speaker_photo"><?php esc_html_e('Speaker Photo', 'tedxku'); ?></label></th>
                    <td><input type="file" id="speaker_photo" name="speaker_photo" accept="image/*"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="speaker_role"><?php esc_html_e('Designation / Role', 'tedxku'); ?></label></th>
                    <td><input type="text" id="speaker_role" name="speaker_role" class="regular-text" style="width:100%;" placeholder="e.g. Neuroscientist & Author"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="speaker_org"><?php esc_html_e('Organization', 'tedxku'); ?></label></th>
                    <td><input type="text" id="speaker_org" name="speaker_org" class="regular-text" style="width:100%;" placeholder="e.g. Kathmandu University"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="talk_title"><?php esc_html_e('Talk Title', 'tedxku'); ?></label></th>
                    <td><input type="text" id="talk_title" name="talk_title" class="regular-text" style="width:100%;" placeholder="e.g. Seeing Through the Noise"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="talk_summary"><?php esc_html_e('Short Talk Summary', 'tedxku'); ?></label></th>
                    <td><textarea id="talk_summary" name="talk_summary" rows="3" style="width:100%;" placeholder="One or two sentences about the talk."></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="speaker_bio"><?php esc_html_e('Bio (optional)', 'tedxku'); ?></label></th>
                    <td><textarea id="speaker_bio" name="speaker_bio" rows="4" style="width:100%;" placeholder="Short speaker biography..."></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="video_url"><?php esc_html_e('YouTube Video URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="video_url" name="video_url" class="regular-text" style="width:100%;" placeholder="https://www.youtube.com/watch?v=..."></td>
                </tr>
                <tr>
                    <th scope="row"><label for="linkedin"><?php esc_html_e('LinkedIn URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="linkedin" name="linkedin" class="regular-text" style="width:100%;" placeholder="https://linkedin.com/in/..."></td>
                </tr>
                <tr>
                    <th scope="row"><label for="instagram"><?php esc_html_e('Instagram URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="instagram" name="instagram" class="regular-text" style="width:100%;" placeholder="https://instagram.com/..."></td>
                </tr>
                <tr>
                    <th scope="row"><label for="website"><?php esc_html_e('Website URL', 'tedxku'); ?></label></th>
                    <td><input type="url" id="website" name="website" class="regular-text" style="width:100%;" placeholder="https://..."></td>
                </tr>
            </table>

            <p class="submit">
                <button type="submit" name="tedxku_quick_add_speaker_submit" class="button button-primary button-large"><?php esc_html_e('Publish Speaker', 'tedxku'); ?></button>
            </p>
        </form>
    </div>
    <?php
}
