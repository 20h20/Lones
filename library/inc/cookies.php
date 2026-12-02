<?php
defined( 'ABSPATH' ) || exit;

	/* ****************** */
	/* Conformité cookies (RGPD / CNIL)
	   Le plugin Brevo (mailin) affiche dans le <head>, sans attendre le consentement, son suivi
	   « marketing automation » (cookie sib_cuid) et le SDK de notifications push WonderPush.
	   On retire cet affichage et on transmet ses réglages à src/js/libs/cookies.js, qui ne charge
	   ces scripts qu'après le consentement « marketing » donné dans Complianz. */

	/* Retire le hook du plugin (méthode d'objet : on la retrouve dans la liste des callbacks de wp_head) */
	function cbo_remove_brevo_head_scripts() {
		global $wp_filter;
		if ( empty( $wp_filter['wp_head'] ) ) return;

		foreach ( $wp_filter['wp_head']->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $callback ) {
				$fn = $callback['function'];
				if ( is_array( $fn ) && is_object( $fn[0] ) && $fn[1] === 'install_ma_script' && is_a( $fn[0], 'SIB_Manager' ) ) {
					remove_action( 'wp_head', $fn, $priority );
				}
			}
		}
	}
	add_action( 'template_redirect', 'cbo_remove_brevo_head_scripts' );

	/* Réglages Brevo / WonderPush transmis au script (mêmes valeurs que celles du plugin) */
	function cbo_get_consent_scripts() {
		$scripts = array();

		if ( class_exists( 'SIB_Manager' ) && class_exists( 'SIB_Push_Utils' ) ) {
			if ( SIB_Manager::is_ma_active() ) {
				$scripts['brevo'] = array(
					'src'  => SIB_Manager::is_staging() ? SIB_Manager::SDK_LOADER_STAGING_URL : SIB_Manager::SDK_LOADER_PRODUCTION_URL,
					'init' => SIB_Push_Utils::brevo_init_options(),
				);
			}
			if ( SIB_Push_Utils::is_push_sdk_enabled() && ( $init = SIB_Push_Utils::wonderpush_init_options() ) ) {
				$scripts['wonderpush'] = array(
					'src'  => 'https://cdn.by.wonderpush.com/sdk/1.1/wonderpush-loader.min.js',
					'init' => $init,
				);
			}
		}

		return $scripts;
	}

	function cbo_enqueue_cookies_script() {
		if ( is_admin() ) return;

		$scripts = cbo_get_consent_scripts();
		if ( ! $scripts ) return;

		$file = get_stylesheet_directory() . '/src/js/libs/cookies.js';
		wp_enqueue_script( 'cbo-cookies', get_stylesheet_directory_uri() . '/src/js/libs/cookies.js', array(), filemtime( $file ), true );
		wp_add_inline_script( 'cbo-cookies', 'window.cboConsentScripts = ' . wp_json_encode( $scripts ) . ';', 'before' );
	}
	add_action( 'wp_enqueue_scripts', 'cbo_enqueue_cookies_script' );
?>
