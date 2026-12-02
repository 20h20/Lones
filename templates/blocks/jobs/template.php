<?php
defined( 'ABSPATH' ) || exit;

$uptitle = get_field('jobs_uptitle');
$title   = get_field('jobs_title');

$list  = array();
$teams = array();
$jobs  = get_posts( array(
	'post_type'      => 'offre',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	'no_found_rows'  => true,
) );

foreach ( $jobs as $job ) {
	$terms = get_the_terms( $job, 'offre_category' );
	$team  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	if ( $team ) $teams[ $team->slug ] = $team->name;

	$list[] = array(
		'title'     => get_the_title( $job ),
		'team'      => $team ? $team->name : '',
		'team_slug' => $team ? $team->slug : '',
		'text'      => get_field( 'offre_text', $job->ID ),
		'contract'  => get_field( 'offre_contract', $job->ID ),
		'place'     => get_field( 'offre_place', $job->ID ),
		'url'       => get_permalink( $job ),
	);
}

?>

<section class="cbo-jobs" data-jobs>
	<div class="jobs-inner cbo-container container--nomargin container--padding">
		<?php if ( $uptitle ) : ?>
			<div class="jobs-uptitle cbo-uptitle slide-up">
				<?php echo esc_html( $uptitle ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<h2 class="jobs-title cbo-title-2" data-word-anim>
				<?php
				$title = preg_replace('/<\/?p[^>]*>/', '', $title);
				$title = str_replace( '%n%', '<span data-count>' . count( $list ) . '</span>', $title );
				echo wp_kses_post( $title );
				?>
			</h2>
		<?php endif; ?>

		<?php if ( count( $teams ) > 1 ) : ?>
			<div class="jobs-filters slide-up" role="group" aria-label="Filtrer les offres par équipe">
				<button class="filters-el" type="button" data-filter="*" aria-pressed="true">
					Toutes les offres
				</button>
				<?php foreach ( $teams as $slug => $team ) : ?>
					<button class="filters-el" type="button" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false">
						<?php echo esc_html( $team ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $list ) : ?>
			<ul class="jobs-list">
				<?php foreach ( $list as $item ) : ?>
					<li class="list-el slide-up" data-team="<?php echo esc_attr( $item['team_slug'] ); ?>">
						<a class="el-inner" href="<?php echo esc_url( $item['url'] ); ?>">
							<span class="el-team slide-up">
								<?php echo esc_html( $item['team'] ); ?>
							</span>

							<span class="el-content slide-up">
								<strong class="el-title cbo-title-4">
									<?php echo esc_html( $item['title'] ); ?>
								</strong>
								<?php if ( $item['text'] ) : ?>
									<span class="el-text"><?php echo esc_html( $item['text'] ); ?></span>
								<?php endif; ?>
							</span>

							<span class="el-tags slide-up">
								<?php if ( $item['contract'] ) : ?>
									<span class="tags-contract"><?php echo esc_html( $item['contract'] ); ?></span>
								<?php endif; ?>
								<?php if ( $item['place'] ) : ?>
									<span class="tags-place"><?php echo esc_html( $item['place'] ); ?></span>
								<?php endif; ?>
							</span>

							<i class="el-arrow icon icon--arrow-next slide-up" aria-hidden="true"></i>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>