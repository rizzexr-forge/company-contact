( function ( blocks, element, blockEditor ) {
	blocks.registerBlockType( 'company/contact-form', {
		edit: function () {
			return element.createElement( 'div', blockEditor.useBlockProps(), 'Contact Form' );
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );