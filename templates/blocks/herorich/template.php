<?php
defined( 'ABSPATH' ) || exit;

$title   = $args['title']   ?? get_field('herorich_title');
$text    = $args['text']    ?? ( get_field('herorich_content') ?: get_field('herorich_text') );
$button  = $args['button']  ?? get_field('herorich_button');
$button2 = $args['button2'] ?? get_field('herorich_button2');
$picture = $args['picture'] ?? get_field('herorich_picture');
$video   = ( get_field('herorich_media') === 'video' ) ? get_field('herorich_video') : null;
$uptitle = $args['uptitle'] ?? '';
$meta    = array_filter( $args['meta'] ?? array(), function( $item ) { return ! empty( $item['label'] ); } );
$has_breadcrumb = ! is_front_page();

$classes = array( 'cbo-herorich' );
if ( $has_breadcrumb ) $classes[] = 'herorich--breadcrumb';

?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $video ) : ?>
		<div class="herorich-picture cbo-picture-cover">
			<video src="<?php echo esc_url( $video['url'] ); ?>" autoplay muted loop playsinline aria-hidden="true"></video>
		</div>
	<?php elseif ( $picture ) : ?>
		<div class="herorich-picture cbo-picture-cover">
			<img
				src="<?php echo esc_url( $picture['sizes']['xlarge'] ?? $picture['url'] ); ?>"
				<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'xlarge' ) ) : ?>
				srcset="<?php echo esc_attr( $srcset ); ?>"
				sizes="100vw"
				<?php endif; ?>
				alt=""
				width="<?php echo esc_attr( $picture['width'] ); ?>"
				height="<?php echo esc_attr( $picture['height'] ); ?>"
				decoding="async"
				loading="eager"
				fetchpriority="high"
			>
		</div>
	<?php endif; ?>

	<div class="herorich-inner cbo-container container--nomargin">
		<div class="herorich-content">
			<?php if ( $has_breadcrumb ) : ?>
				<div class="herorich-breadcrumb slide-up">
					<?php get_part('breadcrumb/template'); ?>
				</div>
			<?php endif; ?>

			<?php if ( $uptitle ) : ?>
				<div class="herorich-uptitle cbo-uptitle uptitle--white slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h1 class="herorich-title cbo-title-1" data-word-anim>
					<?php echo cbo_title_html( $title ); ?>
				</h1>
			<?php endif; ?>

			<?php if ( $meta ) : ?>
				<ul class="herorich-meta slide-up">
					<?php foreach ( $meta as $item ) : ?>
						<li class="meta-el <?php echo esc_attr( $item['class'] ?? '' ); ?>">
							<?php if ( ! empty( $item['icon'] ) ) : ?>
								<i class="icon icon--<?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></i>
							<?php endif; ?>
							<?php if ( ! empty( $item['sr'] ) ) : ?>
								<span class="sr-only"><?php echo esc_html( $item['sr'] ); ?></span>
							<?php endif; ?>
							<?php echo esc_html( $item['label'] ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $button || $button2 ) : ?>
				<div class="herorich-buttons">
					<?php if ( $button ) get_part('button/template', array(
						'url'    => $button['url'],
						'label'  => $button['title'],
						'target' => $button['target'] ?: '_self',
						'class'  => 'cbo-button button--white slide-up',
					)); ?>

					<?php if ( $button2 ) get_part('button/template', array(
						'url'    => $button2['url'],
						'label'  => $button2['title'],
						'target' => $button2['target'] ?: '_self',
						'class'  => 'cbo-button button--white button--outline slide-up',
					)); ?>
				</div>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<div class="herorich-text cbo-cms cbo-chapo slide-up">
					<?php echo wp_kses_post( $text ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php get_part('wave/template', array( 'class' => 'herorich-wave wave--1' )); ?>
		<?php get_part('wave/template', array( 'class' => 'herorich-wave wave--2' )); ?>
		<?php get_part('wave/template', array( 'class' => 'herorich-wave wave--3' )); ?>
		<?php get_part('wave/template', array( 'class' => 'herorich-wave wave--4' )); ?>
	</div>

	<?php get_part('wave/template', array( 'class' => 'herorich-wave wave--lilac' )); ?>
</section>