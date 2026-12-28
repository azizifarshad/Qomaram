(function () {
	'use strict';

	function mountQomaramSwiper(sliderEl, config) {
		if (!sliderEl || sliderEl.dataset.qomaramInitialized === '1') {
			return;
		}
		if (typeof window.Swiper === 'function') {
			new window.Swiper(sliderEl, config);
			sliderEl.dataset.qomaramInitialized = '1';
		} else if (
			window.elementorFrontend &&
			window.elementorFrontend.utils &&
			window.elementorFrontend.utils.swiper
		) {
			var AsyncSwiper = window.elementorFrontend.utils.swiper;
			new AsyncSwiper(sliderEl, config).then(function () {
				sliderEl.dataset.qomaramInitialized = '1';
			});
		}
	}

	function initQomaramSliders() {
		var sliders = document.querySelectorAll('.qomaram-martyrs-swiper');
		sliders.forEach(function (sliderEl) {
			var prevSelector = sliderEl.getAttribute('data-prev');
			var nextSelector = sliderEl.getAttribute('data-next');
			var desktopCols = parseInt(sliderEl.getAttribute('data-desktop-cols') || '2', 10);
			var tabletCols = parseInt(sliderEl.getAttribute('data-tablet-cols') || '2', 10);
			if (!desktopCols || desktopCols < 1) {
				desktopCols = 2;
			}
			if (!tabletCols || tabletCols < 1) {
				tabletCols = 2;
			}
			mountQomaramSwiper(sliderEl, {
				slidesPerView: 1,
				spaceBetween: 16,
				watchOverflow: true,
				observer: true,
				observeParents: true,
				navigation: {
					prevEl: prevSelector || undefined,
					nextEl: nextSelector || undefined
				},
				breakpoints: {
					640: {
						slidesPerView: tabletCols,
						spaceBetween: 18
					},
					1025: {
						slidesPerView: desktopCols,
						spaceBetween: 20
					}
				}
			});
		});

		var heroSliders = document.querySelectorAll('.qomaram-hero-swiper');
		heroSliders.forEach(function (heroEl) {
			var prevSel = heroEl.getAttribute('data-prev');
			var nextSel = heroEl.getAttribute('data-next');
			var pagSel = heroEl.getAttribute('data-pagination');
			mountQomaramSwiper(heroEl, {
				slidesPerView: 1,
				spaceBetween: 16,
				watchOverflow: true,
				observer: true,
				observeParents: true,
				autoplay: {
					delay: 5500,
					disableOnInteraction: true,
					pauseOnMouseEnter: true
				},
				navigation: {
					prevEl: prevSel || undefined,
					nextEl: nextSel || undefined
				},
				pagination: pagSel ? {
					el: pagSel,
					clickable: true
				} : undefined
			});
		});
	}

	function initQomaramServiceCards() {
		var isMobileOrTouch = window.matchMedia && window.matchMedia('(max-width: 900px), (hover: none)').matches;
		if (!isMobileOrTouch) {
			return;
		}
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var cards = document.querySelectorAll('.elementor-element-8fe9e40 .elementor-widget-image');
		if (!cards.length) {
			return;
		}

		cards.forEach(function (card, idx) {
			if (card.dataset.qomaramServiceBound === '1') {
				return;
			}
			card.dataset.qomaramServiceBound = '1';

			var rect = card.getBoundingClientRect();
			if (rect.top > window.innerHeight * 0.92) {
				card.classList.add('qomaram-service-init');
				card.style.transitionDelay = ((idx % 3) * 60) + 'ms';
			} else {
				card.classList.add('qomaram-service-revealed');
			}

			var link = card.querySelector('a');
			if (link) {
				link.addEventListener('touchstart', function () {
					card.classList.add('qomaram-service-pressed');
				}, { passive: true });
				link.addEventListener('touchend', function () {
					card.classList.remove('qomaram-service-pressed');
				}, { passive: true });
				link.addEventListener('touchcancel', function () {
					card.classList.remove('qomaram-service-pressed');
				}, { passive: true });
			}
		});

		if ('IntersectionObserver' in window) {
			var revealObserver = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.remove('qomaram-service-init');
						entry.target.classList.add('qomaram-service-revealed');
						revealObserver.unobserve(entry.target);
					}
				});
			}, { threshold: 0.15 });

			var focusObserver = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('qomaram-service-inview');
					} else {
						entry.target.classList.remove('qomaram-service-inview');
					}
				});
			}, { rootMargin: '-28% 0px -28% 0px', threshold: 0.2 });

			cards.forEach(function (card) {
				if (card.classList.contains('qomaram-service-init')) {
					revealObserver.observe(card);
				}
				focusObserver.observe(card);
			});
		}
	}

	function initAllQomaramWidgets() {
		initQomaramSliders();
		initQomaramServiceCards();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAllQomaramWidgets);
	} else {
		initAllQomaramWidgets();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', initAllQomaramWidgets);
	}
})();
