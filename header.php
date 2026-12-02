<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes" />

		<?php $theme_uri = esc_url(get_template_directory_uri()); ?>
		<link rel="preload" href="<?php echo $theme_uri; ?>/library/fonts/RedHatDisplay-Regular.woff2" as="font" type="font/woff2" crossorigin="anonymous">
		<link rel="preload" href="<?php echo $theme_uri; ?>/library/fonts/RedHatDisplay-Light.woff2" as="font" type="font/woff2" crossorigin="anonymous">
		<link rel="apple-touch-icon" sizes="180x180" href="<?php echo $theme_uri; ?>/library/images/fav/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="<?php echo $theme_uri; ?>/library/images/fav/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo $theme_uri; ?>/library/images/fav/favicon-16x16.png">
		<?php wp_head(); ?>

		<?php
			$header_button  = function_exists('get_field') ? get_field('header_button', 'option') : null;
			$header_tagline = function_exists('get_field') ? get_field('header_tagline', 'option') : '';
			$upheader_text  = function_exists('get_field') ? trim( (string) get_field('upheader_text', 'option') ) : '';
			$upheader_link  = function_exists('get_field') ? get_field('upheader_link', 'option') : null;
		?>
	</head>

	<body <?php body_class( $upheader_text ? 'cbo-main has-upheader' : 'cbo-main' ); ?>>

		<a class="skip-link" href="#main-content">
			Aller au contenu principal
		</a>

		<?php get_template_part( 'templates/parts/upheader/template', null, array( 'text' => $upheader_text, 'link' => $upheader_link ) ); ?>

		<header class="cbo-header">
			<div class="header-inner cbo-container container--nomargin">
				<div class="header-content">
					<a
						class="header-logo"
						aria-label="<?php echo esc_attr( get_bloginfo('name') . ' — Accueil' ); ?>"
						href="<?php echo esc_url( home_url('/') ); ?>"
					>
						<img
							decoding="async"
							src="<?php echo $theme_uri; ?>/library/images/logo-header.webp"
							alt="<?php echo esc_attr( get_bloginfo('name') . ', gestion immobilière. Votre bien, notre métier' ); ?>"
							width="199"
							height="199"
							fetchpriority="high"
						>
					</a>

					<nav class="cbo-nav" id="cbo-nav" aria-label="Navigation principale" data-lenis-prevent>
						<?php wp_nav_menu(array(
							'container'      => false,
							'menu_class'     => 'nav-list',
							'theme_location' => 'main-nav',
							'menu_id'        => 'menu-principal',
							'fallback_cb'    => false,
						)); ?>

						<?php if ( $header_button ) : ?>
							<a class="cbo-button button--white nav-button" href="<?php echo esc_url( $header_button['url'] ); ?>"<?php echo $header_button['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php echo esc_html( $header_button['title'] ); ?>
							</a>
						<?php endif; ?>
					</nav>

					<?php if ( $header_button ) : ?>
						<a class="cbo-button button--outline-light header-button" href="<?php echo esc_url( $header_button['url'] ); ?>"<?php echo $header_button['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo esc_html( $header_button['title'] ); ?>
						</a>
					<?php endif; ?>

					<button type="button" class="burger-menu" aria-controls="cbo-nav" aria-expanded="false">
						<span class="burger-lines" aria-hidden="true"></span>
						<span class="burger-label">Menu</span>
					</button>
				</div>

				<p class="header-tagline">
					<?php echo esc_html( $header_tagline ); ?>
				</p>
			</div>
		</header>

		<div class="mega-backdrop" aria-hidden="true"></div>

		<main id="main-content" class="cbo-page">