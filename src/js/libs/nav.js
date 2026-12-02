(function($) {
	/////////////////// STICKY ///////////////////
	var stickyTicking = false;
	var $header = $('header.cbo-header');
	var surheaderH = $('.cbo-surheader').outerHeight() || 40;

	function updateHeaderOffset() {
		var h = $header.length ? $header[0].getBoundingClientRect().height : 160;
		document.documentElement.style.scrollPaddingTop = (h + 20) + 'px';
		document.documentElement.style.setProperty('--header-offset', (h + 20) + 'px');
	}

	function updateSticky() {
		if (window.scrollY > surheaderH) {
			$header.addClass('header-scroll');
		} else {
			$header.removeClass('header-scroll');
		}
		updateHeaderOffset();
		stickyTicking = false;
	}
	$(window).on('scroll.sticky', function() {
		if (!stickyTicking) {
			window.requestAnimationFrame(updateSticky);
			stickyTicking = true;
		}
	});
	$(window).on('resize.headerOffset load', updateHeaderOffset);
	updateSticky();

	/////////////////// BURGER MENU ///////////////////
	var $burger = $('.burger-menu');
	var $headerNav = $('.cbo-nav');

	$burger.on('click', function() {
		var isOpen = $headerNav.hasClass('nav--open');
		$headerNav.toggleClass('nav--open');
		$burger.toggleClass('burger-menu-cross');
		$('body').toggleClass('menu--open');
		$('html').toggleClass('html--hidden');
		$burger.attr('aria-expanded', !isOpen);
		$burger.find('.burger-label').text(isOpen ? 'Menu' : 'Fermer');
	});

	/////////////////// SOUS-MENU MOBILE — DÉPLIANT ///////////////////
	var mqDesktop = window.matchMedia('(min-width: 1024px)');

	$headerNav.on('click.mobileSubmenu', 'li.menu-item-has-children > a', function(e) {
		if (mqDesktop.matches) return;
		e.preventDefault();

		var $li    = $(this).parent();
		var isOpen = $li.hasClass('submenu--open');

		// Un seul sous-menu ouvert par niveau
		$li.siblings('.submenu--open').removeClass('submenu--open').children('a').attr('aria-expanded', 'false');
		$li.toggleClass('submenu--open', !isOpen);
		$(this).attr('aria-expanded', !isOpen);
	});

	// Fermeture du menu : on replie tout
	$burger.on('click.submenuReset', function() {
		if (!$headerNav.hasClass('nav--open')) {
			$headerNav.find('.submenu--open').removeClass('submenu--open').children('a').attr('aria-expanded', 'false');
		}
	});

	/////////////////// MEGA MENU (desktop) ///////////////////
	var $backdrop     = $('.mega-backdrop');
	var megaDelay;
	// Uniquement les liens de premier niveau : les éléments à sous-menu à l'intérieur du méga menu
	// ne doivent pas « voler » l'état ouvert du menu parent (sinon le flou disparaît à leur survol)
	var $desktopItems = $('header .menu-item-has-children').filter(function() {
		return !$(this).parent().closest('.menu-item-has-children').length;
	});

	// Init aria-expanded sur les liens parents
	$desktopItems.children('a').attr('aria-expanded', 'false');

	function desktopOpenMenu($li) {
		clearTimeout(megaDelay);
		$desktopItems.removeClass('mega-open').children('a').attr('aria-expanded', 'false');
		$li.addClass('mega-open').children('a').attr('aria-expanded', 'true');
		$backdrop.addClass('backdrop--visible'); // flou sur le site dès qu'un sous-menu s'ouvre
	}

	function desktopCloseMenu($li) {
		$li.removeClass('mega-open').children('a').attr('aria-expanded', 'false');
		if (!$desktopItems.filter('.mega-open').length) {
			$backdrop.removeClass('backdrop--visible');
		}
	}

	function desktopCloseAll() {
		$desktopItems.removeClass('mega-open').children('a').attr('aria-expanded', 'false');
		$backdrop.removeClass('backdrop--visible');
	}

	// Souris
	$desktopItems.on('mouseenter', function() {
		if (!mqDesktop.matches) return;
		desktopOpenMenu($(this));
	}).on('mouseleave', function() {
		if (!mqDesktop.matches) return;
		var $li = $(this);
		megaDelay = setTimeout(function() {
			desktopCloseMenu($li);
		}, 120);
	});

	// Clavier : focusin ouvre, focusout ferme si le focus sort du <li> entier
	$desktopItems.on('focusin', function() {
		if (!mqDesktop.matches) return;
		desktopOpenMenu($(this));
	}).on('focusout', function() {
		if (!mqDesktop.matches) return;
		var li = this;
		setTimeout(function() {
			if (!li.contains(document.activeElement)) {
				desktopCloseMenu($(li));
			}
		}, 0);
	});

	$backdrop.on('click', function() {
		desktopCloseAll();
	});

	$(document).on('keydown', function(e) {
		if (e.key === 'Escape') {
			var $open = $desktopItems.filter('.mega-open');
			if ($open.length) {
				var $parentLink = $open.children('a').first();
				desktopCloseAll();
				$parentLink.focus();
			}
		}
	});

	/////////////////// MEGA MENU — SIDEBAR PANEL SWITCH ///////////////////
	function switchMegaPanel($sidebarItem) {
		if (!mqDesktop.matches) return;
		var $container = $sidebarItem.closest('.mega-container');
		var panelId    = $sidebarItem.data('panel');
		$container.find('.sidebar-item').removeClass('is-active');
		$sidebarItem.addClass('is-active');
		$container.find('.mega-panel').removeClass('is-active');
		$container.find('#' + panelId).addClass('is-active');
	}

	$headerNav.on('mouseenter', '.sidebar-item', function() {
		switchMegaPanel($(this));
	});

	$headerNav.on('focusin', '.sidebar-item .sidebar-link', function() {
		switchMegaPanel($(this).closest('.sidebar-item'));
	});

	/////////////////// MEGA MENU : HAUTEUR DE LA CARTE PUSH ///////////////////
	// La carte de droite prend toute la hauteur du méga menu, moins sa marge en haut et en bas
	// (marge lue dans la mise en page : écart entre le haut du menu et le haut de la carte)
	function syncMegaPush() {
		$('header .megamenu').each(function() {
			var menu = $(this).children('.sub-menu')[0];
			var push = $(this).children('.megamenu-push')[0];
			if (!menu || !push) return;

			push.style.height = push.style.minHeight = '';
			if (!mqDesktop.matches) return;

			var gap = push.offsetTop - menu.offsetTop;
			push.style.minHeight = '0';
			push.style.height = (menu.offsetHeight - gap * 2) + 'px';
		});
	}
	syncMegaPush();
	$(window).on('load resize', syncMegaPush);









	/////////////////// FOOTER : COLONNES REPLIABLES (mobile) ///////////////////
	var mqFooter    = window.matchMedia('(min-width: 768px)');
	var $footerCols = $('.cbo-footer .footer-col').has('.col-content');

	function syncFooterCols() {
		$footerCols.each(function() {
			var $col    = $(this);
			var $title  = $col.children('.col-title');
			var $button = $title.children('.title-button');

			if (mqFooter.matches) {
				if ($button.length) $title.text($button.children('.title-text').text());
				$col.removeClass('col--open');
			} else if (!$button.length) {
				$button = $('<button type="button" class="title-button" aria-expanded="false"></button>')
					.attr('aria-controls', $col.children('.col-content').attr('id'))
					.append($('<span class="title-text"></span>').text($title.text().trim()))
					.append('<i class="icon icon--chevron title-icon" aria-hidden="true"></i>');
				$title.empty().append($button);
			}
		});
	}
	syncFooterCols();
	if (mqFooter.addEventListener) mqFooter.addEventListener('change', syncFooterCols);
	else mqFooter.addListener(syncFooterCols);

	$footerCols.on('click', '.title-button', function() {
		var isOpen = $(this).attr('aria-expanded') === 'true';
		$(this).attr('aria-expanded', !isOpen).closest('.footer-col').toggleClass('col--open', !isOpen);
	});
})(jQuery);