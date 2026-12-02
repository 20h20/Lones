<?php
defined( 'ABSPATH' ) || exit;

$baseline = get_field('footer_baseline', 'option');
$locations = get_nav_menu_locations();

?>

	</main>

	<footer class="cbo-footer" role="contentinfo">
		<div class="footer-inner cbo-container container--nomargin container--padding">
			<div class="footer-brand">
				<a class="footer-logo" href="<?php echo esc_url( home_url('/') ); ?>" rel="home" aria-label="Revenir à l'accueil">
					<img
						src="<?php echo esc_url( get_template_directory_uri() ); ?>/library/images/logo-footer.webp"
						alt="<?php echo esc_attr( get_bloginfo('name') ); ?>"
						width="170" height="170"
						loading="lazy"
						decoding="async"
					>
				</a>
				<p class="footer-baseline">
					<?php echo esc_html( $baseline ); ?>
				</p>
			</div>

			<div class="footer-navigation">
				<?php foreach ( array( 'footer-1', 'footer-2', 'footer-3' ) as $location ) :
					if ( empty( $locations[ $location ] ) ) continue;
					$menu = wp_get_nav_menu_object( $locations[ $location ] );
					if ( ! $menu ) continue;
				?>
					<nav class="footer-col" aria-label="<?php echo esc_attr( $menu->name ); ?>">
						<div class="col-title">
							<?php echo esc_html( $menu->name ); ?>
						</div>

						<?php wp_nav_menu( array(
							'container'	=> 'div',
							'container_class'	=> 'col-content',
							'container_id'	=> 'col-' . $location,
							'menu_class'	=> 'col-list',
							'theme_location'	=> $location,
							'fallback_cb'	=> false,
							'depth'	=> 1,
						)); ?>
					</nav>
				<?php endforeach; ?>
			</div>

			<div class="footer-legal">
				<?php wp_nav_menu( array(
					'container'	=> false,
					'menu_class'	=> 'legal-list',
					'theme_location'	=> 'footer-annexe',
					'fallback_cb'	=> false,
					'depth'		=> 1,
				)); ?>
				<p class="legal-copyright">© <?php echo esc_html( get_bloginfo('name') . ' ' . date('Y') ); ?></p>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>