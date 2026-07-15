/**
 * カスタマイザーコントロール:
 * - gap（rem）の「デフォルトに戻す」
 * - カラープリセットの適用・保存・削除・初期化
 */
( function ( $ ) {
	'use strict';

	function getColorConfig() {
		return window.atelierColorCustomize || null;
	}

	function getCurrentPalette( config ) {
		var palette = {};
		Object.keys( config.roles ).forEach( function ( role ) {
			var settingId = config.roles[ role ].setting;
			var setting = wp.customize( settingId );
			var fallback = config.roles[ role ].default;
			palette[ role ] = setting ? setting.get() : fallback;
			if ( ! palette[ role ] ) {
				palette[ role ] = fallback;
			}
		} );
		return palette;
	}

	function applyPalette( config, colors ) {
		if ( ! colors ) {
			return;
		}
		Object.keys( config.roles ).forEach( function ( role ) {
			if ( ! Object.prototype.hasOwnProperty.call( colors, role ) ) {
				return;
			}
			var setting = wp.customize( config.roles[ role ].setting );
			if ( setting ) {
				setting.set( colors[ role ] );
			}
		} );
	}

	function readSavedPresets( control ) {
		var raw = control.setting ? control.setting.get() : [];
		if ( typeof raw === 'string' ) {
			try {
				raw = JSON.parse( raw || '[]' );
			} catch ( err ) {
				raw = [];
			}
		}
		if ( ! Array.isArray( raw ) && raw && typeof raw === 'object' ) {
			raw = Object.keys( raw ).map( function ( key ) {
				return raw[ key ];
			} );
		}
		return Array.isArray( raw ) ? raw : [];
	}

	function writeSavedPresets( control, presets ) {
		if ( ! control.setting ) {
			return;
		}
		// 配列のまま渡す（WP が serialize）。失敗時フォールバックで JSON 文字列。
		try {
			control.setting.set( presets );
		} catch ( err ) {
			control.setting.set( JSON.stringify( presets ) );
		}
	}

	function rebuildSelect( $select, config, saved ) {
		var previous = $select.val();
		$select.empty();
		$select.append(
			$( '<option></option>' ).attr( 'value', '' ).text( config.i18n.selectPreset )
		);

		var $builtin = $( '<optgroup></optgroup>' ).attr( 'label', config.i18n.builtinGroup );
		Object.keys( config.builtins ).forEach( function ( key ) {
			var preset = config.builtins[ key ];
			$builtin.append(
				$( '<option></option>' )
					.attr( 'value', 'builtin:' + key )
					.text( preset.label )
			);
		} );
		$select.append( $builtin );

		if ( saved.length ) {
			var $saved = $( '<optgroup></optgroup>' ).attr( 'label', config.i18n.savedGroup );
			saved.forEach( function ( item ) {
				$saved.append(
					$( '<option></option>' )
						.attr( 'value', 'user:' + item.id )
						.text( item.name )
				);
			} );
			$select.append( $saved );
		}

		if ( previous ) {
			$select.val( previous );
		}
	}

	function resolvePresetColors( config, value, saved ) {
		if ( ! value ) {
			return null;
		}
		if ( value.indexOf( 'builtin:' ) === 0 ) {
			var builtinKey = value.slice( 'builtin:'.length );
			return config.builtins[ builtinKey ] ? config.builtins[ builtinKey ].colors : null;
		}
		if ( value.indexOf( 'user:' ) === 0 ) {
			var userId = value.slice( 'user:'.length );
			for ( var i = 0; i < saved.length; i++ ) {
				if ( saved[ i ].id === userId ) {
					return saved[ i ].colors;
				}
			}
		}
		return null;
	}

	function createPresetId() {
		return 'p' + Date.now().toString( 36 ) + Math.random().toString( 36 ).slice( 2, 8 );
	}

	function bindGapRemResets() {
		wp.customize.control.each( function ( control ) {
			if ( ! control || ! control.container || 'atelier_gap_rem' !== control.params.type ) {
				return;
			}

			control.container.on( 'click', '.atelier-gap-rem-control__reset', function ( event ) {
				event.preventDefault();

				var defaultValue = parseFloat( $( this ).attr( 'data-default' ) );
				if ( Number.isNaN( defaultValue ) ) {
					defaultValue = 0.5;
				}

				control.setting.set( defaultValue );
			} );
		} );
	}

	function bindColorPresets() {
		var config = getColorConfig();
		if ( ! config || ! config.roles ) {
			return;
		}

		wp.customize.control.each( function ( control ) {
			if ( ! control || ! control.container || 'atelier_color_presets' !== control.params.type ) {
				return;
			}

			var $root = control.container.find( '.atelier-color-presets' );
			if ( ! $root.length ) {
				return;
			}

			var $select = $root.find( '.atelier-color-presets__select' );
			var $name = $root.find( '.atelier-color-presets__name' );

			function refreshSelect() {
				rebuildSelect( $select, config, readSavedPresets( control ) );
			}

			refreshSelect();

			if ( control.setting ) {
				control.setting.bind( function () {
					refreshSelect();
				} );
			}

			$root.on( 'click', '.atelier-color-presets__apply', function ( event ) {
				event.preventDefault();
				var colors = resolvePresetColors( config, $select.val(), readSavedPresets( control ) );
				if ( colors ) {
					applyPalette( config, colors );
				}
			} );

			$root.on( 'click', '.atelier-color-presets__save', function ( event ) {
				event.preventDefault();
				var name = ( $name.val() || '' ).trim();
				if ( ! name ) {
					window.alert( config.i18n.nameRequired );
					$name.trigger( 'focus' );
					return;
				}

				var saved = readSavedPresets( control );
				if ( saved.length >= config.maxPresets ) {
					window.alert( config.i18n.limitReached.replace( '%d', String( config.maxPresets ) ) );
					return;
				}

				saved.push( {
					id: createPresetId(),
					name: name.slice( 0, 40 ),
					colors: getCurrentPalette( config ),
				} );
				writeSavedPresets( control, saved );
				$name.val( '' );
				refreshSelect();
				$select.val( 'user:' + saved[ saved.length - 1 ].id );
			} );

			$root.on( 'click', '.atelier-color-presets__delete', function ( event ) {
				event.preventDefault();
				var value = $select.val() || '';
				if ( value.indexOf( 'user:' ) !== 0 ) {
					return;
				}
				if ( ! window.confirm( config.i18n.confirmDelete ) ) {
					return;
				}
				var userId = value.slice( 'user:'.length );
				var next = readSavedPresets( control ).filter( function ( item ) {
					return item.id !== userId;
				} );
				writeSavedPresets( control, next );
				refreshSelect();
			} );

			$root.on( 'click', '.atelier-color-presets__reset', function ( event ) {
				event.preventDefault();
				if ( ! window.confirm( config.i18n.confirmReset ) ) {
					return;
				}
				var defaults = {};
				Object.keys( config.roles ).forEach( function ( role ) {
					defaults[ role ] = config.roles[ role ].default;
				} );
				applyPalette( config, defaults );
				$select.val( 'builtin:default' );
			} );
		} );
	}

	wp.customize.bind( 'ready', function () {
		bindGapRemResets();
		bindColorPresets();
	} );
} )( jQuery );
