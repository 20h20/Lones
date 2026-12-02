<?php

defined( 'ABSPATH' ) || exit;
$uptitle = get_field('steps_uptitle');
$title   = get_field('steps_title');
$text    = get_field('steps_text');
$items   = get_field('steps_items');

?>

<section class="cbo-steps">
	<div class="steps-inner cbo-container">
		<?php if ( $uptitle || $title || $text ) : ?>
			<div class="steps-head">
				<?php if ( $uptitle ) : ?>
					<div class="head-uptitle cbo-uptitle slide-up">
						<?php echo esc_html( $uptitle ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $title ) : ?>
					<h2 class="head-title cbo-title-2" data-word-anim>
						<?php echo cbo_title_html( $title ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="head-text slide-up">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<ol class="steps-list">
				<?php foreach ( $items as $i => $item ) :
					$questions = array_filter( (array) ( $item['questions'] ?: array() ), function( $q ) { return ! empty( $q['question'] ); } );
					$picture   = $item['picture'];
					$anchor    = sanitize_title( $item['anchor'] ?? '' ) ?: 'etape-' . ( $i + 1 );
				?>
					<li id="<?php echo esc_attr( $anchor ); ?>" class="steps-el<?php echo $picture ? '' : ' el--nopicture'; ?>">
						<span class="el-number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>

						<div class="el-head">
							<?php if ( $item['uptitle'] ) : ?>
								<div class="el-uptitle cbo-uptitle slide-up">
									<?php echo esc_html( $item['uptitle'] ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $item['title'] ) : ?>
								<h3 class="el-title cbo-title-3 slide-up">
									<?php echo cbo_title_html( $item['title'] ); ?>
								</h3>
							<?php endif; ?>
						</div>

						<div class="el-wrap">
							<div class="el-content">
								<?php if ( $questions ) : ?>
									<ul class="el-questions">
										<?php foreach ( $questions as $q ) : ?>
											<li class="questions-el slide-up">
												<i class="icon icon--chevron" aria-hidden="true"></i>
												<?php echo esc_html( $q['question'] ); ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ( $item['answer'] ) : ?>
									<div class="el-answer slide-up">
										<?php if ( $item['answer_uptitle'] ) : ?>
											<p class="answer-uptitle"><?php echo esc_html( $item['answer_uptitle'] ); ?></p>
										<?php endif; ?>
										<p class="answer-text"><?php echo nl2br( esc_html( $item['answer'] ) ); ?></p>
										<?php get_part('wave/template', array( 'class' => 'answer-wave' )); ?>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( $picture ) : ?>
								<div class="el-picture slide-up">
									<div class="picture-inner cbo-picture-cover">
										<img
											src="<?php echo esc_url( $picture['sizes']['medium'] ?? $picture['url'] ); ?>"
											<?php if ( $srcset = wp_get_attachment_image_srcset( $picture['ID'], 'medium' ) ) : ?>
											srcset="<?php echo esc_attr( $srcset ); ?>"
											sizes="(min-width: 1024px) 470px, calc(100vw - 2rem)"
											<?php endif; ?>
											alt="<?php echo esc_attr( $picture['alt'] ); ?>"
											loading="lazy"
											decoding="async"
											width="<?php echo esc_attr( $picture['width'] ); ?>"
											height="<?php echo esc_attr( $picture['height'] ); ?>"
										>
									</div>
									<?php get_part('wave/template', array( 'class' => 'picture-wave' )); ?>
								</div>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>