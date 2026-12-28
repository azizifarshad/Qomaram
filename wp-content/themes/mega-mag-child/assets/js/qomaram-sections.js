(function () {
	'use strict';

	function initQomaramSliders() {
		var sliders = document.querySelectorAll('.qomaram-martyrs-swiper');
		if (!sliders.length) {
			return;
		}

		sliders.forEach(function (sliderEl) {
			if (sliderEl.dataset.qomaramInitialized === '1') {
				return;
			}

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
			var config = {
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
			};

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
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initQomaramSliders);
	} else {
		initQomaramSliders();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', initQomaramSliders);
	}
})();
