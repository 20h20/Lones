<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('cta_uptitle');
$title   = get_field('cta_title');
$content = get_field('cta_content');
$button  = get_field('cta_button');
$color  = get_field('cta_color');

?>

<section class="cbo-cta cta--<?php echo esc_attr( $color ); ?>">
	<div class="cta-inner cbo-container">
		<?php get_part('wave/template', array( 'class' => 'cta-accent' )); ?>

		<div class="cta-box slide-up">
			<?php get_part('wave/template', array( 'class' => 'cta-bigwave' )); ?>

			<?php if ( $uptitle ) : ?>
				<div class="cta-uptitle cbo-uptitle uptitle--white slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<div class="cta-content">
				<?php if ( $title ) : ?>
					<div class="content-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</div>
				<?php endif; ?>

				<div class="content-text">
					<?php if ( $content ) : ?>
						<div class="cbo-cms slide-up">
							<?php echo wp_kses_post( wpautop( $content ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $button ) : ?>
						<?php get_part('button/template', [
							'url'    => $button['url'],
							'label'  => $button['title'],
							'target' => $button['target'] ?: '_self',
							'class'  => 'cbo-button button--white cta-button slide-up',
						]); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>