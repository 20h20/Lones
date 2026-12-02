(function() {
	var numbers = document.querySelectorAll('.cbo-keynumbers [data-count]');
	if (!numbers.length) return;
	if (!('IntersectionObserver' in window)) return;
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var DURATION = 1800;

	function parse(raw) {
		var match = raw.match(/\d[\d\s  .]*(?:,\d+)?/);
		if (!match) return null;

		var str = match[0].replace(/[\s  ]+$/, '');
		var decimals = 0;
		var separator = /\d[\s  ]\d/.test(str) ? ' ' : '';
		var clean = str.replace(/[\s  ]/g, '');

		if (clean.indexOf(',') > -1) {
			decimals = clean.split(',')[1].length;
			clean = clean.replace(/\./g, '').replace(',', '.');
		} else if (/\.\d{3}(\.|$)/.test(clean)) {
			separator = '.';
			clean = clean.replace(/\./g, '');
		} else if (clean.indexOf('.') > -1) {
			decimals = clean.split('.')[1].length;
		}

		var value = parseFloat(clean);
		if (isNaN(value)) return null;
		if (!separator && !decimals && /^(19|20)\d{2}$/.test(clean)) return null;

		return {
			before: raw.slice(0, match.index),
			after: raw.slice(match.index + str.length),
			value: value,
			decimals: decimals,
			separator: separator,
			decimalMark: str.indexOf(',') > -1 ? ',' : '.'
		};
	}

	function format(n, data) {
		var parts = n.toFixed(data.decimals).split('.');
		if (data.separator) parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, data.separator);
		return data.before + parts.join(data.decimalMark) + data.after;
	}

	function easeOut(t) {
		return 1 - Math.pow(1 - t, 4);
	}

	function animate(el, data) {
		var start = null;
		function frame(now) {
			if (start === null) start = now;
			var progress = Math.min((now - start) / DURATION, 1);
			el.textContent = format(data.value * easeOut(progress), data);
			if (progress < 1) window.requestAnimationFrame(frame);
		}
		window.requestAnimationFrame(frame);
	}

	var observer = new IntersectionObserver(function(entries) {
		entries.forEach(function(entry) {
			if (!entry.isIntersecting) return;
			observer.unobserve(entry.target);
			animate(entry.target, entry.target._count);
		});
	}, { threshold: 0.5 });

	Array.prototype.forEach.call(numbers, function(el) {
		var data = parse(el.textContent.trim());
		if (!data) return;
		el._count = data;
		el.textContent = format(0, data);
		observer.observe(el);
	});
})();