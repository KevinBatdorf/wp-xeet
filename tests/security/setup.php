<?php
require '/wordpress/wp-load.php';

update_user_meta(1, 'wp_persisted_preferences', [
	'core/edit-post' => ['welcomeGuide' => false],
	'core' => ['enableChoosePatternModal' => false],
	'_modified' => gmdate('c'),
]);

$contributor = wp_insert_user(['user_login' => 'contributor', 'user_pass' => wp_generate_password(), 'role' => 'contributor']);

// Saving as the Contributor turns kses on, as it is for their own saves.
function xeet_test_contributor_post($id, $text, $after_attributes = '')
{
	global $contributor;
	$tweet = json_decode(file_get_contents(__DIR__ . '/tweet.json'), true);
	$tweet['entities'][0]['text'] = $text;
	$attributes = substr(serialize_block_attributes(['xeetId' => '20', 'xeetData' => $tweet]), 0, -1) . $after_attributes;
	wp_set_current_user($contributor);
	wp_insert_post(wp_slash([
		'import_id' => $id,
		'post_title' => "Contributor tweet $id",
		'post_content' => "<!-- wp:kevinbatdorf/xeet-wp $attributes -->\n<div></div>\n<!-- /wp:kevinbatdorf/xeet-wp -->",
		'post_status' => 'pending',
		'post_author' => $contributor,
	]));
	wp_set_current_user(1);
}

// The stray tag after the attributes is only stripped once kses has already filtered block attributes.
xeet_test_contributor_post(9001, '<img src=x onerror=window.top.__xeetXss=1>', ',"x":"a>b"} <x>');
xeet_test_contributor_post(9002, 'just setting up my twttr &amp; more', '}');
