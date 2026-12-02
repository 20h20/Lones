<?php
defined( 'ABSPATH' ) || exit;

$uptitle  = get_field('pointlist_uptitle');
$title    = get_field('pointlist_title');
$text     = get_field('pointlist_text');
$list     = array_filter( (array) ( get_field('pointlist_list') ?: array() ), function( $item ) { return ! empty( $item['text'] ); } );
$button   = get_field('pointlist_button');
$has_answers    = (bool) array_filter( array_column( $list, 'answer' ) );
$problems_title = trim( (string) get_field('pointlist_problems_title') );
$answers_title  = $has_answers ? trim( (string) get_field('pointlist_answers_title') ) : '';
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

		<?php if ( $text ) : ?>
			<div class="pointlist-text cbo-cms slide-up">
				<?php echo wp_kses_post( $text ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $list ) : ?>
			<?php if ( $problems_title || $answers_title ) : ?>
				<div class="pointlist-heads" aria-hidden="true">
					<p class="heads-el heads--problems cbo-uptitle"><?php echo esc_html( $problems_title ); ?></p>
					<?php if ( $answers_title ) : ?>
						<p class="heads-el heads--answers cbo-uptitle uptitle--pink"><?php echo esc_html( $answers_title ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<ul class="pointlist-list">
				<?php foreach ( $list as $item ) : ?>
					<li class="list-el slide-up">
						<span class="el-problem">
							<i class="icon icon--arrow-next" aria-hidden="true"></i><?php echo esc_html( $item['text'] ); ?>
						</span>
						<?php if ( ! empty( $item['answer'] ) ) : ?>
							<span class="el-answer">
								<?php echo esc_html( $item['answer'] ); ?>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $button && ! empty( $button['url'] ) ) : ?>
			<div class="pointlist-button slide-up">
				<?php get_part( 'button/template', array(
					'url'    => $button['url'],
					'label'  => $button['title'],
					'target' => $button['target'] ?: '_self',
				) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>