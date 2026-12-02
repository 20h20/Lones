(function() {
	/* Ajoute .anim-scroll aux éléments animés quand ils sont à l'écran (et la retire quand ils en sortent).
	   IntersectionObserver : le navigateur signale les entrées/sorties, aucun calcul tant qu'on ne scrolle pas. */
	var elementsToShow = document.querySelectorAll('.slide-up, .slide-down, .slide-right, .slide-left, .scale-up, .scale-down');
	if (!elementsToShow.length) return;

	if (!('IntersectionObserver' in window)) {
		Array.prototype.forEach.call(elementsToShow, function(element) { element.classList.add('anim-scroll'); });
		return;
	}

	var observer = new IntersectionObserver(function(entries) {
		entries.forEach(function(entry) {
			entry.target.classList.toggle('anim-scroll', entry.isIntersecting);
		});
	});

	Array.prototype.forEach.call(elementsToShow, function(element) { observer.observe(element); });
})();
