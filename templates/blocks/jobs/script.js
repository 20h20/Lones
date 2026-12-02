(function() {
	document.querySelectorAll('[data-jobs]').forEach(function(root) {
		var buttons = root.querySelectorAll('[data-filter]');
		var rows    = root.querySelectorAll('.list-el');
		var count   = root.querySelector('[data-count]');

		buttons.forEach(function(button) {
			button.addEventListener('click', function() {
				var filter = button.getAttribute('data-filter');
				var shown  = 0;
				buttons.forEach(function(b) { b.setAttribute('aria-pressed', b === button ? 'true' : 'false'); });
				rows.forEach(function(row) {
					var on = filter === '*' || row.getAttribute('data-team') === filter;
					row.hidden = !on;
					if (on) shown++;
				});
				if (count) count.textContent = shown;
			});
		});
	});
})();
