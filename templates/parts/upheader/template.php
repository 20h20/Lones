<?php
defined( 'ABSPATH' ) || exit;

$text = $args['text'] ?? '';
$link = $args['link'] ?? null;
if ( ! $text ) return;
$is_blank = $link && ( $link['target'] ?? '' ) === '_blank';

?>

<div class="cbo-upheader" role="region" aria-label="Information">
	<div class="upheader-inner cbo-container container--nomargin">
		<span class="upheader-tag" aria-hidden="true">Info</span>

		<p class="upheader-text">
			<?php echo esc_html( $text ); ?>
		</p>

		<?php if ( $link && ! empty( $link['url'] ) ) : ?>
			<a
				class="upheader-link"
				href="<?php echo esc_url( $link['url'] ); ?>"
				<?php if ( $is_blank ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
			>
				<span class="link-label"><?php echo esc_html( $link['title'] ?: 'En savoir plus' ); ?></span>
				<i class="icon icon--arrow-next" aria-hidden="true"></i>
			</a>
		<?php endif; ?>
	</div>
</div>