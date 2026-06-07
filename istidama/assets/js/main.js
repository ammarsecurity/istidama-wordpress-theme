/**
 * Istidama Theme — Front-end scripts
 */
(function () {
	'use strict';

	/* ---- شاشة التحميل ---- */
	var preloader = document.querySelector('.istidama-preloader');
	if (preloader) {
		window.addEventListener('load', function () {
			preloader.classList.add('is-hidden');
			setTimeout(function () { preloader.style.display = 'none'; }, 600);
		});
		// أمان: إخفاء بعد 5 ثوانٍ مهما حدث.
		setTimeout(function () {
			preloader.classList.add('is-hidden');
		}, 5000);
	}

	document.addEventListener('DOMContentLoaded', function () {

		/* ---- شريط الكوكيز ---- */
		var cookie = document.getElementById('istidamaCookie');
		if (cookie) {
			if (!localStorage.getItem('istidamaCookieAccepted')) {
				setTimeout(function () { cookie.classList.add('is-visible'); }, 1200);
			}
			var acceptBtn = cookie.querySelector('.cookie-accept');
			if (acceptBtn) {
				acceptBtn.addEventListener('click', function () {
					localStorage.setItem('istidamaCookieAccepted', '1');
					cookie.classList.remove('is-visible');
				});
			}
		}

		/* ---- قائمة الجوال ---- */
		var toggle = document.querySelector('.menu-toggle');
		var nav = document.querySelector('.main-navigation');
		var backdrop = document.createElement('div');
		backdrop.className = 'menu-backdrop';
		document.body.appendChild(backdrop);

		function closeMenu() {
			if (!nav) return;
			nav.classList.remove('is-open');
			backdrop.classList.remove('is-open');
			if (toggle) {
				toggle.classList.remove('is-active');
				toggle.setAttribute('aria-expanded', 'false');
			}
		}

		if (toggle && nav) {
			toggle.addEventListener('click', function () {
				var open = nav.classList.toggle('is-open');
				backdrop.classList.toggle('is-open', open);
				toggle.classList.toggle('is-active', open);
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			backdrop.addEventListener('click', closeMenu);
			nav.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					if (link.getAttribute('href') && link.getAttribute('href').indexOf('#') === 0) {
						closeMenu();
					}
				});
			});
		}

		/* ---- تمرير ناعم للروابط الداخلية ---- */
		document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
			anchor.addEventListener('click', function (e) {
				var id = this.getAttribute('href');
				if (id.length < 2) return;
				var target = document.querySelector(id);
				if (target) {
					e.preventDefault();
					var offset = 90;
					var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
					window.scrollTo({ top: top, behavior: 'smooth' });
				}
			});
		});

		/* ---- زر العودة للأعلى ---- */
		var backTop = document.querySelector('.back-to-top');
		if (backTop) {
			window.addEventListener('scroll', function () {
				backTop.classList.toggle('is-visible', window.pageYOffset > 400);
			});
			backTop.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}

		/* ---- ظهور العناصر عند التمرير ---- */
		var revealEls = document.querySelectorAll('.section, .project-card, .post-card, .blog-card, .goal-card, .stat-card');
		revealEls.forEach(function (el) { el.classList.add('reveal'); });

		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			}, { threshold: 0.12 });
			revealEls.forEach(function (el) { observer.observe(el); });
		} else {
			revealEls.forEach(function (el) { el.classList.add('is-visible'); });
		}

		/* ---- عدّادات الإحصائيات ---- */
		var counters = document.querySelectorAll('.stat-number[data-count]');
		function animateCounter(el) {
			var target = parseInt(el.getAttribute('data-count'), 10) || 0;
			var suffix = el.textContent.replace(/[0-9]/g, '').trim();
			var duration = 1800;
			var start = 0;
			var startTime = null;
			function step(ts) {
				if (!startTime) startTime = ts;
				var progress = Math.min((ts - startTime) / duration, 1);
				var eased = 1 - Math.pow(1 - progress, 3);
				var value = Math.floor(eased * target);
				el.textContent = value.toLocaleString('ar-EG') + (suffix ? ' ' + suffix : '');
				if (progress < 1) requestAnimationFrame(step);
				else el.textContent = target.toLocaleString('ar-EG') + (suffix ? ' ' + suffix : '');
			}
			requestAnimationFrame(step);
		}

		if (counters.length && 'IntersectionObserver' in window) {
			var counterObs = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						animateCounter(entry.target);
						counterObs.unobserve(entry.target);
					}
				});
			}, { threshold: 0.5 });
			counters.forEach(function (c) { counterObs.observe(c); });
		}

	});
})();
