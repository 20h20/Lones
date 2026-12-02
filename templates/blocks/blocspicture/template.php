<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('blocspicture_uptitle');
$title   = get_field('blocspicture_title');
$text    = get_field('blocspicture_text');
$list    = get_field('blocspicture_list');

?>

<section class="cbo-blocspicture">
	<?php get_part('wave/template', array( 'class' => 'blocspicture-wave' )); ?>

	<div class="blocspicture-inner cbo-container container--nomargin container--padding">
		<div class="blocspicture-head">
			<?php if ( $uptitle ) : ?>
				<div class="blocspicture-uptitle cbo-uptitle uptitle--pink slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<div class="blocspicture-title cbo-title-2 title--pink" data-word-anim>
					<?php echo cbo_title_html( $title ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<p class="blocspicture-text slide-up">
					<?php echo nl2br( esc_html( $text ) ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $list ) : ?>
			<ul class="blocspicture-list">
				<?php
					foreach ( $list as $index => $item ) :
					$picture = $item['picture'];
					$link    = $item['link'];
				?>
					<li class="list-el">
						<div class="el-inner<?php echo $link ? ' inner--link' : ''; ?>">
							<?php if ( $picture ) : ?>
								<div class="el-picture cbo-picture-cover">
									<img
										src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
										<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
										srcset="<?php echo esc_attr( $srcset ); ?>"
										sizes="(min-width: 1024px) 25vw, 90vw"
										<?php endif; ?>
										alt="<?php echo esc_attr( $picture['alt'] ); ?>"
										width="<?php echo esc_attr( $picture['width'] ); ?>"
										height="<?php echo esc_attr( $picture['height'] ); ?>"
										loading="lazy"
										decoding="async"
									>
								</div>
							<?php endif; ?>

							<div class="el-content">
								<div class="content-head">
									<span class="el-number slide-up">
										<?php echo esc_html( str_pad( $index + 1, 2, '0', STR_PAD_LEFT ) ); ?>
									</span>

									<?php if ( $item['title'] ) : ?>
										<h3 class="el-title cbo-title-3 slide-up">
											<?php echo esc_html( $item['title'] ); ?>
										</h3>
									<?php endif; ?>

									<?php if ( $item['text'] ) : ?>
										<p class="el-text cbo-cms cms--pink slide-up">
											<?php echo esc_html( $item['text'] ); ?>
										</p>
									<?php endif; ?>
								</div>

								<?php if ( $link ) : ?>
									<a class="el-link cbo-link link--pink" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $link['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
										<?php echo esc_html( $link['title'] ?: 'Découvrir l’offre' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>