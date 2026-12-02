<?php
defined( 'ABSPATH' ) || exit;

$uptitle  = get_field('pointlist_uptitle');
$title    = get_field('pointlist_title');
$list     = get_field('pointlist_list');
$pictures = array(
	'top'  => get_field('pointlist_picture_top'),
	'side' => get_field('pointlist_picture_side'),
);

?>

<section class="cbo-pointlist">
	<?php foreach ( $pictures as $position => $picture ) :
		if ( ! $picture ) continue;
	?>
		<div class="cbo-picture-cover pointlist-picture picture--<?php echo esc_attr( $position ); ?>" data-parallax-speed="<?php echo $position === 'top' ? '0.08' : '0.16'; ?>">
			<img
				src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
				<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
				srcset="<?php echo esc_attr( $srcset ); ?>"
				sizes="(min-width: 1024px) 30vw, 60vw"
				<?php endif; ?>
				alt="<?php echo esc_attr( $picture['alt'] ); ?>"
				width="<?php echo esc_attr( $picture['width'] ); ?>"
				height="<?php echo esc_attr( $picture['height'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		</div>
	<?php endforeach; ?>

	<div class="pointlist-inner cbo-container">
		<?php if ( $uptitle ) : ?>
			<div class="pointlist-uptitle cbo-uptitle slide-up">
				<?php echo esc_html( $uptitle ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<div class="pointlist-title cbo-title-2" data-word-anim>
				<?php echo cbo_title_html( $title ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $list ) : ?>
			<ul class="pointlist-list">
				<?php foreach ( $list as $item ) :
					if ( empty( $item['text'] ) ) continue;
				?>
					<li class="list-el slide-up">
						<i class="icon icon--arrow-next" aria-hidden="true"></i><?php echo esc_html( $item['text'] ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>