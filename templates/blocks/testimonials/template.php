<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('testimonials_uptitle');
$title   = get_field('testimonials_title');
$list    = get_field('testimonials_list') ?: array();
$total   = count( $list );

if ( ! $list ) return;

?>

<section class="cbo-testimonials" data-testimonials aria-roledescription="carrousel">
	<div class="testimonials-inner cbo-container container--nomargin container--padding">
		<div class="testimonials-head">
			<div class="head-text">
				<?php if ( $uptitle ) : ?>
					<div class="testimonials-uptitle cbo-uptitle slide-up">
						<?php echo esc_html( $uptitle ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<div class="testimonials-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $total > 1 ) : ?>
				<div class="testimonials-nav">
					<p class="nav-count cbo-title-3">
						<b data-current>01</b> / <?php echo esc_html( str_pad( $total, 2, '0', STR_PAD_LEFT ) ); ?>
					</p>
					<button class="nav-arrow arrow--prev" type="button" data-prev aria-label="Témoignage précédent">
						<i class="icon icon--arrow-next"></i>
					</button>
					<button class="nav-arrow arrow--next" type="button" data-next aria-label="Témoignage suivant">
						<i class="icon icon--arrow-next"></i>
					</button>
				</div>
			<?php endif; ?>
		</div>

		<div class="testimonials-stage">
			<?php foreach ( $list as $index => $item ) :
				$picture = $item['picture'];
			?>
				<figure class="testimonials-slide<?php echo $index === 0 ? ' is-active' : ''; ?>" aria-roledescription="diapositive" aria-label="<?php echo esc_attr( sprintf( '%d sur %d', $index + 1, $total ) ); ?>"<?php echo $index ? ' inert' : ''; ?>>
					<div class="slide-picture">
						<?php if ( $picture ) : ?>
							<div class="picture-frame cbo-picture-cover slide-up">
								<img
									src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
									<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
									srcset="<?php echo esc_attr( $srcset ); ?>"
									sizes="(min-width: 1024px) 33vw, 90vw"
									<?php endif; ?>
									alt=""
									width="<?php echo esc_attr( $picture['width'] ); ?>"
									height="<?php echo esc_attr( $picture['height'] ); ?>"
									loading="lazy"
									decoding="async"
								>
							</div>
						<?php endif; ?>
						<?php get_part('wave/template', array( 'class' => 'slide-wave' )); ?>
					</div>

					<div class="slide-content">
						<span class="slide-mark slide-up" aria-hidden="true">«</span>

						<?php if ( $item['headline'] ) : ?>
							<p class="slide-headline slide-up">
								<?php echo esc_html( $item['headline'] ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $item['quote'] ) : ?>
							<blockquote class="slide-quote slide-up">
								<?php echo nl2br( esc_html( $item['quote'] ) ); ?>
							</blockquote>
						<?php endif; ?>

						<?php if ( $item['name'] || $item['role'] ) : ?>
							<figcaption class="slide-author slide-up">
								<?php if ( $item['name'] ) : ?>
									<b><?php echo esc_html( $item['name'] ); ?>,</b>
								<?php endif; ?>
								<?php echo esc_html( $item['role'] ); ?>
							</figcaption>
						<?php endif; ?>
					</div>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
