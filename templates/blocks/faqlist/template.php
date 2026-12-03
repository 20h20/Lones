<?php
defined( 'ABSPATH' ) || exit;

$title  = get_field('faqlist_title');
$text   = get_field('faqlist_text');
$groups = function_exists('cbo_faq_by_category') ? cbo_faq_by_category() : array();
$uid    = 'faqlist-' . substr( md5( $block['id'] ?? uniqid() ), 0, 6 );
$tabs   = count( $groups ) > 1;
$total  = array_sum( array_map( function( $group ) { return count( $group['items'] ); }, $groups ) );

if ( ! $groups && empty( $is_preview ) ) return;

?>

<section class="cbo-faqlist faqlist--all" data-faqlist>
	<div class="faqlist-inner cbo-container">
		<?php if ( $title || $text ) : ?>
			<div class="faqlist-head">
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
			</div>
		<?php endif; ?>

		<?php if ( ! $groups ) : ?>
			<p class="faqlist-empty">Aucune question publiée pour le moment. Ajoutez-en depuis le menu FAQ, en leur attribuant une catégorie.</p>
		<?php else : ?>
			<?php if ( $tabs ) : ?>
				<div class="faqlist-select slide-up">
					<select class="select-field" id="<?php echo esc_attr( $uid . '-select' ); ?>" data-faqlist-select>
						<option value="">Toutes les questions (<?php echo $total; ?>)</option>
						<?php foreach ( $groups as $group ) : ?>
							<option value="<?php echo esc_attr( $group['slug'] ); ?>"><?php echo esc_html( $group['name'] ); ?> (<?php echo count( $group['items'] ); ?>)</option>
						<?php endforeach; ?>
					</select>
					<i class="select-icon icon icon--arrow-next" aria-hidden="true"></i>
				</div>

				<div class="faqlist-tabs slide-up" role="tablist" aria-label="Catégories de questions">
					<button
						class="tabs-el"
						type="button"
						role="tab"
						id="<?php echo esc_attr( $uid . '-tab-all' ); ?>"
						aria-controls="<?php echo esc_attr( implode( ' ', array_map( function( $group ) use ( $uid ) { return $uid . '-' . $group['slug']; }, $groups ) ) ); ?>"
						aria-selected="true"
						tabindex="0"
						data-slug=""
					>
						Toutes les questions
						<span class="el-count" aria-label="<?php echo esc_attr( sprintf( _n( '%d question', '%d questions', $total ), $total ) ); ?>"><?php echo $total; ?></span>
					</button>

					<?php foreach ( $groups as $group ) : ?>
						<button
							class="tabs-el"
							type="button"
							role="tab"
							id="<?php echo esc_attr( $uid . '-tab-' . $group['slug'] ); ?>"
							aria-controls="<?php echo esc_attr( $uid . '-' . $group['slug'] ); ?>"
							aria-selected="false"
							tabindex="-1"
							data-slug="<?php echo esc_attr( $group['slug'] ); ?>"
						>
							<?php echo esc_html( $group['name'] ); ?>
							<span class="el-count" aria-label="<?php echo esc_attr( sprintf( _n( '%d question', '%d questions', count( $group['items'] ) ), count( $group['items'] ) ) ); ?>"><?php echo count( $group['items'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="faqlist-panels">
				<?php foreach ( $groups as $group ) : ?>
					<div
						class="faqlist-panel"
						id="<?php echo esc_attr( $uid . '-' . $group['slug'] ); ?>"
						role="tabpanel"
						aria-labelledby="<?php echo esc_attr( $uid . '-tab-' . $group['slug'] ); ?>"
					>
						<h2 class="panel-title cbo-title-3">
							<?php echo esc_html( $group['name'] ); ?>
						</h2>
						<?php get_part( 'accordion/template', array(
							'items'  => $group['items'],
							'prefix' => $uid,
						) ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>