<?php
defined( 'ABSPATH' ) || exit;

$uptitle	= get_field('contact_uptitle');
$title		= get_field('contact_title');
$chapo		= get_field('contact_content');
$form		= get_field('contact_form');
$form		= is_array( $form ) ? reset( $form ) : $form;
$form_id	= is_object( $form ) ? $form->ID : (int) $form;

?>

<section class="cbo-contact">
	<div class="contact-inner cbo-container">
		<div class="contact-content">
			<?php if ( $uptitle ) : ?>
				<div class="contact-uptitle cbo-uptitle slide-up">
					<?php echo esc_html( $uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2 class="contact-title cbo-title-2" data-word-anim>
					<?php echo cbo_title_html( $title ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $chapo ) : ?>
				<div class="contact-chapo cbo-cms slide-up">
					<?php echo wp_kses_post( $chapo ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $form_id && shortcode_exists('contact-form-7') ) : ?>
			<div class="contact-form cbo-form slide-up">
				<?php echo do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>