<?php
/**
 * Pelatihan date range formatting used by the single page meta bar.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Format a stored Y-m-d date.
 *
 * @param string $date  Y-m-d date.
 * @param string $style "full" for "2 September 2026", "short" for day number.
 * @return string
 */
function fc_format_date_parts( $date, $style = 'full' ) {
	$timestamp = strtotime( $date );

	if ( ! $timestamp ) {
		return '';
	}

	$day   = (int) date_i18n( 'j', $timestamp );
	$month = date_i18n( 'F', $timestamp );
	$year  = date_i18n( 'Y', $timestamp );

	if ( 'short' === $style ) {
		return (string) $day;
	}

	return trim( $day . ' ' . $month . ' ' . $year );
}

/**
 * Date range for a pelatihan: "2 - 4 September 2026" when both dates exist.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_pelatihan_date_range( $post_id ) {
	$start = fc_pelatihan_meta( $post_id, 'tanggal_mulai' );
	$end   = fc_pelatihan_meta( $post_id, 'tanggal_selesai' );

	if ( $start && $end ) {
		$start_ts = strtotime( $start );
		$end_ts   = strtotime( $end );

		if ( $start_ts && $end_ts ) {
			$same_month = date_i18n( 'Y-m', $start_ts ) === date_i18n( 'Y-m', $end_ts );

			if ( $start_ts === $end_ts ) {
				return fc_format_date_parts( $start );
			}

			if ( $same_month ) {
				return sprintf(
					'%1$s - %2$s %3$s %4$s',
					date_i18n( 'j', $start_ts ),
					date_i18n( 'j', $end_ts ),
					date_i18n( 'F', $end_ts ),
					date_i18n( 'Y', $end_ts )
				);
			}

			return fc_format_date_parts( $start ) . ' - ' . fc_format_date_parts( $end );
		}
	}

	if ( $start ) {
		return fc_format_date_parts( $start );
	}

	return fc_pelatihan_date( $post_id );
}
