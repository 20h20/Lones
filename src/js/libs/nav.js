(function($) {
	/////////////////// STICKY ///////////////////
	var $header   = $('header.cbo-header');
	var $upheader = $('.cbo-upheader');
	// Passage en header compact : dès que le bandeau d'information est sorti de l'écran (40 px sans bandeau)
	var SCROLL_TRIGGER = 40;
	function updateScrollTrigger() {
		SCROLL_TRIGGER = $upheader.length ? $upheader.outerHeight() : 40;
	}
	updateScrollTrigger();
	var isCompact = null;
	var stickyTicking = false;

	function updateHeaderOffset() {
		var offset = ($header.length ? $header[0].getBoundingClientRect().height : 160) + 20;
		document.documentElement.style.scrollPaddingTop = offset + 'px';
		document.documentElement.style.setProperty('--header-offset', offset + 'px');
	}

	function updateSticky() {
		stickyTicking = false;
		var compact = window.scrollY > SCROLL_TRIGGER;
		if (compact === isCompact) return;

		isCompact = compact;
		$header.toggleClass('header-scroll', compact);
		updateHeaderOffset();
	}

	$(window).on('scroll.sticky', function() {
		if (stickyTicking) return;
		stickyTicking = true;
		window.requestAnimationFrame(updateSticky);
	});
	$(window).on('resize.headerOffset load.headerOffset', function() {
		updateScrollTrigger();
		updateHeaderOffset();
	});
	updateSticky();

	/////////////////// BURGER MENU ///////////////////
	var $burger    = $('.burger-menu');
	var $headerNav = $('.cbo-nav');
	var mqDesktop  = window.matchMedia('(min-width: 1024px)');

	function closeSubmenus() {
		$headerNav.find('.submenu--open').removeClass('submenu--open').children('a').attr('aria-expanded', 'false');
	}

	function toggleMobileMenu(open) {
		$headerNav.toggleClass('nav--open', open);
		$burger.toggleClass('burger-menu-cross', open)
			.attr('aria-expanded', open)
			.find('.burger-label').text(open ? 'Fermer' : 'Menu');
		$('body').toggleClass('menu--open', open);
		$('html').toggleClass('html--hidden', open);
		if (!open) closeSubmenus();
	}

	$burger.on('click', function() {
		toggleMobileMenu(!$headerNav.hasClass('nav--open'));
	});

	/////////////////// SOUS-MENU MOBILE — DÉPLIANT ///////////////////
	$headerNav.find('li.menu-item-has-children > a').attr('aria-expanded', 'false');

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

	/////////////////// MEGA MENU (desktop) ///////////////////
	var $backdrop     = $('.mega-backdrop');
	var megaDelay;
	var $desktopItems = $('header .menu-item-has-children').filter(function() {
		return !$(this).parent().closest('.menu-item-has-children').length;
	});

	function desktopOpenMenu($li) {
		clearTimeout(megaDelay);
		$desktopItems.removeClass('mega-open').children('a').attr('aria-expanded', 'false');
		$li.addClass('mega-open').children('a').attr('aria-expanded', 'true');
		$backdrop.addClass('backdrop--visible');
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
		if (e.key !== 'Escape') return;

		var $open = $desktopItems.filter('.mega-open');
		if ($open.length) {
			var $parentLink = $open.children('a').first();
			desktopCloseAll();
			$parentLink.focus();
		} else if ($headerNav.hasClass('nav--open')) {
			toggleMobileMenu(false);
			$burger.focus();
		}
	});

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
	mqFooter.addEventListener('change', syncFooterCols);

	$footerCols.on('click', '.title-button', function() {
		var isOpen = $(this).attr('aria-expanded') === 'true';
		$(this).attr('aria-expanded', !isOpen).closest('.footer-col').toggleClass('col--open', !isOpen);
	});
})(jQuery);