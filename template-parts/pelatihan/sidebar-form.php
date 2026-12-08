<?php
/**
 * Registration form.
 *
 * Reused by the single pelatihan sidebar and the standalone registration page.
 *
 * @package FreshConsultant
 *
 * @var array $args {
 *     @type string $variant   "sidebar" or "page".
 *     @type string $title     Form heading; empty hides it.
 *     @type string $preset    Pre-filled training title.
 *     @type bool   $compact   Hide optional fields.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_variant = isset( $args['variant'] ) ? $args['variant'] : 'sidebar';
$fc_title   = isset( $args['title'] ) ? $args['title'] : '';
$fc_preset  = isset( $args['preset'] ) ? $args['preset'] : '';
$fc_compact = ! empty( $args['compact'] );
$fc_fields  = fc_registration_fields();
$fc_notice  = fc_get_notice();
$fc_submit  = isset( $args['submit_label'] ) ? $args['submit_label'] : __( 'Daftar Pelatihan Sekarang', 'fresh-consultant' );
$fc_errors  = ( $fc_notice && ! empty( $fc_notice['errors'] ) ) ? $fc_notice['errors'] : array();
$fc_values  = array(
	'judul_pelatihan' => $fc_preset,
);
$fc_source  = get_permalink() ? get_permalink() : home_url( '/' );

if ( 'page' === $fc_variant ) {
	unset( $fc_fields['pesan'] );
}

if ( $fc_compact ) {
	unset( $fc_fields['jumlah_peserta'], $fc_fields['pesan'] );
}
?>
<div class="<?php echo 'page' === $fc_variant ? '' : 'rounded-2xl border border-line bg-white p-5 shadow-sm'; ?>" data-fc-form-wrapper>
	<?php if ( $fc_title ) : ?>
		<h2 class="text-lg font-bold text-ink"><?php echo esc_html( $fc_title ); ?></h2>
	<?php endif; ?>

	<?php if ( $fc_notice && 'sidebar' === $fc_variant ) : ?>
		<div class="mt-4 <?php echo 'success' === $fc_notice['type'] ? 'fc-notice fc-notice--success' : 'fc-notice fc-notice--error'; ?>" role="status">
			<?php echo esc_html( $fc_notice['message'] ); ?>
		</div>
	<?php endif; ?>

	<form
		class="mt-4 flex flex-col gap-4"
		data-fc-registration
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		method="post"
		novalidate
	>
		<input type="hidden" name="action" value="fc_register" />
		<input type="hidden" name="fc_source" value="<?php echo esc_url( $fc_source ); ?>" />
		<?php wp_nonce_field( 'fc_register_training', 'fc_registration_nonce' ); ?>

		<div class="hidden" aria-hidden="true">
			<label for="fc-website-<?php echo esc_attr( $fc_variant ); ?>"><?php esc_html_e( 'Jangan diisi', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc-website-<?php echo esc_attr( $fc_variant ); ?>" name="fc_website" tabindex="-1" autocomplete="off" />
		</div>

		<?php foreach ( $fc_fields as $fc_key => $fc_field ) : ?>
			<?php
			$fc_id      = 'fc-' . $fc_key . '-' . $fc_variant;
			$fc_value   = isset( $fc_values[ $fc_key ] ) ? $fc_values[ $fc_key ] : '';
			$fc_invalid = isset( $fc_errors[ $fc_key ] );
			$fc_attr    = $fc_invalid ? ' aria-invalid="true" aria-describedby="' . esc_attr( $fc_id . '-error' ) . '"' : '';

			$fc_placeholder_textarea = sprintf(
				/* translators: %s: field label. */
				__( 'Isi %s', 'fresh-consultant' ),
				strtolower( $fc_field['label'] )
			);
			$fc_placeholder_input = sprintf(
				/* translators: %s: field label. */
				__( 'Masukan %s', 'fresh-consultant' ),
				strtolower( $fc_field['label'] )
			);
			?>
			<div>
				<label class="fc-label" for="<?php echo esc_attr( $fc_id ); ?>">
					<?php echo esc_html( $fc_field['label'] ); ?>
					<?php if ( $fc_field['required'] ) : ?>
						<span class="fc-required" aria-hidden="true">*</span>
					<?php endif; ?>
				</label>

				<?php if ( 'textarea' === $fc_field['type'] ) : ?>
					<textarea
						class="fc-textarea"
						id="<?php echo esc_attr( $fc_id ); ?>"
						name="<?php echo esc_attr( $fc_key ); ?>"
						rows="3"
						placeholder="<?php echo esc_attr( $fc_placeholder_textarea ); ?>"
						<?php echo $fc_field['required'] ? 'required' : ''; ?>
						<?php echo $fc_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string. ?>
					><?php echo esc_textarea( $fc_value ); ?></textarea>
				<?php else : ?>
					<input
						type="<?php echo esc_attr( $fc_field['type'] ); ?>"
						class="fc-input"
						id="<?php echo esc_attr( $fc_id ); ?>"
						name="<?php echo esc_attr( $fc_key ); ?>"
						value="<?php echo esc_attr( $fc_value ); ?>"
						placeholder="<?php echo esc_attr( 'number' === $fc_field['type'] ? __( 'Contoh: 10 Peserta', 'fresh-consultant' ) : $fc_placeholder_input ); ?>"
						<?php echo $fc_field['required'] ? 'required' : ''; ?>
						<?php echo 'number' === $fc_field['type'] ? 'min="1" max="500" inputmode="numeric"' : ''; ?>
						<?php echo $fc_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string. ?>
					/>
				<?php endif; ?>

				<?php if ( $fc_invalid ) : ?>
					<span class="fc-error" id="<?php echo esc_attr( $fc_id . '-error' ); ?>"><?php echo esc_html( $fc_errors[ $fc_key ] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<p class="hidden text-sm text-danger" data-fc-form-message role="alert"></p>

		<button type="submit" class="fc-btn w-full" data-fc-submit>
			<?php echo esc_html( $fc_submit ); ?>
		</button>
	</form>
</div>
