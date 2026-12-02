(function($) {
	function galleryParallax() {
		var pictures = document.querySelectorAll('.cbo-gallery .inner-picture img, .cbo-heroarticle .content-picture img, .cbo-textpicture .textpicture-picture  img, .cbo-herorich .herorich-picture img, .cbo-stackcards .el-picture img, .cbo-adress .picture-frame img, .cbo-blocspicture .el-picture img, .cbo-damier .damier-frame img, .cbo-blocslider .blocslider-picture img, .cbo-steps .picture-inner img');
		if (!pictures.length) return;

		var ticking = false;

		function applyParallax() {
			for (var i = 0; i < pictures.length; i++) {
				var img = pictures[i];
				var rect = img.closest('.inner-picture, .content-picture, .textpicture-picture, .herorich-picture, .el-picture, .picture-frame, .damier-frame, .blocslider-picture, .picture-inner').getBoundingClientRect();
				var center = rect.top + rect.height / 2;
				var offset = (window.innerHeight / 2 - center) * 0.1;
				// Décalage limité à la marge laissée par le zoom (×1.15) : le bord de l'image ne doit jamais apparaître
				var limit = rect.height * 0.15 / 2;
				offset = Math.max(-limit, Math.min(limit, offset));
				img.style.transform = 'scale(1.15) translateY(' + offset + 'px)';
			}
		}

		function scheduleParallax() {
			requestAnimationFrame(function() {
				requestAnimationFrame(applyParallax);
			});
		}

		if (document.readyState === 'complete') {
			scheduleParallax();
		} else {
			$(window).on('load.galleryParallax', scheduleParallax);
		}

		window.addEventListener('scroll', function() {
			if (!ticking) {
			requestAnimationFrame(function() {
				applyParallax();
				ticking = false;
			});
			ticking = true;
			}
		}, { passive: true });
	}
	galleryParallax();

	/* Parallaxe d'éléments entiers : la forme glisse plus vite que le reste de la page */
	function shapeParallax() {
		var shapes = document.querySelectorAll('.cbo-textnumber .textnumber-shape, .cbo-pointlist .pointlist-picture');
		if (!shapes.length) return;
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

		var speed = 0.12;
		var ticking = false;

		function applyParallax() {
			for (var i = 0; i < shapes.length; i++) {
				var shape = shapes[i];
				var rect = shape.parentNode.getBoundingClientRect();
				// Hors écran ou forme masquée (mobile) : rien à calculer
				if (rect.bottom < 0 || rect.top > window.innerHeight || !shape.offsetWidth) continue;
				// Vitesse propre à l'élément via data-parallax-speed, sinon la vitesse par défaut
				var offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * (parseFloat(shape.dataset.parallaxSpeed) || speed);
				shape.style.transform = 'translate3d(0, ' + offset.toFixed(1) + 'px, 0)';
			}
		}

		applyParallax();
		$(window).on('load.shapeParallax resize.shapeParallax', applyParallax);

		window.addEventListener('scroll', function() {
			if (!ticking) {
				requestAnimationFrame(function() {
					applyParallax();
					ticking = false;
				});
				ticking = true;
			}
		}, { passive: true });
	}
	shapeParallax();
})(jQuery);
