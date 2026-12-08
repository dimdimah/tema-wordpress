<?php
/**
 * Single page template.
 *
 * @package FreshConsultant
 */

get_header();
?>

<div class="container-page py-16 lg:py-20">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'mx-auto max-w-3xl' ); ?>>
			<header class="mb-8">
				<h1 class="text-3xl font-bold leading-tight text-ink lg:text-4xl"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mb-8 overflow-hidden rounded-2xl">
					<?php the_post_thumbnail( 'large', array( 'class' => 'h-auto w-full object-cover' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
