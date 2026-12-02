(function (wp) {
	const { createElement } = wp.element;
	const { useBlockProps } = wp.blockEditor;
	const { Notice } = wp.components;
	const { __ } = wp.i18n;
	const { ServerSideRender = wp.serverSideRender } = wp.serverSideRender;

	function emptySearch() {
		return createElement(
			Notice,
			{ status: 'info', isDismissible: false },
			__('Library search is hidden. Change it in Appearance → TADL Options.', 'tadl')
		);
	}

	wp.blocks.registerBlockType('tadl/library-search', {
		edit() {
			return createElement(
				'div',
				useBlockProps(),
				createElement(ServerSideRender, {
					block: 'tadl/library-search',
					EmptyResponsePlaceholder: emptySearch
				})
			);
		},
		save() {
			return null;
		}
	});
})(window.wp);
