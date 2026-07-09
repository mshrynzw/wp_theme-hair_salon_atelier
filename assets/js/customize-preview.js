/**
 * カスタマイザープレビュー: GALLERY gap のライブ反映。
 */
( function ( $ ) {
	var gapBindings = {
		atelier_front_gallery_grid_gap: '--atelier-gallery-grid-gap',
		atelier_gallery_archive_grid_gap: '--atelier-gallery-archive-grid-gap',
	};

	Object.keys( gapBindings ).forEach( function ( settingId ) {
		wp.customize( settingId, function ( setting ) {
			setting.bind( function ( value ) {
				var gap = parseFloat( value );
				if ( Number.isNaN( gap ) ) {
					gap = 0.5;
				}
				document.documentElement.style.setProperty( gapBindings[ settingId ], gap + 'rem' );
			} );
		} );
	} );
} )( jQuery );
