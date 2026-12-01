/**
 * Growify theme interactions:
 * 1. Accessible mobile navigation drawer
 * 2. Portfolio category filtering
 * 3. Smooth scrolling for intra-page anchors
 * 4. Contact form client-side validation (backing server-side validation)
 * 5. Progressive IntersectionObserver scroll-reveal with safe fallback
 */
(function () {
	'use strict';

	/* -------------------------------------------------------------------------
	   1. Mobile Navigation Drawer
	------------------------------------------------------------------------- */
	const menuToggle = document.querySelector('[data-menu-toggle]');
	const mobileDrawer = document.querySelector('[data-mobile-drawer]');

	if (menuToggle && mobileDrawer) {
		const closeMenu = () => {
			menuToggle.setAttribute('aria-expanded', 'false');
			menuToggle.setAttribute('aria-label', 'Open navigation menu');
			mobileDrawer.hidden = true;
			document.body.classList.remove('nav-open');
		};

		const openMenu = () => {
			menuToggle.setAttribute('aria-expanded', 'true');
			menuToggle.setAttribute('aria-label', 'Close navigation menu');
			mobileDrawer.hidden = false;
			document.body.classList.add('nav-open');
		};

		menuToggle.addEventListener('click', () => {
			const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
			if (expanded) {
				closeMenu();
			} else {
				openMenu();
			}
		});

		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
				closeMenu();
				menuToggle.focus();
			}
		});

		mobileDrawer.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', closeMenu);
		});

		window.addEventListener('resize', () => {
			if (window.innerWidth > 900 && menuToggle.getAttribute('aria-expanded') === 'true') {
				closeMenu();
			}
		});
	}

	/* -------------------------------------------------------------------------
	   2. Portfolio Category Filtering
	------------------------------------------------------------------------- */
	const filterBar = document.querySelector('[data-portfolio-filters]');
	const portfolioGrid = document.querySelector('[data-portfolio-grid]');
	const emptyNotice = document.querySelector('[data-portfolio-empty]');

	if (filterBar && portfolioGrid) {
		const filterButtons = Array.from(filterBar.querySelectorAll('[data-filter]'));
		const projectCards = Array.from(portfolioGrid.querySelectorAll('[data-project-categories]'));

		const applyFilter = (selectedCategory) => {
			let visibleCount = 0;

			filterButtons.forEach((btn) => {
				const isSelected = btn.getAttribute('data-filter') === selectedCategory;
				btn.classList.toggle('is-active', isSelected);
				btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
			});

			projectCards.forEach((card) => {
				const rawCategories = card.getAttribute('data-project-categories') || '';
				const categories = rawCategories.split(/\s+/).filter(Boolean);
				const matches = selectedCategory === 'all' || categories.includes(selectedCategory);

				card.classList.toggle('is-hidden', !matches);
				if (matches) {
					card.classList.add('is-visible');
					visibleCount += 1;
				}
			});

			if (emptyNotice) {
				emptyNotice.hidden = visibleCount > 0;
			}
		};

		filterButtons.forEach((btn) => {
			btn.addEventListener('click', () => {
				const category = btn.getAttribute('data-filter') || 'all';
				applyFilter(category);
			});
		});
	}

	/* -------------------------------------------------------------------------
	   3. Smooth Anchor Scrolling
	------------------------------------------------------------------------- */
	document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
		anchor.addEventListener('click', (event) => {
			const targetId = anchor.getAttribute('href');
			if (!targetId || targetId === '#') {
				return;
			}
			const targetEl = document.querySelector(targetId);
			if (targetEl) {
				event.preventDefault();
				targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});

	/* -------------------------------------------------------------------------
	   4. Contact Form Client-Side Validation
	------------------------------------------------------------------------- */
	const contactForm = document.querySelector('[data-growify-form]');

	if (contactForm) {
		const setError = (fieldName, message) => {
			const input = contactForm.querySelector(`[name="${fieldName}"]`);
			const errorEl = contactForm.querySelector(`[data-error-for="${fieldName}"]`);
			if (input) {
				const wrapper = input.closest('.form-field');
				if (wrapper) {
					wrapper.classList.toggle('has-error', Boolean(message));
				}
				input.setAttribute('aria-invalid', message ? 'true' : 'false');
			}
			if (errorEl) {
				errorEl.textContent = message;
			}
		};

		const validateField = (fieldName) => {
			const input = contactForm.querySelector(`[name="${fieldName}"]`);
			if (!input) {
				return true;
			}
			const value = input.value.trim();

			if (fieldName === 'enquiry_name') {
				if (value.length < 2) {
					setError(fieldName, 'Please enter your name (at least 2 characters).');
					return false;
				}
			}

			if (fieldName === 'enquiry_email') {
				const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if (!emailPattern.test(value)) {
					setError(fieldName, 'Please enter a valid email address.');
					return false;
				}
			}

			if (fieldName === 'enquiry_message') {
				if (value.length < 10) {
					setError(fieldName, 'Please share at least 10 characters about your project.');
					return false;
				}
			}

			setError(fieldName, '');
			return true;
		};

		['enquiry_name', 'enquiry_email', 'enquiry_message'].forEach((name) => {
			const input = contactForm.querySelector(`[name="${name}"]`);
			if (input) {
				input.addEventListener('blur', () => validateField(name));
				input.addEventListener('input', () => {
					if (input.getAttribute('aria-invalid') === 'true') {
						validateField(name);
					}
				});
			}
		});

		contactForm.addEventListener('submit', (event) => {
			const nameOk = validateField('enquiry_name');
			const emailOk = validateField('enquiry_email');
			const messageOk = validateField('enquiry_message');

			if (!nameOk || !emailOk || !messageOk) {
				event.preventDefault();
				const firstInvalid = contactForm.querySelector('[aria-invalid="true"]');
				if (firstInvalid) {
					firstInvalid.focus();
				}
			}
		});
	}

	/* -------------------------------------------------------------------------
	   5. Subtle Progressive Scroll Reveal
	------------------------------------------------------------------------- */
	const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));

	if (revealElements.length > 0 && 'IntersectionObserver' in window) {
		document.documentElement.classList.add('js-reveal-ready');

		const observer = new IntersectionObserver(
			(entries, obs) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{
				threshold: 0.08,
				rootMargin: '0px 0px -30px 0px',
			}
		);

		revealElements.forEach((el) => observer.observe(el));

		// Safety fallback so no element ever stays hidden if observer stalls.
		window.setTimeout(() => {
			revealElements.forEach((el) => el.classList.add('is-visible'));
		}, 1800);
	} else {
		revealElements.forEach((el) => el.classList.add('is-visible'));
	}
})();
