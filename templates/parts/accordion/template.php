<?php

defined( 'ABSPATH' ) || exit;
$items   = $args['items'] ?? array();
$prefix  = $args['prefix'] ?? 'faq';
if ( ! $items ) return;

?>

<div class="cbo-accordion" data-accordion>
	<?php foreach ( $items as $item ) :
		$id = sanitize_html_class( $prefix . '-' . $item['id'] );
	?>
		<div class="accordion-el slide-up">
			<h3 class="el-heading">
				<button class="el-question" type="button" id="<?php echo esc_attr( $id ); ?>-question" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-answer">
					<span class="question-text cbo-title-4"><?php echo esc_html( $item['question'] ); ?></span>
					<i class="icon icon--cross" aria-hidden="true"></i>
				</button>
			</h3>

			<div class="el-answer" id="<?php echo esc_attr( $id ); ?>-answer" role="region" aria-labelledby="<?php echo esc_attr( $id ); ?>-question">
				<div class="answer-content cbo-cms">
					<?php echo $item['answer']; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>