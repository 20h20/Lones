<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('quicklinks_uptitle');
$title   = get_field('quicklinks_title');
$list    = get_field('quicklinks_list');

?>

<section class="cbo-quicklinks">
	<div class="quicklinks-inner cbo-container container--nomargin container--padding">
		<?php if ( $uptitle ) : ?>
			<div class="quicklinks-uptitle cbo-uptitle slide-up">
				<?php echo esc_html( $uptitle ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<div class="quicklinks-title cbo-title-2" data-word-anim>
				<?php echo cbo_title_html( $title ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $list ) : ?>
			<ul class="quicklinks-list slide-up">
				<?php
					foreach ( $list as $item ) :
					$link = $item['link'];
					$tag  = $link ? 'a' : 'div';
				?>
					<li class="list-el slide-up">
						<<?php echo $tag; ?> class="el-inner"<?php if ( $link ) : ?> href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $link['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?><?php endif; ?>>
							<span class="el-content">
								<span class="el-group">
									<?php echo esc_html( $item['group'] ); ?>
								</span>
								<span class="el-title cbo-title-4">
									<?php echo esc_html( $item['title'] ); ?>
								</span>
								<span class="el-text">
									<?php echo esc_html( $item['text'] ); ?>
								</span>
							</span>

							<?php if ( $link ) : ?>
								<span class="el-arrow">
									<i class="icon icon--arrow-next" aria-hidden="true"></i>
								</span>
							<?php endif; ?>
						</<?php echo $tag; ?>>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>