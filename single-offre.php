<?php

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) : the_post();

$terms    = get_the_terms( get_the_ID(), 'offre_category' );
$team     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
$text     = get_field( 'offre_text' );
$contract = get_field( 'offre_contract' );
$place    = get_field( 'offre_place' );
$content  = apply_filters( 'the_content', get_the_content() );
$date     = get_the_date( 'j F Y' );

$apply_form    = (int) get_field( 'apply_form', 'option' );
$apply_button  = get_field( 'apply_button', 'option' ) ?: 'Postuler';
$apply_uptitle = get_field( 'apply_uptitle', 'option' );
$apply_title   = get_field( 'apply_title', 'option' );
$apply_text    = get_field( 'apply_text', 'option' );

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'cbo-singleoffre' ); ?>>
	<?php
		get_block( 'herorich', array(
			'title'   => get_the_title(),
			'text'    => $text ? '<p>' . esc_html( $text ) . '</p>' : '',
			'meta'    => array(
				array( 'label' => $contract, 'sr' => 'Contrat : ', 'class' => 'meta--pill' ),
				array( 'label' => $place, 'sr' => 'Lieu : ', 'icon' => 'marker' ),
			),
			'button' => false,
			'button2' => false,
		) );
	?>

	<div class="singleoffre-inner cbo-container">
		<div class="singleoffre-layout">
			<div class="singleoffre-content cbo-cms slide-up">
				<?php echo $content; ?>
			</div>

			<aside class="singleoffre-sidebar slide-up" aria-label="Le poste en bref">
				<div class="sidebar-card">
					<p class="card-title cbo-title-4">Le poste en bref</p>

					<dl class="card-list">
						<?php if ( $contract ) : ?>
							<div class="list-el">
								<dt>Contrat</dt>
								<dd><?php echo esc_html( $contract ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $place ) : ?>
							<div class="list-el">
								<dt>Lieu</dt>
								<dd><?php echo esc_html( $place ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $team ) : ?>
							<div class="list-el">
								<dt>Équipe</dt>
								<dd><?php echo esc_html( $team->name ); ?></dd>
							</div>
						<?php endif; ?>
						<div class="list-el">
							<dt>Publiée le</dt>
							<dd><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $date ); ?></time></dd>
						</div>
					</dl>

					<?php if ( $apply_form ) get_part( 'button/template', array(
						'url'    => '#candidature',
						'label'  => $apply_button,
						'target' => '_self',
						'class'  => 'cbo-button card-button',
					) ); ?>
				</div>
			</aside>
		</div>
	</div>

	<?php if ( $apply_form ) : ?>
		<section id="candidature" class="cbo-contact singleoffre-apply"<?php echo $apply_title ? ' aria-labelledby="candidature-title"' : ' aria-label="Candidature"'; ?>>
			<div class="contact-inner cbo-container container--nomargin container--padding">
				<?php if ( $apply_uptitle || $apply_title || $apply_text ) : ?>
					<div class="contact-content">
						<?php if ( $apply_uptitle ) : ?>
							<div class="contact-uptitle cbo-uptitle slide-up">
								<?php echo esc_html( $apply_uptitle ); ?>
							</div>
						<?php endif; ?>

						<?php if ( $apply_title ) : ?>
							<h2 id="candidature-title" class="contact-title cbo-title-2">
								<?php echo cbo_title_html( $apply_title ); ?>
							</h2>
						<?php endif; ?>

						<?php if ( $apply_text ) : ?>
							<p class="contact-chapo cbo-cms slide-up">
								<?php echo nl2br( esc_html( $apply_text ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="contact-form cbo-form">
					<?php echo do_shortcode( '[contact-form-7 id="' . $apply_form . '"]' ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</article>

<?php
	endwhile;
	get_footer();
?>