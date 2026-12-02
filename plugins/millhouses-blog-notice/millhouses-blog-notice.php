<?php
/**
 * Plugin Name: Millhouses Blog Notice
 * Description: Shows a short "Written in [month year]" note at the top of blog posts older than two years, so readers know rules and rates may have changed. Post content is never edited; deactivate the plugin to remove every note.
 * Version:     1.0.0
 * Author:      Seven Creative
 * License:     GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/** Posts published more than this many months ago get the note. */
const MILLHOUSES_BLOG_NOTICE_MONTHS = 24;

/**
 * Prepend the note to the post content block on single blog posts.
 * Uses the block render, so excerpts, feeds and the REST API are unaffected.
 */
add_filter(
	'render_block_core/post-content',
	function ( $html, $block ) {
		if ( ! is_singular( 'post' ) ) {
			return $html;
		}

		$post_id = get_the_ID();
		if ( ! $post_id || get_post_type( $post_id ) !== 'post' ) {
			return $html;
		}

		$published = get_post_datetime( $post_id, 'date' );
		if ( ! $published ) {
			return $html;
		}

		$cutoff = ( new DateTimeImmutable( 'now', wp_timezone() ) )->modify( '-' . MILLHOUSES_BLOG_NOTICE_MONTHS . ' months' );
		if ( $published > $cutoff ) {
			return $html;
		}

		$written = wp_date( 'F Y', $published->getTimestamp() );
		$contact = esc_url( home_url( '/contact-us/' ) );

		$note = sprintf(
			'<div class="mh-dated-notice" role="note"><p><strong>Written in %1$s.</strong> Tax rules and rates may have changed since then, so this article may not reflect the current position. Check <a href="https://www.gov.uk/">GOV.UK</a> or <a href="%2$s">speak to us</a> before acting on it.</p></div>',
			esc_html( $written ),
			$contact
		);

		return $note . $html;
	},
	10,
	2
);

/** Styling, using the theme's own colour and spacing presets. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_singular( 'post' ) ) {
			return;
		}
		wp_register_style( 'millhouses-blog-notice', false, array(), '1.0.0' );
		wp_enqueue_style( 'millhouses-blog-notice' );
		wp_add_inline_style(
			'millhouses-blog-notice',
			'.mh-dated-notice{background:var(--wp--preset--color--mist,#eef4fa);border-left:4px solid var(--wp--preset--color--primary,#016CB4);border-radius:8px;padding:var(--wp--preset--spacing--20,0.75rem) var(--wp--preset--spacing--30,1rem);margin-block:0 var(--wp--preset--spacing--40,1.5rem);max-width:var(--wp--style--global--content-size,760px);margin-inline:auto}'
			. '.mh-dated-notice p{margin:0;font-size:var(--wp--preset--font-size--small,0.95rem)}'
		);
	}
);
