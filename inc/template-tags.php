<?php
/**
 * Template tags shared across templates.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Archive URL for the pelatihan post type, if it is registered.
 *
 * @return string
 */
function fc_pelatihan_archive_url() {
	if ( ! post_type_exists( 'pelatihan' ) ) {
		return '';
	}

	$url = get_post_type_archive_link( 'pelatihan' );

	return $url ? $url : '';
}

/**
 * Print a thumbnail for a pelatihan card, with a neutral placeholder when the
 * post has no featured image.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 */
function fc_pelatihan_thumbnail( $post_id = 0, $size = 'fc-card' ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'class' => 'h-full w-full object-cover',
				'alt'   => the_title_attribute(
					array(
						'echo' => false,
						'post' => $post_id,
					)
				),
			)
		);
		return;
	}

	echo '<span class="flex h-full w-full items-center justify-center bg-band text-primary" aria-hidden="true">';
	echo fc_icon( 'search', 'h-8 w-8' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG.
	echo '</span>';
}

/**
 * Render pagination for archive-style loops.
 */
function fc_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Sebelumnya', 'fresh-consultant' ),
			'next_text'          => esc_html__( 'Berikutnya', 'fresh-consultant' ),
			'screen_reader_text' => esc_html__( 'Navigasi halaman', 'fresh-consultant' ),
			'class'              => 'fc-pagination',
		)
	);
}
