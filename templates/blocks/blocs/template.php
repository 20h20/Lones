<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('blocs_uptitle');
$title   = get_field('blocs_title');
$text    = get_field('blocs_text');
$list    = get_field('blocs_list');

if ( ! $list ) return;

?>

<section class="cbo-blocs">
	<?php get_part('wave/template', array( 'class' => 'blocs-wave' )); ?>

	<div class="blocs-inner cbo-container container--nomargin container--padding">
		<?php if ( $uptitle || $title || $text ) : ?>
			<div class="blocs-head">
				<?php if ( $uptitle ) : ?>
					<div class="blocs-uptitle cbo-uptitle uptitle--pink slide-up">
						<?php echo esc_html( $uptitle ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<div class="blocs-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="blocs-text slide-up">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<ul class="blocs-list" role="list">
			<?php foreach ( $list as $i => $item ) :
				$icon = $item['icon'];
			?>
				<li class="list-el">
					<div class="el-inner slide-up">
						<?php if ( $icon ) : ?>
							<span class="el-icon slide-up" aria-hidden="true">
								<img src="<?php echo esc_url( $icon['url'] ); ?>" alt="" width="32" height="32" loading="lazy" decoding="async">
							</span>
						<?php else : ?>
							<span class="el-number slide-up" aria-hidden="true"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php endif; ?>

						<?php if ( $item['title'] ) : ?>
							<h3 class="el-title cbo-title-4 slide-up">
								<?php echo esc_html( $item['title'] ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $item['subtitle'] ) : ?>
							<span class="el-subtitle slide-up">
								<?php echo esc_html( $item['subtitle'] ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $item['content'] ) : ?>
							<div class="el-content slide-up">
								<?php echo wp_kses_post( $item['content'] ); ?>
							</div>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>