(() => {
	const options = document.querySelector('[data-tadl-options]');
	if (!options) return;

	const form = options.querySelector('[data-tadl-form]');
	const links = Array.from(options.querySelectorAll('[data-tadl-section]'));
	const panels = Array.from(options.querySelectorAll('[data-tadl-panel]'));
	const choices = Array.from(form.querySelectorAll('input[type="radio"], input[type="checkbox"]'));
	const dirty = form.querySelector('[data-tadl-dirty]');
	const referer = form.elements.namedItem('_wp_http_referer');

	function showPanel() {
		const selected = links.find(link => link.hash === window.location.hash) || links[0];
		for (const link of links) {
			if (link === selected) {
				link.setAttribute('aria-current', 'location');
			} else {
				link.removeAttribute('aria-current');
			}
		}
		for (const panel of panels) {
			panel.hidden = panel.id !== selected.hash.slice(1);
		}
	}

	function showChanges() {
		dirty.hidden = !choices.some(choice => choice.checked !== choice.defaultChecked);
	}

	for (const link of links) {
		link.addEventListener('click', event => {
			if (event.button !== 0 || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
			event.preventDefault();
			if (window.location.hash !== link.hash) {
				window.history.pushState(null, '', link.hash);
			}
			showPanel();
		});
	}

	form.addEventListener('change', showChanges);
	form.addEventListener('submit', () => {
		const selected = links.find(link => link.getAttribute('aria-current') === 'location');
		if (referer && selected) {
			referer.value = referer.value.split('#')[0] + selected.hash;
		}
	});
	window.addEventListener('hashchange', showPanel);
	window.addEventListener('pageshow', showChanges);

	options.dataset.tadlEnhanced = '';
	showPanel();
	showChanges();
})();
