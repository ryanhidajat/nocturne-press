/**
 * Nocturne Press — Lightweight Progressive Enhancement (Vanilla ES6+, zero jQuery)
 */
(() => {
	'use strict';

	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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
	 * Accessible back-to-top button for long magazine issues & portfolio pages.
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
		initReadingProgress();
		initBackToTop();
	});
})();
