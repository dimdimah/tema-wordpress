<?php
/**
 * Site header.
 *
 * @package FreshConsultant
 */

/**
 * Templates that render a dark hero can opt into the transparent header by
 * setting $GLOBALS['fc_header_overlay'] = true before calling get_header().
 */
$fc_is_overlay = ! empty( $GLOBALS['fc_header_overlay'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $fc_is_overlay ? 'has-overlay-header' : '' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>

<header class="site-header <?php echo $fc_is_overlay ? 'site-header--overlay absolute inset-x-0 top-0 z-40' : 'site-header--solid sticky top-0 z-40'; ?>" role="banner">
	<div class="container-page flex h-16 items-center justify-between gap-4 lg:h-20">

		<div class="site-branding flex shrink-0 items-center">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title flex flex-col leading-none" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="text-lg font-extrabold uppercase tracking-[0.18em] <?php echo $fc_is_overlay ? 'text-white' : 'text-navy'; ?>">
						<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
					</span>
					<?php
					$fc_description = get_bloginfo( 'description', 'display' );
					if ( $fc_description ) :
						?>
						<span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.28em] <?php echo $fc_is_overlay ? 'text-white/70' : 'text-primary'; ?>">
							<?php echo esc_html( $fc_description ); ?>
						</span>
					<?php endif; ?>
				</a>
			<?php endif; ?>
		</div>

		<nav class="site-nav hidden lg:block" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list flex items-center gap-7 text-sm font-medium',
					'depth'          => 2,
					'fallback_cb'    => 'fc_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="flex items-center gap-2 sm:gap-3">
			<button
				type="button"
				class="site-nav__search flex h-9 w-9 items-center justify-center rounded-full border <?php echo $fc_is_overlay ? 'border-white/40 text-white hover:bg-white/10' : 'border-line text-navy hover:border-primary hover:text-primary'; ?> transition"
				data-fc-search-toggle
				aria-expanded="false"
				aria-controls="fc-search-panel"
			>
				<span class="screen-reader-text"><?php esc_html_e( 'Buka pencarian', 'fresh-consultant' ); ?></span>
				<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
					<circle cx="11" cy="11" r="7"></circle>
					<path d="m20 20-3.5-3.5" stroke-linecap="round"></path>
				</svg>
			</button>

			<a href="<?php echo esc_url( fc_contact_url() ); ?>" class="hidden rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark sm:inline-flex">
				<?php echo esc_html( fc_get_option( 'cta_label', __( 'Hubungi Kami', 'fresh-consultant' ) ) ); ?>
			</a>

			<button
				type="button"
				class="site-nav__toggle flex h-9 w-9 items-center justify-center rounded-full border lg:hidden <?php echo $fc_is_overlay ? 'border-white/40 text-white' : 'border-line text-navy'; ?>"
				data-fc-nav-toggle
				aria-expanded="false"
				aria-controls="fc-mobile-nav"
			>
				<span class="screen-reader-text"><?php esc_html_e( 'Buka menu', 'fresh-consultant' ); ?></span>
				<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
					<path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"></path>
				</svg>
			</button>
		</div>
	</div>

	<div id="fc-search-panel" class="hidden border-t border-line bg-white" data-fc-search-panel>
		<div class="container-page py-4">
			<?php get_search_form(); ?>
		</div>
	</div>

	<div id="fc-mobile-nav" class="hidden border-t border-line bg-white lg:hidden" data-fc-mobile-nav>
		<div class="container-page py-4">
			<nav aria-label="<?php esc_attr_e( 'Menu mobile', 'fresh-consultant' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__list-mobile flex flex-col gap-1 text-sm font-medium',
						'depth'          => 2,
						'fallback_cb'    => 'fc_menu_fallback',
					)
				);
				?>
			</nav>
			<a href="<?php echo esc_url( fc_contact_url() ); ?>" class="mt-4 inline-flex w-full items-center justify-center rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white">
				<?php echo esc_html( fc_get_option( 'cta_label', __( 'Hubungi Kami', 'fresh-consultant' ) ) ); ?>
			</a>
		</div>
	</div>
</header>

<main id="main-content" class="site-main">
