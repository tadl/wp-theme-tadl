(() => {
	const link = document.querySelector('.tadl-footer .tadl-footer-bottom a[href="#top"]');
	if (!link) return;

	const label = document.createElement('span');
	label.className = 'screen-reader-text';
	label.append(...link.childNodes);
	link.append(label);
	link.classList.add('tadl-back-to-top', 'is-floating');

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	let updatePending = false;

	function updateVisibility() {
		const distance = document.documentElement.scrollHeight - window.innerHeight;
		const pastThreshold = distance > 0 && window.scrollY >= distance * 0.1;
		link.hidden = !pastThreshold && document.activeElement !== link;
	}

	function scheduleUpdate() {
		if (updatePending) return;
		updatePending = true;
		window.requestAnimationFrame(() => {
			updatePending = false;
			updateVisibility();
		});
	}

	link.addEventListener('click', event => {
		if (event.button !== 0 || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
		event.preventDefault();

		const top = document.getElementById('top') || document.body;
		if (!top.hasAttribute('tabindex')) top.tabIndex = -1;
		top.focus({ preventScroll: true });
		window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
	});

	link.addEventListener('blur', scheduleUpdate);
	window.addEventListener('scroll', scheduleUpdate, { passive: true });
	window.addEventListener('resize', scheduleUpdate);
	window.addEventListener('pageshow', scheduleUpdate);
	if ('ResizeObserver' in window) {
		new ResizeObserver(scheduleUpdate).observe(document.body);
	}
	updateVisibility();
})();
