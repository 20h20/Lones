<?php
defined( 'ABSPATH' ) || exit;

$content	= get_field('text_content');

?>

<section class="cbo-text">
	<div class="text-inner cbo-container container--small">
		<div class="text-content cbo-cms">
			<?php echo wp_kses_post($content); ?>
		</div>
	</div>
</section>