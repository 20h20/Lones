<?php
defined( 'ABSPATH' ) || exit;

$title  = get_field('faqselection_title');
$text   = get_field('faqselection_text');
$button = get_field('faqselection_button');
$items  = function_exists('cbo_faq_selection')
	? cbo_faq_selection( get_field('faqselection_mode'), get_field('faqselection_items'), 5 )
	: array();
$uid    = 'faqselection-' . substr( md5( $block['id'] ?? uniqid() ), 0, 6 );

if ( ! $items && empty( $is_preview ) ) return;

?>

<section class="cbo-faqselection">
	<div class="faqselection-inner cbo-container">
		<div class="faqselection-box slide-up">
			<?php get_part( 'wave/template', array( 'class' => 'faqselection-wave' ) ); ?>

			<div class="faqselection-head">
				<?php if ( $title ) : ?>
					<div class="head-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="head-text slide-up">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $button && ! empty( $button['url'] ) ) : ?>
					<div class="head-button slide-up">
						<?php get_part( 'button/template', array(
							'url'    => $button['url'],
							'label'  => $button['title'],
							'target' => $button['target'] ?: '_self',
							'class'  => 'cbo-button button--white button--outline',
						) ); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="faqselection-list">
				<?php get_part( 'accordion/template', array(
					'items'  => $items,
					'prefix' => $uid,
					'class'  => 'accordion--dark',
				) ); ?>
			</div>
		</div>
	</div>
</section>