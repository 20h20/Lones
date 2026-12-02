<?php
defined( 'ABSPATH' ) || exit;

$variant  = get_field('damier_variant');
$variant  = in_array( $variant, array( 'white', 'blue' ), true ) ? $variant : 'white';
$position = get_field('damier_picture_position') === 'right' ? 'right' : 'left';
$picture  = get_field('damier_picture');
$uptitle  = get_field('damier_uptitle');
$title    = get_field('damier_title');
$text     = get_field('damier_text');
$button   = get_field('damier_button');
$button2  = get_field('damier_button2');
$is_blue  = $variant === 'blue';

?>

<section class="cbo-damier damier--<?php echo esc_attr( $variant ); ?> picture--<?php echo esc_attr( $position ); ?>">
	<div class="damier-picture cbo-picture-cover">
		<?php if ( $picture ) : ?>
			<div class="damier-frame cbo-picture-cover">
				<img
					src="<?php echo esc_url( $picture['sizes']['medium'] ?? $picture['url'] ); ?>"
					<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'medium' ) ) : ?>
					srcset="<?php echo esc_attr( $srcset ); ?>"
					sizes="(min-width: 1024px) 50vw, 100vw"
					<?php endif; ?>
					alt="<?php echo esc_attr( $picture['alt'] ); ?>"
					width="<?php echo esc_attr( $picture['width'] ); ?>"
					height="<?php echo esc_attr( $picture['height'] ); ?>"
					loading="lazy"
					decoding="async"
				>
			</div>
		<?php endif; ?>
		<?php get_part('wave/template', array( 'class' => 'damier-wave' )); ?>
	</div>

	<div class="damier-content cbo-container container--nomargin">
		<?php if ( $uptitle ) : ?>
			<div class="damier-uptitle slide-up cbo-uptitle<?php echo $is_blue ? ' uptitle--light' : ''; ?>">
				<?php echo esc_html( $uptitle ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<div class="damier-title cbo-title-2" data-word-anim>
				<?php echo cbo_title_html( $title ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $text ) : ?>
			<div class="damier-text cbo-cms slide-up">
				<?php echo wp_kses_post( $text ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $button || $button2 ) : ?>
			<div class="damier-buttons">
				<?php if ( $button ) get_part('button/template', array(
					'url'    => $button['url'],
					'label'  => $button['title'],
					'target' => $button['target'] ?: '_self',
					'class'  => $is_blue ? 'cbo-button button--pink slide-up' : 'cbo-button',
				)); ?>

				<?php if ( $button2 ) get_part('button/template', array(
					'url'    => $button2['url'],
					'label'  => $button2['title'],
					'target' => $button2['target'] ?: '_self',
					'class'  => $is_blue ? 'cbo-button button--pink button--outline slide-up' : 'cbo-button button--outline',
				)); ?>
			</div>
		<?php endif; ?>
	</div>
</section>