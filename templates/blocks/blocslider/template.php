<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('blocslider_uptitle');
$title   = get_field('blocslider_title');
$text    = get_field('blocslider_text');
$picture = get_field('blocslider_picture');
$list    = get_field('blocslider_list');

?>

<section class="cbo-blocslider" data-blocslider>
	<?php if ( $picture ) : ?>
		<div class="blocslider-picture cbo-picture-cover">
			<img
				src="<?php echo esc_url( $picture['sizes']['medium'] ?? $picture['url'] ); ?>"
				<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'medium' ) ) : ?>
				srcset="<?php echo esc_attr( $srcset ); ?>"
				sizes="(min-width: 1024px) 55vw, 100vw"
				<?php endif; ?>
				alt=""
				width="<?php echo esc_attr( $picture['width'] ); ?>"
				height="<?php echo esc_attr( $picture['height'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		</div>
	<?php endif; ?>

	<div class="blocslider-inner cbo-container container--nomargin container--padding">
		<div class="blocslider-head">
			<?php if ( $uptitle ) : ?>
				<div class="blocslider-uptitle cbo-uptitle uptitle--white slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<div class="blocslider-title cbo-title-2" data-word-anim>
					<?php echo cbo_title_html( $title ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<p class="blocslider-text slide-up">
					<?php echo nl2br( esc_html( $text ) ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $list ) : ?>
			<?php if ( count( $list ) > 1 ) : ?>
				<div class="blocslider-nav slide-up">
					<button class="nav-arrow arrow--prev" type="button" data-prev aria-label="Profil précédent">
						<i class="icon icon--arrow-next" aria-hidden="true"></i>
					</button>
					<div class="nav-dots" role="tablist" aria-label="Choisir un profil">
						<?php foreach ( $list as $index => $item ) : ?>
							<button class="dots-el" type="button" role="tab" data-dot="<?php echo esc_attr( $index ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Profil %d : %s', $index + 1, $item['title'] ) ); ?>" aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
						<?php endforeach; ?>
					</div>
					<button class="nav-arrow arrow--next" type="button" data-next aria-label="Profil suivant">
						<i class="icon icon--arrow-next" aria-hidden="true"></i>
					</button>
				</div>
			<?php endif; ?>

			<ul class="blocslider-list" data-track>
				<?php foreach ( $list as $index => $item ) :
					$link = $item['link'];
				?>
					<li class="list-el<?php echo $link ? ' el--link' : ''; ?> slide-up">
						<span class="el-number">
							<?php echo esc_html( str_pad( $index + 1, 2, '0', STR_PAD_LEFT ) ); ?>
						</span>

						<?php if ( $item['title'] ) : ?>
							<h3 class="el-title">
								<?php echo esc_html( $item['title'] ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $item['subtitle'] ) : ?>
							<p class="el-subtitle">
								<?php echo esc_html( $item['subtitle'] ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $item['text'] ) : ?>
							<p class="el-text">
								<?php echo esc_html( $item['text'] ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $link ) : ?>
							<a class="el-link cbo-link" href="<?php echo esc_url( $link['url'] ); ?>">
								<?php echo esc_html( $link['title'] ?: 'En savoir plus sur le profil' ); ?>
								<i class="icon icon--arrow-next" aria-hidden="true"></i>
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>