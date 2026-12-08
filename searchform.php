<?php
/**
 * Search form.
 *
 * @package FreshConsultant
 */

$fc_search_id = 'fc-search-' . wp_unique_id();
?>
<form role="search" method="get" class="flex w-full items-center gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $fc_search_id ); ?>">
		<?php esc_html_e( 'Cari:', 'fresh-consultant' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $fc_search_id ); ?>"
		class="h-11 w-full rounded-full border border-line bg-white px-5 text-sm text-ink outline-none placeholder:text-muted focus:border-primary"
		placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="h-11 shrink-0 rounded-full bg-primary px-6 text-sm font-semibold text-white transition hover:bg-primary-dark">
		<?php esc_html_e( 'Cari', 'fresh-consultant' ); ?>
	</button>
</form>
