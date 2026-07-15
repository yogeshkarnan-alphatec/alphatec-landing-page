<?php
/**
 * Header: opening document, fixed nav.
 *
 * @package alphatec
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">Skip to content</a>

<nav id="nav" aria-label="Primary">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="ALPHATEC home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else :
				$logo_uri = get_stylesheet_directory_uri() . '/assets/img/';
			?>
				<img class="brand__logo brand__logo--light" src="<?php echo esc_url( $logo_uri . 'logo-alphatec.png' ); ?>" alt="" width="3100" height="375" decoding="async">
				<img class="brand__logo brand__logo--dark" src="<?php echo esc_url( $logo_uri . 'logo-alphatec-dark.png' ); ?>" alt="" width="3100" height="375" decoding="async">
			<?php endif; ?>
		</a>

		<div class="navlinks">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => 'div',
					'container_class'=> 'navlinks-inner',
					'menu_class'     => 'navmenu',
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
			} else {
				alphatec_default_menu();
			}
			?>
			<button class="theme-toggle" id="tt" aria-label="Toggle light / dark theme" type="button">&#9680;</button>
			<?php alphatec_btn( 'Request Demo', '#demo', 'primary' ); ?>
		</div>
	</div>
</nav>

<main id="main">
