/**
 * Al Ahmad Trailer - Main JavaScript
 */
(function () {
	'use strict';

	const d = document;
	const data = window.aatData || {};

	/* Mobile Menu */
	const toggle = d.querySelector('.aat-mobile-toggle');
	const mobileMenu = d.querySelector('.aat-mobile-menu');

	if (toggle && mobileMenu) {
		toggle.addEventListener('click', function () {
			const open = mobileMenu.classList.toggle('active');
			toggle.setAttribute('aria-expanded', open);
			mobileMenu.setAttribute('aria-hidden', !open);
		});
	}

	/* Sticky Header + hero glass mode */
	const headerEl = d.getElementById('site-header');
	const navbar = d.querySelector('.aat-navbar');
	const navSolid = d.body.classList.contains('aat-nav-solid');
	if (navbar) {
		window.addEventListener('scroll', function () {
			const scrolled = window.scrollY > 60;
			navbar.classList.toggle('scrolled', scrolled);
			if (headerEl && headerEl.classList.contains('aat-header-hero')) {
				if (navSolid) {
					headerEl.classList.add('is-scrolled');
				} else {
					headerEl.classList.toggle('is-scrolled', scrolled);
				}
			}
		}, { passive: true });

		if (navSolid && headerEl) {
			headerEl.classList.add('is-scrolled');
		}
	}

	/* Hero slideshow – trailer, crane, pickup */
	const heroCinematic = d.querySelector('.aat-hero-cinematic');
	if (heroCinematic) {
		const slides = heroCinematic.querySelectorAll('.aat-hero-slide');
		const tabs = heroCinematic.querySelectorAll('[data-hero-slide]');
		const contentPanels = heroCinematic.querySelectorAll('[data-hero-content]');
		const counterCurrent = heroCinematic.querySelector('.aat-hero-counter-current');
		const autoplayMs = parseInt(heroCinematic.getAttribute('data-hero-autoplay'), 10) || 6500;
		let current = 0;
		let slideTimer;
		let isAnimating = false;

		function padSlideNum(num) {
			return num < 10 ? '0' + num : String(num);
		}

		function resetTabProgress() {
			tabs.forEach(function (tab) {
				const bar = tab.querySelector('.aat-hero-tab-progress');
				if (bar) {
					bar.style.animation = 'none';
					bar.offsetHeight; // reflow
					bar.style.animation = '';
				}
			});
			if (tabs[current]) {
				tabs[current].style.setProperty('--tab-duration', (autoplayMs / 1000) + 's');
			}
		}

		function animateContent(index) {
			contentPanels.forEach(function (panel) {
				const panelIndex = parseInt(panel.getAttribute('data-hero-content'), 10);
				panel.classList.remove('is-entering', 'is-leaving');
				if (panelIndex === index) {
					panel.classList.add('is-active', 'is-entering');
					setTimeout(function () {
						panel.classList.remove('is-entering');
					}, 700);
				} else {
					panel.classList.remove('is-active');
				}
			});
		}

		function goToSlide(index, fromAutoplay) {
			if (!slides.length || index === current || isAnimating) {
				return;
			}
			isAnimating = true;

			const prevPanel = contentPanels[current];
			if (prevPanel) {
				prevPanel.classList.add('is-leaving');
				prevPanel.classList.remove('is-active');
			}

			slides[current].classList.remove('is-active');
			if (tabs[current]) {
				tabs[current].classList.remove('is-active');
				tabs[current].setAttribute('aria-selected', 'false');
			}

			current = index;

			slides[current].classList.add('is-active');
			if (tabs[current]) {
				tabs[current].classList.add('is-active');
				tabs[current].setAttribute('aria-selected', 'true');
			}

			if (counterCurrent) {
				counterCurrent.textContent = padSlideNum(current + 1);
			}

			setTimeout(function () {
				if (prevPanel) {
					prevPanel.classList.remove('is-leaving');
				}
				animateContent(current);
				isAnimating = false;
			}, 280);

			if (!fromAutoplay) {
				startAutoplay();
			} else {
				resetTabProgress();
			}
		}

		function nextSlide() {
			goToSlide((current + 1) % slides.length, true);
		}

		function startAutoplay() {
			clearInterval(slideTimer);
			resetTabProgress();
			slideTimer = setInterval(nextSlide, autoplayMs);
		}

		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				const index = parseInt(tab.getAttribute('data-hero-slide'), 10);
				if (isNaN(index)) {
					return;
				}
				goToSlide(index, false);
			});
		});

		/* Initial content animation */
		if (contentPanels[0]) {
			contentPanels[0].classList.add('is-entering');
			setTimeout(function () {
				contentPanels[0].classList.remove('is-entering');
			}, 900);
		}

		if (slides.length > 1) {
			startAutoplay();
		}
	}

	/* Hero entrance animations (non-slider elements) */
	const heroItems = heroCinematic
		? heroCinematic.querySelectorAll('.aat-animate-item:not(.visible)')
		: d.querySelectorAll('.aat-animate-item');
	if (heroItems.length) {
		setTimeout(function () {
			heroItems.forEach(function (el) { el.classList.add('visible'); });
		}, 150);
	}

	/* Fade Up Animations */
	const fadeEls = d.querySelectorAll('.aat-fade-up');
	if (fadeEls.length && 'IntersectionObserver' in window) {
		const observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

		fadeEls.forEach(function (el) { observer.observe(el); });
	} else {
		fadeEls.forEach(function (el) { el.classList.add('visible'); });
	}

	/* Counter Animation */
	const counters = d.querySelectorAll('[data-counter]');
	if (counters.length && 'IntersectionObserver' in window) {
		const counterObs = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				const el = entry.target;
				const target = parseInt(el.getAttribute('data-counter'), 10);
				const suffix = el.textContent.replace(/[0-9]/g, '');
				let current = 0;
				const step = Math.ceil(target / 60);
				const timer = setInterval(function () {
					current += step;
					if (current >= target) {
						current = target;
						clearInterval(timer);
					}
					el.textContent = current.toLocaleString() + suffix;
				}, 30);
				counterObs.unobserve(el);
			});
		}, { threshold: 0.5 });
		counters.forEach(function (c) { counterObs.observe(c); });
	}

	/* Parallax Hero */
	const parallax = d.querySelector('[data-parallax]');
	if (parallax && window.matchMedia('(min-width: 768px)').matches) {
		window.addEventListener('scroll', function () {
			parallax.style.transform = 'translateY(' + (window.scrollY * 0.3) + 'px)';
		}, { passive: true });
	}

	/* Fleet Filters */
	const fleetGrid = d.getElementById('fleet-grid');
	const searchInput = d.getElementById('fleet-search');
	const typeFilter = d.getElementById('fleet-type-filter');
	const availFilter = d.getElementById('fleet-availability-filter');
	const noResults = d.getElementById('fleet-no-results');

	function filterFleet() {
		if (!fleetGrid) return;
		const cards = fleetGrid.querySelectorAll('.aat-vehicle-card');
		const search = searchInput ? searchInput.value.toLowerCase() : '';
		const type = typeFilter ? typeFilter.value : '';
		const avail = availFilter ? availFilter.value : '';
		let visible = 0;

		cards.forEach(function (card) {
			const title = card.querySelector('h3') ? card.querySelector('h3').textContent.toLowerCase() : '';
			const cardType = card.getAttribute('data-type') || '';
			const cardAvail = card.querySelector('.aat-availability');
			const availClass = cardAvail ? cardAvail.className.replace('aat-availability aat-availability-', '') : '';

			const matchSearch = !search || title.indexOf(search) !== -1;
			const matchType = !type || cardType === type;
			const matchAvail = !avail || availClass === avail;

			if (matchSearch && matchType && matchAvail) {
				card.classList.remove('hidden');
				visible++;
			} else {
				card.classList.add('hidden');
			}
		});

		if (noResults) {
			noResults.classList.toggle('aat-hidden', visible > 0);
		}
	}

	if (searchInput) searchInput.addEventListener('input', filterFleet);
	if (typeFilter) typeFilter.addEventListener('change', filterFleet);
	if (availFilter) availFilter.addEventListener('change', filterFleet);

	/* Fleet URL type param */
	if (typeFilter) {
		const params = new URLSearchParams(window.location.search);
		const typeParam = params.get('type');
		if (typeParam) {
			typeFilter.value = typeParam.toLowerCase();
			filterFleet();
		}
	}

	/* FAQ Accordion */
	d.querySelectorAll('.aat-faq-pro-question, .aat-faq-question').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			const answer = btn.nextElementSibling;
			const scope = btn.closest('.aat-faq-pro-list') || btn.closest('.aat-svc-faq-list') || btn.closest('.aat-contact-faq-list') || d;

			scope.querySelectorAll('.aat-faq-pro-question, .aat-faq-question').forEach(function (other) {
				if (other !== btn) {
					other.setAttribute('aria-expanded', 'false');
					other.parentElement.classList.remove('active');
					const otherAnswer = other.nextElementSibling;
					if (otherAnswer) otherAnswer.hidden = true;
				}
			});

			btn.setAttribute('aria-expanded', !expanded);
			btn.parentElement.classList.toggle('active', !expanded);
			if (answer) answer.hidden = expanded;
		});
	});

	/* Stagger animation support */
	const staggerEls = d.querySelectorAll('.aat-stagger');
	if (staggerEls.length && 'IntersectionObserver' in window) {
		const staggerObs = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('visible');
					staggerObs.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
		staggerEls.forEach(function (el) { staggerObs.observe(el); });
	}

	/* Home Fleet Type Filter */
	const homeFleetSection = d.querySelector('.aat-fleet-pro');
	if (homeFleetSection) {
		const fleetFilterBtns = homeFleetSection.querySelectorAll('[data-fleet-filter]');
		const fleetCards = homeFleetSection.querySelectorAll('.aat-fleet-pro-card');
		const fleetEmpty = homeFleetSection.querySelector('.aat-fleet-pro-empty');

		function applyHomeFleetFilter(filter) {
			let visible = 0;

			fleetCards.forEach(function (card, index) {
				const cardType = card.getAttribute('data-type') || '';
				const show = filter === 'all' || cardType === filter;

				card.classList.remove('is-filter-visible', 'is-filter-hidden');

				if (show) {
					card.style.setProperty('--fleet-delay', (visible * 60) + 'ms');
					card.classList.add('is-filter-visible');
					visible++;
				} else {
					card.classList.add('is-filter-hidden');
				}
			});

			if (fleetEmpty) {
				fleetEmpty.classList.toggle('aat-hidden', visible > 0);
			}
		}

		fleetFilterBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const filter = btn.getAttribute('data-fleet-filter') || 'all';

				fleetFilterBtns.forEach(function (other) {
					const active = other === btn;
					other.classList.toggle('is-active', active);
					other.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				applyHomeFleetFilter(filter);
			});
		});

		fleetCards.forEach(function (card) {
			card.classList.add('is-filter-visible');
		});
	}

	/* Gallery Tabs */
	const tabs = d.querySelectorAll('.aat-tab');
	tabs.forEach(function (tab) {
		tab.addEventListener('click', function () {
			const target = tab.getAttribute('data-tab');
			tabs.forEach(function (t) {
				t.classList.remove('active');
				t.setAttribute('aria-selected', 'false');
			});
			tab.classList.add('active');
			tab.setAttribute('aria-selected', 'true');

			d.querySelectorAll('.aat-tab-panel').forEach(function (panel) {
				panel.classList.remove('active');
				panel.hidden = true;
			});
			const panel = d.getElementById('tab-' + target);
			if (panel) {
				panel.classList.add('active');
				panel.hidden = false;
			}
		});
	});

	/* Lightbox */
	const lightbox = d.getElementById('aat-lightbox');
	const lightboxImg = d.getElementById('aat-lightbox-img');
	const lightboxClose = d.querySelector('.aat-lightbox-close');

	d.querySelectorAll('[data-lightbox]').forEach(function (item) {
		item.addEventListener('click', function (e) {
			e.preventDefault();
			if (lightbox && lightboxImg) {
				lightboxImg.src = item.href;
				lightboxImg.alt = item.querySelector('img') ? item.querySelector('img').alt : '';
				lightbox.classList.add('active');
				lightbox.setAttribute('aria-hidden', 'false');
			}
		});
	});

	if (lightboxClose && lightbox) {
		lightboxClose.addEventListener('click', function () {
			lightbox.classList.remove('active');
			lightbox.setAttribute('aria-hidden', 'true');
		});
		lightbox.addEventListener('click', function (e) {
			if (e.target === lightbox) {
				lightbox.classList.remove('active');
			}
		});
	}

	/* AJAX Forms */
	function handleForm(form, action) {
		if (!form) return;

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			const msg = form.querySelector('.aat-form-message');
			const btn = form.querySelector('[type="submit"]');
			const formData = new FormData(form);
			formData.append('action', action);
			formData.append('nonce', data.nonce || '');

			if (btn) {
				btn.disabled = true;
				btn.dataset.originalText = btn.textContent;
				btn.textContent = data.strings ? data.strings.sending : 'Sending...';
			}

			if (msg) {
				msg.className = 'aat-form-message';
				msg.textContent = '';
			}

			fetch(data.ajaxUrl || '/wp-admin/admin-ajax.php', {
				method: 'POST',
				body: formData,
				credentials: 'same-origin'
			})
				.then(function (res) { return res.json(); })
				.then(function (response) {
					if (msg) {
						msg.textContent = response.data && response.data.message ? response.data.message : (response.success ? data.strings.success : data.strings.error);
						msg.classList.add(response.success ? 'success' : 'error');
					}
					if (response.success) form.reset();
				})
				.catch(function () {
					if (msg) {
						msg.textContent = data.strings ? data.strings.error : 'Error';
						msg.classList.add('error');
					}
				})
				.finally(function () {
					if (btn) {
						btn.disabled = false;
						btn.textContent = btn.dataset.originalText || 'Submit';
					}
				});
		});
	}

	handleForm(d.getElementById('aat-contact-form'), 'aat_contact_form');
	handleForm(d.getElementById('aat-quote-form'), 'aat_quote_form');
	handleForm(d.getElementById('aat-quick-inquiry'), 'aat_quick_inquiry');

	/* Back to top */
	const backTop = d.getElementById('aat-back-top');
	if (backTop) {
		const toggleBackTop = function () {
			if (window.scrollY > 400) {
				backTop.classList.add('visible');
			} else {
				backTop.classList.remove('visible');
			}
		};

		window.addEventListener('scroll', toggleBackTop, { passive: true });
		toggleBackTop();

		backTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}
})();
