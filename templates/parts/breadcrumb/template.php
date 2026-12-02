<?php

defined( 'ABSPATH' ) || exit;
$cbo_breadcrumb_sep = function() {
	return '<span class="breadcrumb-sep" aria-hidden="true">›</span>';
};
add_filter( 'wpseo_breadcrumb_separator', $cbo_breadcrumb_sep );

?>
<nav class="cbo-breadcrumb cbo-uptitle uptitle--white" aria-label="Fil d'Ariane">
	<?php if ( function_exists('yoast_breadcrumb') ) {
		yoast_breadcrumb('<div class="breadcrumb-inner">','</div>');
	} ?>
</nav>
<?php remove_filter( 'wpseo_breadcrumb_separator', $cbo_breadcrumb_sep ); ?>