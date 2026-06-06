<?php

function elevate_move_jquery_to_footer()
{
    if (is_admin()) {
        return;
    }

    wp_deregister_script('jquery');
    wp_register_script(
        'jquery',
        includes_url('/js/jquery/jquery.js'),
        array(),
        null,
        true
    );
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'elevate_move_jquery_to_footer', 1);

function elevate_enqueue_theme_assets()
{
    $css_file = get_template_directory() . '/css/style.css';
    $js_file  = get_template_directory() . '/js/all.js';

    wp_enqueue_style(
        'screen',
        get_template_directory_uri() . '/css/style.css',
        array(),
        file_exists($css_file) ? filemtime($css_file) : null
    );

    wp_enqueue_script(
        'elevate-app',
        get_template_directory_uri() . '/js/all.js',
        array('jquery'),
        file_exists($js_file) ? filemtime($js_file) : null,
        true
    );

    $event_data = array(
        'nonce'   => wp_create_nonce('wp_rest'),
        'postId'  => get_the_ID(),
        'isAdmin' => current_user_can('edit_others_posts'),
        'restUrl' => esc_url_raw(rest_url('custom/v1/')),
    );

    wp_add_inline_script(
        'elevate-app',
        'window.eventData = ' . wp_json_encode($event_data) . ';',
        'before'
    );
}
add_action('wp_enqueue_scripts', 'elevate_enqueue_theme_assets', 20);
