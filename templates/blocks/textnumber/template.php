<?php
defined( 'ABSPATH' ) || exit;

$number  = get_field('textnumber_number');
$label   = get_field('textnumber_label');
$uptitle = get_field('textnumber_uptitle');
$title   = get_field('textnumber_title');
$text    = get_field('textnumber_text');
$picture    = get_field('textnumber_picture');

?>

<section class="cbo-textnumber">
	<div class="textnumber-inner cbo-container container--nomargin container--padding">
		<?php if ( $number || $label ) : ?>
			<p class="textnumber-number">
				<?php if ( $number ) : ?>
					<span class="number-value slide-up">
						<?php echo esc_html( $number ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $label ) : ?>
					<span class="number-label cbo-title-3 slide-up">
						<?php echo esc_html( $label ); ?>
					</span>
				<?php endif; ?>
			</p>
		<?php endif; ?>

		<div class="textnumber-content">
			<?php if ( $uptitle ) : ?>
				<div class="content-uptitle cbo-uptitle slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<div class="content-title cbo-title-2"  data-word-anim>
					<?php echo cbo_title_html( $title ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<p class="content-text cbo-cms slide-up">
					<?php echo nl2br( esc_html( $text ) ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>

	<div class="textnumber-shape cbo-picture-cover">
		<?php if ( $picture ) : ?>
			<img
				src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
				<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
				srcset="<?php echo esc_attr( $srcset ); ?>"
				sizes="(min-width: 1280px) 400px, 205px"
				<?php endif; ?>
				alt="<?php echo esc_attr( $picture['alt'] ); ?>"
				width="<?php echo esc_attr( $picture['width'] ); ?>"
				height="<?php echo esc_attr( $picture['height'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		<?php endif; ?>
	</div>
</section>
