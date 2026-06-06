<?php

if (! function_exists('keri_setup')) {
    function keri_setup()
    {
        add_theme_support('post-thumbnails');
        add_image_size('xs', 375, 9999);
        add_image_size('sm', 544, 9999);
        add_image_size('md', 768, 9999);
        add_image_size('lg', 992, 9999);
        add_image_size('xl', 1200, 9999);
        add_image_size('xxl', 1600, 9999);

        register_nav_menus(array(
            'primary' => __('Primary', 'keri'),
            'footer'  => __('Footer', 'keri'),
            'legal'   => __('Legal', 'keri'),
        ));

        require_once get_template_directory() . '/tailwind_navwalker.php';

        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
        ));
    }
}
add_action('after_setup_theme', 'keri_setup');

add_post_type_support('page', 'excerpt');

function elevate_remove_wp_block_library_css()
{
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
}
add_action('wp_enqueue_scripts', 'elevate_remove_wp_block_library_css');

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');

function elevate_login_stylesheet()
{
    wp_enqueue_style(
        'custom-login',
        get_template_directory_uri() . '/css/style-login.css',
        array(),
        filemtime(get_template_directory() . '/css/style-login.css')
    );
}
add_action('login_enqueue_scripts', 'elevate_login_stylesheet');

function wpse_allowedtags()
{
    return '<script>,<style>,<br>,<em>,<i>,<ul>,<ol>,<li>,<a>,<p>,<img>,<video>,<audio>';
}

function elevate_add_slug_body_class($classes)
{
    global $post;

    if (isset($post)) {
        $classes[] = $post->post_type . '-' . $post->post_name;
    }

    return $classes;
}
add_filter('body_class', 'elevate_add_slug_body_class');

function elevate_add_no_js_body_class($classes)
{
    $classes[] = 'no-js';
    return $classes;
}
add_filter('body_class', 'elevate_add_no_js_body_class');
