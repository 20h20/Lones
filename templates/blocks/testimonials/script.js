(function() {
	document.querySelectorAll('[data-testimonials]').forEach(function(root) {
		var slides  = root.querySelectorAll('.testimonials-slide');
		var current = root.querySelector('[data-current]');
		var index   = 0;
		if (slides.length < 2) return;

		function go(n) {
			index = (n + slides.length) % slides.length;
			slides.forEach(function(slide, k) {
				var on = k === index;
				slide.classList.toggle('is-active', on);
				slide.inert = !on;
			});
			if (current) current.textContent = String(index + 1).padStart(2, '0');
		}

		root.querySelector('[data-prev]').addEventListener('click', function() { go(index - 1); });
		root.querySelector('[data-next]').addEventListener('click', function() { go(index + 1); });
		root.addEventListener('keydown', function(e) {
			if (e.key === 'ArrowLeft') go(index - 1);
			if (e.key === 'ArrowRight') go(index + 1);
		});
	});
})();

/* Parallaxe : le cadre photo et la vague se décalent à des vitesses différentes selon la position du bloc dans l'écran.
   Propriété « translate » : n'interfère ni avec le zoom au changement de slide, ni avec le slide-up (transform). */
(function() {
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var layers  = [
		{ selector: '.slide-picture .picture-frame', speed: 0.06 },
		{ selector: '.slide-picture .slide-wave',    speed: 0.14 }
	];
	var desktop = window.matchMedia('(min-width: 768px)');

	document.querySelectorAll('.cbo-testimonials').forEach(function(root) {
		var items = [];
		layers.forEach(function(layer) {
			root.querySelectorAll(layer.selector).forEach(function(el) {
				items.push({ el: el, speed: layer.speed });
			});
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
