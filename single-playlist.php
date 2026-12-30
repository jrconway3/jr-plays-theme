<?php
/**
 * Single playlist route wrapper.
 *
 * @package JRThemeFoundation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$context = array();
if ( class_exists( '\\Timber\\Timber' ) ) {
	$context['post']     = \Timber\Timber::get_post();
	$context['playlist'] = $context['post'] ? apply_filters( 'jr_playlist_page', array(), $context['post']->ID ) : array();
}

jr_theme_foundation_render_template( 'single-playlist.twig', $context );
