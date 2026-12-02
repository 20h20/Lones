(function() {
	/* Chargement des scripts tiers soumis au consentement (RGPD / CNIL)
	   Brevo (suivi marketing) et WonderPush (notifications push) ne sont chargés qu'une fois
	   la catégorie « marketing » acceptée dans le bandeau Complianz.
	   Réglages fournis par library/inc/cookies.php dans window.cboConsentScripts. */
	var config = window.cboConsentScripts || {};
	var loaded = false;

	function loadScript(src) {
		var script = document.createElement('script');
		script.src = src;
		script.async = true;
		document.head.appendChild(script);
	}

	function loadMarketing() {
		if (loaded) return;
		loaded = true;

		if (config.brevo) {
			window.Brevo = window.Brevo || [];
			window.Brevo.push(['init', config.brevo.init]);
			loadScript(config.brevo.src);
		}
		if (config.wonderpush) {
			window.WonderPush = window.WonderPush || [];
			window.WonderPush.push(['init', config.wonderpush.init]);
			loadScript(config.wonderpush.src);
		}
	}

	function hasMarketingConsent() {
		return typeof window.cmplz_has_consent === 'function' && window.cmplz_has_consent('marketing');
	}

	// Acceptation dans le bandeau (Complianz déclenche aussi cet événement au chargement si le consentement existe déjà)
	document.addEventListener('cmplz_enable_category', function(e) {
		if (e.detail && (e.detail.category === 'marketing' || (e.detail.categories || []).indexOf('marketing') !== -1)) {
			loadMarketing();
		}
	});

	// Consentement déjà donné lors d'une visite précédente
	if (hasMarketingConsent()) {
		loadMarketing();
	} else {
		window.addEventListener('load', function() {
			if (hasMarketingConsent()) loadMarketing();
		});
	}
})();
