<?php
defined( 'ABSPATH' ) || exit;

$uptitle    = get_field('team_uptitle');
$title      = get_field('team_title');
$text       = get_field('team_text');
$list       = get_field('team_list');
$join_title = get_field('team_join_title');
$join_link  = get_field('team_join_link');

?>

<section class="cbo-team">
	<div class="team-inner cbo-container container--nomargin container--padding">
		<?php if ( $uptitle || $title || $text ) : ?>
			<div class="team-head">
				<div class="head-title">
					<?php if ( $uptitle ) : ?>
						<div class="title-uptitle cbo-uptitle slide-up">
							<?php echo esc_html( $uptitle ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $title ) : ?>
						<div class="title-inner cbo-title-2" data-word-anim>
							<?php echo cbo_title_html( $title ); ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $text ) : ?>
					<p class="head-text slide-up">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $list || $join_link ) : ?>
			<ul class="team-list" role="list">
				<?php
					foreach ( (array) ( $list ?: array() ) as $item ) :
					$picture = $item['picture'];
				?>
					<li class="list-el">
						<div class="el-inner">
							<div class="el-picture cbo-picture-cover slide-up">
								<?php if ( $picture ) : ?>
									<img
										src="<?php echo esc_url( $picture['sizes']['small'] ?? $picture['url'] ); ?>"
										<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'small' ) ) : ?>
										srcset="<?php echo esc_attr( $srcset ); ?>"
										sizes="(min-width: 1280px) 280px, (min-width: 1024px) 33vw, 50vw"
										<?php endif; ?>
										alt="<?php echo esc_attr( $picture['alt'] ); ?>"
										width="<?php echo esc_attr( $picture['width'] ); ?>"
										height="<?php echo esc_attr( $picture['height'] ); ?>"
										loading="lazy"
										decoding="async"
									>
								<?php endif; ?>
							</div>

							<?php if ( $item['name'] ) : ?>
								<span class="el-name slide-up">
									<?php echo esc_html( $item['name'] ); ?>
								</span>
							<?php endif; ?>

							<?php if ( $item['role'] ) : ?>
								<span class="el-role slide-up">
									<?php echo esc_html( $item['role'] ); ?>
								</span>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>

				<?php if ( $join_link ) : ?>
					<li class="list-el">
						<a
							class="el-join slide-up"
							href="<?php echo esc_url( $join_link['url'] ); ?>"
							<?php if ( $join_link['target'] === '_blank' ) : ?>
								target="_blank" rel="noopener noreferrer"
							<?php endif; ?>
						>
							<?php get_part('wave/template', array( 'class' => 'join-wave' )); ?>

							<?php if ( $join_title ) : ?>
								<span class="join-title slide-up">
									<?php echo esc_html( str_replace( ' ?', "\u{00A0}?", $join_title ) ); ?>
								</span>
							<?php endif; ?>

							<span class="join-link slide-up">
								<?php echo esc_html( $join_link['title'] ); ?>
								<i class="icon icon--arrow-next" aria-hidden="true"></i>
							</span>
						</a>
					</li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>