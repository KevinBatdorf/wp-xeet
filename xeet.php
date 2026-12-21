<?php
/**
 * Plugin Name:       Static Xeets for Twitter
 * Description:       Embed a Tweet/Xeet without an iframe
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.7
 * Author:            Kevin Batdorf
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       xeet-wp
 *
 * @package           kevinbatdorf
 */

defined('ABSPATH') or die;

add_action('init', function () {
    register_block_type(__DIR__ . '/build');
    wp_set_script_translations('kevinbatdorf/xeet-wp', 'xeet-wp');
	wp_add_inline_style('kevinbatdorf-xeet-wp-style', file_get_contents(__DIR__ . '/build/xeet.css'));
});

// Without this, block markup that kses repairs by stripping a tag keeps script in tweet data.
add_filter('content_save_pre', function ($content) {
    if (!has_filter('content_save_pre', 'wp_filter_post_kses')) return $content;
    if (strpos($content, 'wp:kevinbatdorf/xeet-wp') === false) return $content;
    return addslashes(filter_block_content(stripslashes($content), 'post'));
}, 11);
