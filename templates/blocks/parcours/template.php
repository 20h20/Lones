<?php
defined( 'ABSPATH' ) || exit;

$label     = get_field('parcours_label') ?: 'Parcours';
$list      = get_field('parcours_list');
$main      = get_field('parcours_picture_main');
$secondary = get_field('parcours_picture_secondary');

if ( ! function_exists('cbo_parcours_picture') ) {
	function cbo_parcours_picture( $picture, $class ) {
		if ( ! $picture ) return;
		?>
		<div class="<?php echo esc_attr( $class ); ?>">
			<img
				src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
				<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
				srcset="<?php echo esc_attr( $srcset ); ?>"
				sizes="(min-width: 1024px) 28vw, 60vw"
				<?php endif; ?>
				alt="<?php echo esc_attr( $picture['alt'] ); ?>"
				width="<?php echo esc_attr( $picture['width'] ); ?>"
				height="<?php echo esc_attr( $picture['height'] ); ?>"
				loading="lazy"
				decoding="async"
			>
			<?php if ( strpos( $class, 'secondary' ) !== false ) get_part('wave/template', array( 'class' => 'parcours-wave' )); ?>
		</div>
		<?php
	}
}

?>

<section class="cbo-parcours">
	<div class="parcours-inner cbo-container">
		<?php if ( $list ) : ?>
			<ul class="parcours-list">
				<?php foreach ( $list as $index => $item ) :
					$link = $item['link'];
					if ( empty( $item['title'] ) ) continue;
				?>
					<li class="list-el slide-up">
						<div class="el-text">
							<span class="el-label cbo-title-4">
								<?php echo esc_html( $label . ' ' . str_pad( $index + 1, 2, '0', STR_PAD_LEFT ) ); ?>
							</span>
							<?php if ( $link ) : ?>
								<a class="el-title cbo-title-3 slide-up" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $link['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo esc_html( $item['title'] ); ?>
								</a>
							<?php else : ?>
								<span class="el-title cbo-title-3 slide-up">
									<?php echo esc_html( $item['title'] ); ?>
								</span>
							<?php endif; ?>
						</div>
						<?php if ( $link ) : ?>
							<i class="el-arrow icon icon--arrow-next slide-up" aria-hidden="true"></i>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $main || $secondary ) : ?>
			<div class="parcours-pictures" aria-hidden="true">
				<?php cbo_parcours_picture( $main, 'pictures-main cbo-picture-cover' ); ?>
				<?php cbo_parcours_picture( $secondary, 'pictures-secondary cbo-picture-cover' ); ?>
				<svg class="pictures-roof" viewBox="0 0 205 125" focusable="false"><path d="M102.5 0 205 62l-37 63-65.5-40L37 125 0 62z"/></svg>
			</div>
		<?php endif; ?>
	</div>
</section>