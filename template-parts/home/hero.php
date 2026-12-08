<?php
/**
 * Homepage hero.
 *
 * Content comes from the customizer; the background image uses the custom
 * header image or a featured image of the front page.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_eyebrow  = fc_get_option( 'hero_eyebrow', 'Program Pelatihan' );
$fc_heading  = fc_get_option( 'hero_heading', 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional' );
$fc_image    = get_header_image();
$fc_front_id = (int) get_option( 'page_on_front' );

if ( ! $fc_image && $fc_front_id && has_post_thumbnail( $fc_front_id ) ) {
	$fc_image = get_the_post_thumbnail_url( $fc_front_id, 'fc-hero' );
}
?>

<section class="relative isolate overflow-hidden bg-navy" aria-labelledby="fc-hero-heading">
	<?php if ( $fc_image ) : ?>
		<img
			class="absolute inset-0 -z-10 h-full w-full object-cover"
			src="<?php echo esc_url( $fc_image ); ?>"
			alt=""
			aria-hidden="true"
			loading="eager"
			fetchpriority="high"
			decoding="async"
		/>
	<?php endif; ?>

	<div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy/95 via-navy/70 to-navy/10" aria-hidden="true"></div>

	<div class="container-page flex min-h-[26rem] items-end pb-14 pt-28 sm:min-h-[30rem] lg:min-h-[34rem] lg:pb-20 lg:pt-36">
		<div class="max-w-2xl">
			<?php if ( $fc_eyebrow ) : ?>
				<p class="text-sm font-medium text-white/90"><?php echo esc_html( $fc_eyebrow ); ?></p>
			<?php endif; ?>

			<h1 id="fc-hero-heading" class="mt-3 border-l-4 border-primary-light pl-4 text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">
				<?php echo esc_html( $fc_heading ); ?>
			</h1>
		</div>
	</div>
</section>
