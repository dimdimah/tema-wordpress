<?php
/**
 * Single pelatihan template.
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$fc_post_id = get_the_ID();
	?>
	<div class="container-page py-10 lg:py-14">
		<article <?php post_class( 'grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-10' ); ?>>
			<div class="min-w-0">
				<?php get_template_part( 'template-parts/pelatihan/hero' ); ?>

				<?php get_template_part( 'template-parts/pelatihan/meta-bar' ); ?>

				<div class="mt-8">
					<?php get_template_part( 'template-parts/pelatihan/tabs' ); ?>
				</div>

				<?php get_template_part( 'template-parts/pelatihan/overview' ); ?>
			</div>

			<aside id="fc-daftar" class="scroll-mt-32 lg:sticky lg:top-24 lg:self-start" aria-label="<?php esc_attr_e( 'Formulir pendaftaran', 'fresh-consultant' ); ?>">
				<?php
				get_template_part(
					'template-parts/pelatihan/sidebar-form',
					null,
					array(
						'title'  => __( 'Daftar Pelatihan', 'fresh-consultant' ),
						'preset' => get_the_title( $fc_post_id ),
					)
				);
				?>
			</aside>
		</article>
	</div>

	<?php get_template_part( 'template-parts/pelatihan/related' ); ?>
	<?php
endwhile;

get_footer();
