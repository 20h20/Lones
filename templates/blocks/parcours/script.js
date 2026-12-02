/* Parallaxe des visuels : chaque élément se décale à sa propre vitesse selon la position du bloc dans l'écran */
(function() {
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var layers = [
		{ selector: '.pictures-main',      speed: 0.08 },
		{ selector: '.pictures-secondary', speed: 0.18 },
		{ selector: '.pictures-roof',      speed: 0.12 }
	];
	var desktop = window.matchMedia('(min-width: 1024px)');

	document.querySelectorAll('.cbo-parcours').forEach(function(root) {
		var items = [];
		layers.forEach(function(layer) {
			var el = root.querySelector(layer.selector);
			if (el) items.push({ el: el, speed: layer.speed });
		});
		if (!items.length) return;

		var ticking = false;
		var visible = false;

		function update() {
			ticking = false;
			if (!desktop.matches) {
				items.forEach(function(item) { item.el.style.translate = ''; });
				return;
			}
			var rect = root.getBoundingClientRect();
			/* 0 quand le centre du bloc est au centre de l'écran */
			var offset = rect.top + rect.height / 2 - window.innerHeight / 2;
			items.forEach(function(item) {
				item.el.style.translate = '0 ' + (offset * item.speed).toFixed(1) + 'px';
			});
		}
		function request() {
			if (!visible || ticking) return;
			ticking = true;
			window.requestAnimationFrame(update);
		}

		new IntersectionObserver(function(entries) {
			visible = entries[0].isIntersecting;
			request();
		}, { rootMargin: '200px 0px' }).observe(root);

		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
	});
})();
