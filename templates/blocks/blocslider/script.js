(function() {
	document.querySelectorAll('[data-blocslider]').forEach(function(root) {
		var track = root.querySelector('[data-track]');
		if (!track) return;
		var cards = Array.prototype.slice.call(track.children);
		var dots  = Array.prototype.slice.call(root.querySelectorAll('[data-dot]'));
		var current = 0;

		function step() {
			return cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
		}
		function go(index, behavior) {
			index = Math.max(0, Math.min(cards.length - 1, index));
			track.scrollTo({ left: index * step(), behavior: behavior || 'smooth' });
		}
		function sync() {
			var atEnd = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
			current = atEnd ? cards.length - 1 : Math.round(track.scrollLeft / step());
			dots.forEach(function(dot, k) { dot.setAttribute('aria-selected', k === current ? 'true' : 'false'); });
		}

		// Le snap se cale sur le padding gauche de la piste, puis on replace la piste sur la carte active
		function align() {
			track.style.scrollPaddingLeft = window.getComputedStyle(track).paddingLeft;
			go(current, 'instant');
			sync();
		}
		align();
		window.addEventListener('load', align);
		window.addEventListener('resize', align);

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
