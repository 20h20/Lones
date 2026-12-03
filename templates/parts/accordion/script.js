(function() {
	/* Accordéon : chaque question s'ouvre et se ferme indépendamment.
	   .is-ready active le repli (sans JS, les réponses restent lisibles).
	   La hauteur de la réponse est animée à l'ouverture comme à la fermeture (Web Animations). */
	var roots   = document.querySelectorAll('[data-accordion]:not(.is-ready)');
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var timing  = { duration: 550, easing: 'cubic-bezier(.16, 1, .3, 1)' };

	function toggle(button, open, animate) {
		var item   = button.closest('.accordion-el');
		var answer = document.getElementById(button.getAttribute('aria-controls'));

		button.setAttribute('aria-expanded', open ? 'true' : 'false');

		if (!animate || reduced || !answer || !answer.animate) {
			item.classList.toggle('is-open', open);
			return;
		}

		// Un clic pendant l'animation repart de la hauteur affichée
		var from = answer.offsetHeight;
		if (answer._anim) answer._anim.cancel();

		item.classList.add('is-open');
		var to = open ? answer.scrollHeight : 0;

		answer.style.overflow = 'hidden';
		answer._anim = answer.animate([
			{ height: from + 'px', opacity: open ? 0 : 1 },
			{ height: to + 'px', opacity: open ? 1 : 0 }
		], timing);

		answer._anim.onfinish = function() {
			answer.style.overflow = '';
			answer._anim = null;
			if (!open) item.classList.remove('is-open');
		};
	}

	Array.prototype.forEach.call(roots, function(root) {
		Array.prototype.forEach.call(root.querySelectorAll('.el-question'), function(button) {
			toggle(button, false, false);
			button.addEventListener('click', function() {
				toggle(button, button.getAttribute('aria-expanded') !== 'true', true);
			});
		});
		root.classList.add('is-ready');
	});

	// Lien direct vers une question (#prefixe-123-question) : on l'ouvre
	if (location.hash) {
		var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
		if (target && target.classList.contains('el-question')) toggle(target, true, false);
	}
})();
