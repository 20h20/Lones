(function($) {
	/////////////////// SMOOTH SCROLL (Lenis) ///////////////////
	if (typeof Lenis === 'undefined' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var lenis = new Lenis({ lerp: 0.1 });
	window.cboLenis = lenis;

	function raf(time) {
		lenis.raf(time);
		requestAnimationFrame(raf);
	}
	requestAnimationFrame(raf);

	// Ancres internes : défilement doux en tenant compte du header fixe
	$(document).on('click', 'a[href*="#"]', function(e) {
		if (this.pathname !== location.pathname || this.hostname !== location.hostname || !this.hash) return;
		var target = document.getElementById(decodeURIComponent(this.hash.slice(1)));
		if (!target) return;
		e.preventDefault();
		var offset = parseFloat(document.documentElement.style.scrollPaddingTop) || 160;
		lenis.scrollTo(target, { offset: -offset });
		history.pushState(null, '', this.hash);
	});

	// Menu burger ouvert (html--hidden) : on bloque le défilement
	new MutationObserver(function() {
		document.documentElement.classList.contains('html--hidden') ? lenis.stop() : lenis.start();
	}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
})(jQuery);
