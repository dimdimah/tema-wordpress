<?php
/**
 * Inline SVG icon set.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a static inline SVG icon.
 *
 * The set is fixed, so no user input reaches the markup.
 *
 * @param string $name  Icon key.
 * @param string $class Extra CSS classes for the svg element.
 * @return string SVG markup, or an empty string for unknown icons.
 */
function fc_icon( $name, $class = 'h-4 w-4' ) {
	$icons = array(
		// Filled brand marks.
		'linkedin'  => array(
			'fill'  => true,
			'paths' => '<path d="M6.94 6.5a1.94 1.94 0 1 1-3.88 0 1.94 1.94 0 0 1 3.88 0ZM3.5 9.5h3.5V21H3.5V9.5Zm6 0H13v1.57h.05c.49-.9 1.7-1.85 3.5-1.85 3.74 0 4.43 2.4 4.43 5.52V21h-3.5v-5.53c0-1.32-.03-3.02-1.87-3.02-1.87 0-2.16 1.43-2.16 2.92V21H9.5V9.5Z"/>',
		),
		'instagram' => array(
			'fill'  => true,
			'paths' => '<path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.8 3.8 0 0 1-1.38-.9 3.8 3.8 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41C8.42 2.17 8.8 2.16 12 2.16Zm0 5.68a4.16 4.16 0 1 0 0 8.32 4.16 4.16 0 0 0 0-8.32Zm0 6.86a2.7 2.7 0 1 1 0-5.4 2.7 2.7 0 0 1 0 5.4Zm5.3-7.02a.97.97 0 1 1-1.94 0 .97.97 0 0 1 1.94 0Z"/>',
		),
		'facebook'  => array(
			'fill'  => true,
			'paths' => '<path d="M14 9h3V6h-3c-2.21 0-4 1.79-4 4v2H8v3h2v7h3v-7h3l1-3h-4v-2c0-.55.45-1 1-1Z"/>',
		),
		'youtube'   => array(
			'fill'  => true,
			'paths' => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.84.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.76 1.77C5.75 19 12 19 12 19s6.25 0 7.84-.43a2.5 2.5 0 0 0 1.76-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15V9l5.2 3L10 15Z"/>',
		),
		'tiktok'    => array(
			'fill'  => true,
			'paths' => '<path d="M16.5 2h-3v12.2a2.6 2.6 0 1 1-2.2-2.57v-3.1A5.75 5.75 0 1 0 16.5 14V8.36a6.9 6.9 0 0 0 4 1.27v-3a3.9 3.9 0 0 1-2.62-1.06A3.86 3.86 0 0 1 16.5 2Z"/>',
		),
		// Stroke icons.
		'calendar'  => array(
			'fill'  => false,
			'paths' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		),
		'clock'     => array(
			'fill'  => false,
			'paths' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		),
		'pin'       => array(
			'fill'  => false,
			'paths' => '<path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		),
		'check'     => array(
			'fill'  => false,
			'paths' => '<path d="m5 13 4 4L19 7"/>',
		),
		'chevron'   => array(
			'fill'  => false,
			'paths' => '<path d="m6 9 6 6 6-6"/>',
		),
		'arrow'     => array(
			'fill'  => false,
			'paths' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		),
		'search'    => array(
			'fill'  => false,
			'paths' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		),
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$icon = $icons[ $name ];

	if ( $icon['fill'] ) {
		$attrs = 'fill="currentColor"';
	} else {
		$attrs = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
	}

	return '<svg class="' . esc_attr( 'fc-icon ' . $class ) . '" viewBox="0 0 24 24" ' . $attrs . ' aria-hidden="true" focusable="false">' . $icon['paths'] . '</svg>';
}
