/**
 * Nocturne Press — Accessible Progressive Enhancement (Vanilla ES6+, zero jQuery)
 */
(() => {
	'use strict';

	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const THEME_STORAGE_KEY = 'nocturne_press_theme';

	/**
	 * Dark / Light (Alabaster) edition toggle persisted in localStorage.
	 */
	const initThemeToggle = () => {
		const toggleBtn = document.querySelector('[data-np-theme-toggle]');
		const iconEl = document.querySelector('[data-np-theme-icon]');
		if (!toggleBtn) {
			return;
		}

		const applyTheme = (mode) => {
			if (mode === 'light') {
				document.documentElement.setAttribute('data-np-theme', 'light');
				toggleBtn.setAttribute('aria-pressed', 'true');
				if (iconEl) iconEl.textContent = '\u2600';
			} else {
				document.documentElement.removeAttribute('data-np-theme');
				toggleBtn.setAttribute('aria-pressed', 'false');
				if (iconEl) iconEl.textContent = '\u263E';
			}
		};

		try {
			const saved = window.localStorage.getItem(THEME_STORAGE_KEY);
			if (saved === 'light') {
				applyTheme('light');
			}
		} catch (e) {
			// Ignore storage errors in restricted contexts.
		}

		toggleBtn.addEventListener('click', () => {
			const isLight = document.documentElement.getAttribute('data-np-theme') === 'light';
			const nextMode = isLight ? 'dark' : 'light';
			applyTheme(nextMode);
			try {
				window.localStorage.setItem(THEME_STORAGE_KEY, nextMode);
			} catch (e) {
				// Ignore storage errors.
			}
		});
	};

	/**
	 * Accessible mobile menu drawer toggle with Escape key support.
	 */
	const initMobileMenu = () => {
		const toggleBtn = document.querySelector('[data-np-menu-toggle]');
		const drawer = document.getElementById('np-mobile-menu');
		if (!toggleBtn || !drawer) {
			return;
		}

		const setOpen = (open) => {
			drawer.hidden = !open;
			toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		};

		toggleBtn.addEventListener('click', () => {
			const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
			setOpen(!isOpen);
		});

		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && !drawer.hidden) {
				setOpen(false);
				toggleBtn.focus();
			}
		});
	};

	/**
	 * Single-article reading progress bar.
	 */
	const initReadingProgress = () => {
		if (!document.body.classList.contains('single-post')) {
			return;
		}

		const wrapper = document.createElement('div');
		wrapper.className = 'np-reading-progress';
		wrapper.setAttribute('aria-hidden', 'true');

		const bar = document.createElement('div');
		bar.className = 'np-reading-progress__bar';
		wrapper.appendChild(bar);
		document.body.prepend(wrapper);

		let ticking = false;
		const updateBar = () => {
			const docHeight = document.documentElement.scrollHeight - window.innerHeight;
			const progress = docHeight > 0 ? Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100)) : 0;
			bar.style.width = `${progress.toFixed(1)}%`;
			ticking = false;
		};

		window.addEventListener(
			'scroll',
			() => {
				if (!ticking) {
					window.requestAnimationFrame(updateBar);
					ticking = true;
				}
			},
			{ passive: true }
		);
		updateBar();
	};

	/**
	 * Accessible back-to-top button.
	 */
	const initBackToTop = () => {
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'np-back-to-top';
		btn.setAttribute('aria-label', 'Back to top');
		btn.textContent = '\u2191';
		document.body.appendChild(btn);

		let ticking = false;
		const toggleVisibility = () => {
			if (window.scrollY > 420) {
				btn.classList.add('is-visible');
			} else {
				btn.classList.remove('is-visible');
			}
			ticking = false;
		};

		window.addEventListener(
			'scroll',
			() => {
				if (!ticking) {
					window.requestAnimationFrame(toggleVisibility);
					ticking = true;
				}
			},
			{ passive: true }
		);

		btn.addEventListener('click', () => {
			window.scrollTo({
				top: 0,
				behavior: prefersReducedMotion ? 'auto' : 'smooth',
			});
		});
	};

	document.addEventListener('DOMContentLoaded', () => {
		initThemeToggle();
		initMobileMenu();
		initReadingProgress();
		initBackToTop();
	});
})();
