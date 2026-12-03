(function() {
	/* FAQ par catégorie : les pastilles sont des onglets (rôle tab).
	   « Toutes les questions » (data-slug vide, actif par défaut) affiche toutes les catégories à la suite (.faqlist--all) ;
	   une catégorie n'affiche que ses questions. Clic ou flèches ←/→ (Début/Fin) ; l'adresse garde la catégorie (#slug)
	   pour partager un lien direct. Un lien vers une question (#…-question) ouvre sa catégorie. */
	document.querySelectorAll('[data-faqlist]').forEach(function(root) {
		var tabs   = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[role="tabpanel"]'));
		var field  = root.querySelector('[data-faqlist-select]'); // menu déroulant mobile
		if (!tabs.length) return;

		function select(tab, focus, updateHash) {
			var slug = tab.getAttribute('data-slug');
			var shown = tab.getAttribute('aria-controls').split(' ');

			tabs.forEach(function(t) {
				t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
				t.tabIndex = t === tab ? 0 : -1;
			});
			panels.forEach(function(panel) {
				var on = shown.indexOf(panel.id) !== -1;
				panel.hidden = !on;
				panel.classList.toggle('is-entering', on);
			});
			root.classList.toggle('faqlist--all', !slug);
			if (field) field.value = slug;

			if (focus) tab.focus();
			if (updateHash && history.replaceState) {
				history.replaceState(null, '', slug ? '#' + slug : location.pathname + location.search);
			}
		}

		if (field) {
			field.addEventListener('change', function() {
				var tab = tabs.filter(function(t) { return t.getAttribute('data-slug') === field.value; })[0];
				if (tab) select(tab, false, true);
			});
		}

		tabs.forEach(function(tab, index) {
			tab.addEventListener('click', function() {
				if (tab.getAttribute('aria-selected') !== 'true') select(tab, false, true);
			});
			tab.addEventListener('keydown', function(e) {
				var next = null;
				if (e.key === 'ArrowRight') next = tabs[(index + 1) % tabs.length];
				if (e.key === 'ArrowLeft') next = tabs[(index - 1 + tabs.length) % tabs.length];
				if (e.key === 'Home') next = tabs[0];
				if (e.key === 'End') next = tabs[tabs.length - 1];
				if (!next) return;
				e.preventDefault();
				select(next, true, true);
			});
		});

		// Catégorie demandée dans l'adresse (#slug). Un lien vers une question reste en vue « Toutes » : elle y est visible.
		var hash = decodeURIComponent(location.hash.slice(1));
		if (!hash) return;
		var initial = tabs.filter(function(t) { return t.getAttribute('data-slug') === hash; })[0];
		if (initial) select(initial, false, false);
	});
})();
