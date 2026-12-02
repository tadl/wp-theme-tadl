(() => {
	const nav = document.querySelector('nav.tadl-mega-nav');
	const disclosure = nav?.querySelector('.tadl-mega-disclosure');
	const menuSummary = disclosure?.querySelector(':scope > summary');
	if (!menuSummary) return;

	const entries = Array.from(disclosure.querySelectorAll('.tadl-mega-items > details.tadl-mega-item'), item => ({
		item,
		summary: item.querySelector(':scope > summary'),
	})).filter(entry => entry.summary);
	const desktop = window.matchMedia('(min-width: 992px)');
	const hoverDesktop = window.matchMedia('(min-width: 992px) and (any-hover: hover) and (any-pointer: fine)');
	let hoverEntry;
	let closeTimer;

	function closeEntry(entry) {
		if (hoverEntry === entry) {
			window.clearTimeout(closeTimer);
			hoverEntry = null;
		}
		entry.item.open = false;
	}

	function closeOtherEntries(current) {
		entries.forEach(entry => {
			if (entry !== current && entry.item.open) closeEntry(entry);
		});
	}

	function scheduleHoverClose(entry) {
		if (hoverEntry !== entry) return;
		window.clearTimeout(closeTimer);
		closeTimer = window.setTimeout(() => {
			if (hoverEntry === entry && !entry.item.matches(':hover') && !entry.item.contains(document.activeElement)) {
				closeEntry(entry);
			}
		}, 180);
	}

	function collapseMenu() {
		if (disclosure.contains(document.activeElement) && document.activeElement !== menuSummary) {
			menuSummary.focus({ preventScroll: true });
		}
		closeOtherEntries();
		disclosure.open = false;
	}

	function updateLayout() {
		if (desktop.matches) {
			disclosure.open = true;
			if (document.activeElement === menuSummary) entries[0]?.summary.focus({ preventScroll: true });
		} else {
			collapseMenu();
		}
	}

	entries.forEach(entry => {
		entry.summary.addEventListener('pointerenter', event => {
			if (!hoverDesktop.matches || event.pointerType === 'touch' || entry.item.open) return;
			// Keep a focused link in another open panel usable while the pointer moves.
			const focusedLink = entries.some(other => other.item.open && other.item.contains(document.activeElement) &&
				document.activeElement !== other.summary);
			if (focusedLink) return;
			closeOtherEntries(entry);
			hoverEntry = entry;
			entry.item.open = true;
		});
		entry.item.addEventListener('pointerenter', () => {
			if (hoverEntry === entry) window.clearTimeout(closeTimer);
		});
		entry.item.addEventListener('pointerleave', () => scheduleHoverClose(entry));

		entry.summary.addEventListener('click', event => {
			if (event.detail > 0 && hoverEntry === entry && entry.item.open) {
				// The first pointer click keeps the section open after hover exposed it.
				event.preventDefault();
				window.clearTimeout(closeTimer);
				hoverEntry = null;
			}
		});
		entry.item.addEventListener('toggle', () => {
			if (entry.item.open) closeOtherEntries(entry);
			else if (hoverEntry === entry) closeEntry(entry);
		});
		entry.item.addEventListener('focusout', event => {
			if (!event.relatedTarget || entry.item.contains(event.relatedTarget)) return;
			if (hoverEntry === entry) scheduleHoverClose(entry);
			// An inline mobile panel must stay in place until the next summary is activated.
			else if (desktop.matches) closeEntry(entry);
		});
	});

	disclosure.addEventListener('toggle', event => {
		if (event.target !== disclosure || disclosure.open) return;
		if (desktop.matches) disclosure.open = true;
		else closeOtherEntries();
	});

	document.addEventListener('click', event => {
		if (nav.contains(event.target) || !disclosure.open) return;
		if (!desktop.matches) {
			collapseMenu();
			return;
		}
		const focusedEntry = entries.find(entry => entry.item.open && entry.item.contains(document.activeElement));
		if (focusedEntry) focusedEntry.summary.focus({ preventScroll: true });
		closeOtherEntries();
	});

	document.addEventListener('keydown', event => {
		if (event.key !== 'Escape' || event.defaultPrevented || !disclosure.open) return;
		const openEntry = entries.find(entry => entry.item.open);
		const withinMenu = nav.contains(event.target);
		if (openEntry) {
			if (openEntry.item.contains(document.activeElement)) openEntry.summary.focus({ preventScroll: true });
			closeEntry(openEntry);
		} else if (!desktop.matches && withinMenu) {
			collapseMenu();
		} else {
			return;
		}
		if (withinMenu) event.preventDefault();
	});

	desktop.addEventListener('change', updateLayout);
	nav.setAttribute('data-tadl-mega-ready', '');
	updateLayout();
})();
