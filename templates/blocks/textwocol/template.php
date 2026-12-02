<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('textwocol_uptitle');
$title   = get_field('textwocol_title');
$list    = get_field('textwocol_list') ?: array();

?>

<section class="cbo-textwocol">
	<div class="textwocol-inner cbo-container">
		<?php if ( $uptitle ) : ?>
			<div class="textwocol-uptitle cbo-uptitle slide-up">
				<?php echo esc_html( $uptitle ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<div class="textwocol-title cbo-title-2" data-word-anim>
				<?php echo cbo_title_html( $title ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $list ) : ?>
			<div class="textwocol-list">
				<?php foreach ( $list as $item ) :
					if ( empty( $item['title'] ) && empty( $item['text'] ) ) continue;
				?>
					<div class="list-el">
						<?php if ( $item['title'] ) : ?>
							<h3 class="el-title cbo-title-4 slide-up">
								<?php echo esc_html( $item['title'] ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $item['text'] ) : ?>
							<div class="el-text cbo-cms slide-up">
								<?php echo wp_kses_post( wpautop( $item['text'] ) ); ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>