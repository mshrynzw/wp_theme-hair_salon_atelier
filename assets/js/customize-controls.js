/**
 * カスタマイザー: gap（rem）コントロールの「デフォルトに戻す」。
 */
( function ( $ ) {
	wp.customize.bind( 'ready', function () {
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
	} );
} )( jQuery );
