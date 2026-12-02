(function() {
	/* Progression des étapes : le fil foncé se remplit jusqu'au milieu de l'écran,
	   et chaque étape atteinte passe en « is-reached » (pastille en bleu). */
	var lists = document.querySelectorAll('.cbo-steps .steps-list');
	if (!lists.length) return;

	var ticking = false;

	function update() {
		var middle = window.innerHeight / 2;

		Array.prototype.forEach.call(lists, function(list) {
			var rect = list.getBoundingClientRect();
			if (rect.bottom < -window.innerHeight || rect.top > window.innerHeight * 2) return;

			var progress = Math.max(0, Math.min(1, (middle - rect.top) / rect.height));
			list.style.setProperty('--steps-progress', progress.toFixed(4));

			Array.prototype.forEach.call(list.querySelectorAll('.el-number'), function(number) {
				var top = number.getBoundingClientRect().top + number.offsetHeight / 2;
				number.parentNode.classList.toggle('is-reached', top <= middle);
			});
		});
	}

	function schedule() {
		if (ticking) return;
		ticking = true;
		window.requestAnimationFrame(function() {
			update();
			ticking = false;
		});
	}

	update();
	window.addEventListener('scroll', schedule, { passive: true });
	window.addEventListener('resize', schedule);
	window.addEventListener('load', schedule);
})();
