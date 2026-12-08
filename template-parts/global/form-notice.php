<?php
/**
 * Registration notice shown after a no-JS redirect.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_notice = fc_get_notice();

if ( ! $fc_notice ) {
	return;
}

$fc_is_success = 'success' === $fc_notice['type'];
?>
<div
	class="container-page pt-6"
	data-fc-notice
	role="<?php echo $fc_is_success ? 'status' : 'alert'; ?>"
>
	<div class="<?php echo $fc_is_success ? 'fc-notice fc-notice--success' : 'fc-notice fc-notice--error'; ?>">
		<span><?php echo esc_html( $fc_notice['message'] ); ?></span>
	</div>

	<?php if ( ! empty( $fc_notice['errors'] ) ) : ?>
		<ul class="mt-2 flex flex-col gap-1 pl-5 text-sm text-danger">
			<?php foreach ( $fc_notice['errors'] as $fc_error ) : ?>
				<li><?php echo esc_html( $fc_error ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
