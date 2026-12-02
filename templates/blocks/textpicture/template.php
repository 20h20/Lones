<?php

defined( 'ABSPATH' ) || exit;
$uptitle	= get_field('textpicture_uptitle');
$title		= get_field('textpicture_title');
$contentuptitle	= get_field('textpicture_uptitlecontent');
$content	= get_field('textpicture_content');
$picture	= get_field('textpicture_picture');
$picturepos	= get_field('textpicture_picturepos') === 'right' ? 'right' : 'left';
$color		= get_field('textpicture_color') === 'blue' ? 'blue' : 'transparent';
$numbers	= get_field('textpicture_numbers');

?>

<section class="cbo-textpicture textpicture--<?php echo esc_attr( $picturepos ); ?> textpicture--<?php echo esc_attr( $color ); ?>">
	<div class="textpicture-inner cbo-container<?php echo $color === 'blue' ? ' container--nomargin container--padding' : ''; ?>">
		<?php if ( $uptitle || $title ) : ?>
			<div class="textpicture-head">
				<?php if ( $uptitle ) : ?>
					<div class="head-uptitle slide-up cbo-uptitle<?php echo $color === 'blue' ? ' uptitle--white' : ''; ?>">
						<?php echo esc_html( $uptitle ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<div class="head-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="textpicture-wrap">
			<?php if ($picture) : ?>
				<div class="textpicture-picture slide-up">
					<div class="picture-inner cbo-picture-cover">
						<img
							src="<?php echo esc_url( $picture['sizes']['medium'] ?? $picture['url'] ); ?>"
							<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'medium' ) ) : ?>
							srcset="<?php echo esc_attr( $srcset ); ?>"
							sizes="(min-width: 1024px) 33vw, calc(100vw - 2rem)"
							<?php endif; ?>
							alt="<?php echo esc_attr( $picture['alt'] ); ?>"
							loading="lazy"
							decoding="async"
							width="<?php echo esc_attr( $picture['width'] ); ?>"
							height="<?php echo esc_attr( $picture['height'] ); ?>"
						>
					</div>
					<?php get_part('wave/template', array( 'class' => 'textpicture-wave' )); ?>
				</div>
			<?php endif; ?>

			<?php if ( $content || $numbers ) : ?>
				<div class="textpicture-content">
					<?php if ( $contentuptitle ) : ?>
						<div class="content-uptitle slide-up cbo-uptitle<?php echo $color === 'blue' ? ' uptitle--white' : ''; ?>">
							<?php echo esc_html( $contentuptitle ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $content ) : ?>
						<div class="content-text cbo-cms slide-up">
							<?php echo wp_kses_post( $content ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $numbers ) : ?>
						<ul class="content-numbers">
							<?php foreach ( $numbers as $item ) : ?>
								<li class="numbers-el">
									<div class="el-number slide-up">
										<?php echo esc_html( $item['number'] ); ?>
									</div>

									<?php if ( $item['label'] ) : ?>
										<div class="el-label slide-up">
											<?php echo esc_html( $item['label'] ); ?>
										</div>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>