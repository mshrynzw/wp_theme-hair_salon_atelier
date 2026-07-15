/**
 * カスタマイザープレビュー: GALLERY gap / カラー / WebGL 水面のライブ反映。
 */
( function ( $ ) {
	'use strict';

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

	function applyWaterColors( partial ) {
		if ( window.__atelierWater && typeof window.__atelierWater.setColors === 'function' ) {
			window.__atelierWater.setColors( partial );
			return;
		}
		window.atelierThemeColors = Object.assign( {}, window.atelierThemeColors || {}, partial );
	}

	var colorConfig = window.atelierColorPreview || null;
	if ( colorConfig && colorConfig.roles ) {
		Object.keys( colorConfig.roles ).forEach( function ( role ) {
			var meta = colorConfig.roles[ role ];
			wp.customize( meta.setting, function ( setting ) {
				setting.bind( function ( value ) {
					var hex = value || meta.default;
					( meta.css || [] ).forEach( function ( cssVar ) {
						document.documentElement.style.setProperty( cssVar, hex );
					} );

					if ( role === 'water' ) {
						applyWaterColors( { water: hex } );
					}
					if ( role === 'seabed' ) {
						applyWaterColors( { seabed: hex } );
					}
				} );
			} );
		} );
	}
} )( jQuery );
