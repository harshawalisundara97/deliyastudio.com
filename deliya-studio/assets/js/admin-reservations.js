( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.deliya-photo-select-btn' ).forEach( function ( button ) {
			button.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var wrapper = button.closest( '.deliya-photo-slot' );
				var input   = wrapper.querySelector( '.deliya-photo-id-input' );
				var preview = wrapper.querySelector( '.deliya-photo-preview' );

				var frame = wp.media( {
					title: 'Select Photo',
					multiple: false,
					library: { type: 'image' },
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					input.value = attachment.id;
					preview.innerHTML = '<img src="' + attachment.url + '" style="max-width:150px;height:auto;display:block;">';
					button.textContent = 'Replace Photo';
				} );

				frame.open();
			} );
		} );
	} );
}() );
