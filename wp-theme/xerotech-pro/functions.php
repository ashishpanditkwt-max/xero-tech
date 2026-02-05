<?php
/**
 * Theme functions for XeroTech Pro Parallax.
 *
 * @package xerotech-pro
 */

if (!defined('ABSPATH')) {
    exit;
}

function xerotech_pro_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'xerotech_pro_setup');

function xerotech_pro_assets(): void
{
    wp_enqueue_style(
        'xerotech-pro-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'xerotech-pro-style',
        get_stylesheet_uri(),
        ['xerotech-pro-fonts'],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'xerotech-pro-main',
        get_template_directory_uri() . '/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'xerotech_pro_assets');

function xerotech_pro_frontpage_meta(): void
{
    if (!is_front_page()) {
        return;
    }

    $description = 'Digital marketing agency offering SEO, local SEO, Google Ads, Meta Ads, social media, and conversion-focused growth services.';
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:title" content="XeroTech Digital Marketing Services">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
}
add_action('wp_head', 'xerotech_pro_frontpage_meta', 5);
