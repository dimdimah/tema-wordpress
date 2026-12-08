<?php
/**
 * Section tabs for the single pelatihan page.
 *
 * Links scroll to the matching section and highlight the active one via JS.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = get_the_ID();

$fc_tabs = array(
	'overview'   => __( 'Overview', 'fresh-consultant' ),
	'kurikulum'  => __( 'Kurikulum', 'fresh-consultant' ),
	'persyaratan' => __( 'Persyaratan', 'fresh-consultant' ),
	'fasilitas'  => __( 'Fasilitas', 'fresh-consultant' ),
	'method'     => __( 'Training Method', 'fresh-consultant' ),
	'jadwal'     => __( 'Jadwal', 'fresh-consultant' ),
);
?>
<nav class="sticky top-16 z-30 -mx-4 overflow-x-auto border-b border-line bg-white/95 px-4 backdrop-blur lg:top-20" aria-label="<?php esc_attr_e( 'Bagian pelatihan', 'fresh-consultant' ); ?>">
	<ul class="flex min-w-max gap-6 text-sm font-medium" data-fc-tabs>
		<?php foreach ( $fc_tabs as $fc_key => $fc_label ) : ?>
			<li>
				<a
					class="fc-tab block border-b-2 border-transparent py-3 text-muted transition hover:text-primary"
					href="<?php echo esc_url( '#' . $fc_key ); ?>"
					data-fc-tab="<?php echo esc_attr( $fc_key ); ?>"
				>
					<?php echo esc_html( $fc_label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
