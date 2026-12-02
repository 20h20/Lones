<?php
defined( 'ABSPATH' ) || exit;

$list = get_field('keynumbers_list');

if ( ! $list ) return;

?>

<section class="cbo-keynumbers">
	<div class="keynumbers-inner cbo-container">
		<ul class="keynumbers-list">
			<?php foreach ( $list as $item ) : ?>
				<li class="list-el">
					<div class="el-number" data-count aria-hidden="true"><?php echo esc_html( trim( $item['number'] ) ); ?></div>
					<span class="sr-only"><?php echo esc_html( $item['number'] ); ?></span>

					<?php if ( $item['label'] ) : ?>
						<span class="el-label">
							<?php echo esc_html( $item['label'] ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $item['note'] ) : ?>
						<span class="el-note">
							<?php echo esc_html( $item['note'] ); ?>
						</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>