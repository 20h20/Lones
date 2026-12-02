<?php
defined( 'ABSPATH' ) || exit;

$quote  = get_field('testimonial_quote');
$author = get_field('testimonial_author');

if ( ! $quote ) return;

?>

<section class="cbo-testimonial">
	<figure class="testimonial-inner cbo-container container--nomargin container--padding">
		<span class="testimonial-mark mark--open slide-up" aria-hidden="true">«</span>
		<blockquote class="testimonial-quote slide-up">
			<?php echo nl2br( esc_html( $quote ) ); ?>
		</blockquote>
		<?php if ( $author ) : ?>
			<figcaption class="testimonial-author slide-up">
				<?php echo esc_html( $author ); ?>
			</figcaption>
		<?php endif; ?>
		<span class="testimonial-mark mark--close" aria-hidden="true">»</span>
	</figure>

	<?php get_part('wave/template', array( 'class' => 'testimonial-wave wave--left' )); ?>
	<?php get_part('wave/template', array( 'class' => 'testimonial-wave wave--right' )); ?>
</section>