(function() {
	document.querySelectorAll('[data-blocslider]').forEach(function(root) {
		var track = root.querySelector('[data-track]');
		if (!track) return;
		var cards = Array.prototype.slice.call(track.children);
		var dots  = Array.prototype.slice.call(root.querySelectorAll('[data-dot]'));
		var current = 0;

		// Le snap se cale sur le padding gauche de la piste (qui l'étend jusqu'au bord de l'écran)
		function alignSnap() {
			track.style.scrollPaddingLeft = window.getComputedStyle(track).paddingLeft;
		}
		alignSnap();
		window.addEventListener('resize', alignSnap);

		function step() {
			return cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
		}
		function go(index) {
			index = Math.max(0, Math.min(cards.length - 1, index));
			track.scrollTo({ left: index * step(), behavior: 'smooth' });
		}
		function sync() {
			current = Math.round(track.scrollLeft / step());
			dots.forEach(function(dot, k) { dot.setAttribute('aria-selected', k === current ? 'true' : 'false'); });
		}

		var prev = root.querySelector('[data-prev]');
		var next = root.querySelector('[data-next]');
		if (prev) prev.addEventListener('click', function() { go(current - 1); });
		if (next) next.addEventListener('click', function() { go(current + 1); });
		dots.forEach(function(dot, k) { dot.addEventListener('click', function() { go(k); }); });

		var ticking = false;
		track.addEventListener('scroll', function() {
			if (ticking) return;
			ticking = true;
			window.requestAnimationFrame(function() { sync(); ticking = false; });
		});
	});
})();
