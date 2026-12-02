<?php
defined( 'ABSPATH' ) || exit;

$agency_picture = get_field('contact_agency_picture');
$agency_uptitle = get_field('contact_agency_uptitle');
$agency_title   = get_field('contact_agency_title');
$agency_text    = get_field('contact_agency_text');
$agency_rows    = get_field('contact_agency_rows');
$agency_button  = get_field('contact_agency_button');
$agency_button2 = get_field('contact_agency_button2');

?>

<section class="cbo-adress">
	<div class="adress-inner cbo-container container--nomargin container--padding">
		<?php if ( $agency_picture ) : ?>
			<div class="adress-picture">
				<div class="picture-frame cbo-picture-cover">
					<img
						src="<?php echo esc_url( $agency_picture['sizes']['small'] ?? $agency_picture['url'] ); ?>"
						<?php if ( $srcset = wp_get_attachment_image_srcset( $agency_picture['ID'], 'small' ) ) : ?>
						srcset="<?php echo esc_attr( $srcset ); ?>"
						sizes="(min-width: 1024px) 33vw, 90vw"
						<?php endif; ?>
						alt="<?php echo esc_attr( $agency_picture['alt'] ); ?>"
						width="<?php echo esc_attr( $agency_picture['width'] ); ?>"
						height="<?php echo esc_attr( $agency_picture['height'] ); ?>"
						loading="lazy"
						decoding="async"
					>
				</div>
				<?php get_part('wave/template', array( 'class' => 'agency-wave' )); ?>
			</div>
		<?php endif; ?>

		<div class="adress-content">
			<?php if ( $agency_uptitle ) : ?>
				<div class="content-uptitle cbo-uptitle uptitle--pink slide-up">
					<?php echo esc_html( $agency_uptitle ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $agency_title ) : ?>
				<div class="agency-title cbo-title-2 title--pink" data-word-anim>
					<?php echo cbo_title_html( $agency_title ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $agency_text ) : ?>
				<p class="content-text slide-up">
					<?php echo nl2br( esc_html( $agency_text ) ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $agency_rows ) : ?>
				<dl class="content-list">
					<?php foreach ( $agency_rows as $row ) : ?>
						<div class="list-el slide-up">
							<dt><?php echo esc_html( $row['label'] ); ?></dt>
							<dd><?php echo esc_html( $row['value'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $agency_button || $agency_button2 ) : ?>
				<div class="content-buttons">
					<?php if ( $agency_button ) get_part('button/template', array(
						'url'    => $agency_button['url'],
						'label'  => $agency_button['title'],
						'target' => $agency_button['target'] ?: '_self',
						'class'  => 'cbo-button button--white slide-up',
					)); ?>

					<?php if ( $agency_button2 ) get_part('button/template', array(
						'url'    => $agency_button2['url'],
						'label'  => $agency_button2['title'],
						'target' => $agency_button2['target'] ?: '_self',
						'class'  => 'cbo-button button--white button--outline slide-up',
					)); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<svg class="adress-shape" viewBox="0 0 205 125" aria-hidden="true" focusable="false">
		<path d="M102.5 0 205 62l-37 63-65.5-40L37 125 0 62z"/>
	</svg>
</section>