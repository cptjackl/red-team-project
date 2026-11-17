<?php

if (!defined('ABSPATH')) {
    exit;
}

function retro_restoration_setup(): void
{
    add_theme_support('menus');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'header_menu' => __('Header Menu', 'retro-restoration'),
        'footer_menu' => __('Footer Menu', 'retro-restoration'),
    ]);
}
add_action('after_setup_theme', 'retro_restoration_setup');

function retro_restoration_get_archive_title(): string
{
    $title = wp_strip_all_tags((string) get_the_archive_title());
    $title = preg_replace('/^(Category|Tag|Author|Archives|Day|Month|Year|Product category|Product tag):\s*/i', '', $title);

    return trim((string) $title);
}

function retro_restoration_enqueue_assets(): void
{
    $style_path = get_stylesheet_directory() . '/style.css';
    $style_ver  = file_exists($style_path) ? (string) filemtime($style_path) : wp_get_theme()->get('Version');

    wp_enqueue_style(
        'retro-restoration-style',
        get_stylesheet_uri(),
        [],
        $style_ver
    );
}
add_action('wp_enqueue_scripts', 'retro_restoration_enqueue_assets');

function retro_restoration_disable_woocommerce_sidebar(): void
{
    if (is_admin()) {
        return;
    }

    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
}
add_action('wp', 'retro_restoration_disable_woocommerce_sidebar');

function retro_restoration_comment_card(WP_Comment $comment, array $args, int $depth): void
{
    $GLOBALS['comment'] = $comment;

    get_template_part('template-parts/comments/comment-card', null, [
        'comment'        => $comment,
        'args'           => $args,
        'depth'          => $depth,
        'comment_number' => 0,
    ]);
}
