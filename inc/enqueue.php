<?php
/**
 * CSS / JS / Google Fonts の読み込み
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * Google Fonts（sample-html と同じ4書体）を登録のみ。実際の enqueue は CSS の依存として行う。
 */
function atelier_register_google_fonts() {
	$font_url = add_query_arg(
		array(
			'family'  => implode(
				'&family=',
				array(
					rawurlencode( 'Cormorant Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400' ),
					rawurlencode( 'Zen Old Mincho:wght@200;300;400;500;600;700;900' ),
					rawurlencode( 'Zen Kaku Gothic New:wght@300;400;500' ),
					rawurlencode( 'EB Garamond:ital,wght@0,400;0,500;1,400' ),
				)
			),
			'display' => 'swap',
		),
		'https://fonts.googleapis.com/css2'
	);
	wp_register_style( 'atelier-google-fonts', $font_url, array(), null );
}
add_action( 'wp_enqueue_scripts', 'atelier_register_google_fonts', 5 );

/**
 * Google Fonts に preconnect を入れる。
 *
 * @param array<int, string> $urls          リソース URL の配列。
 * @param string             $relation_type 関係タイプ。
 * @return array<int, mixed>
 */
function atelier_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}
	if ( ! wp_style_is( 'atelier-google-fonts', 'enqueued' ) ) {
		return $urls;
	}
	$urls[] = array(
		'href' => 'https://fonts.googleapis.com',
	);
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);
	return $urls;
}
add_filter( 'wp_resource_hints', 'atelier_resource_hints', 10, 2 );

/**
 * Vite ビルド成果物（CSS / JS）を読み込む。
 * - CSS は Google Fonts に依存させる（フォント定義が先に読まれるように）。
 * - JS は footer 読込 + type="module" にする。
 */
function atelier_enqueue_assets() {
	wp_enqueue_style( 'wp-block-library' );

	$css_path = get_theme_file_path( '/dist/css/app.css' );
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'atelier-app',
			get_theme_file_uri() . '/dist/css/app.css',
			array( 'atelier-google-fonts', 'wp-block-library' ),
			(string) filemtime( $css_path )
		);
	} else {
		wp_enqueue_style(
			'atelier-google-fonts-fallback',
			'',
			array( 'atelier-google-fonts' ),
			null
		);
	}

	$js_path = get_theme_file_path( '/dist/js/theme.js' );
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'atelier-main',
			get_theme_file_uri() . '/dist/js/theme.js',
			array(),
			(string) filemtime( $js_path ),
			true
		);
		wp_localize_script(
			'atelier-main',
			'atelierThemeColors',
			atelier_get_theme_colors_for_js()
		);
	}

	if ( wp_style_is( 'atelier-app', 'enqueued' ) ) {
		$color_css = atelier_get_color_palette_css();
		if ( '' !== $color_css ) {
			wp_add_inline_style( 'atelier-app', $color_css );
		}
	}

	if ( is_front_page() && wp_style_is( 'atelier-app', 'enqueued' ) ) {
		wp_add_inline_style( 'atelier-app', atelier_get_front_gallery_grid_gap_css() );
	}

	if ( is_post_type_archive( 'gallery_item' ) && wp_style_is( 'atelier-app', 'enqueued' ) ) {
		wp_add_inline_style( 'atelier-app', atelier_get_gallery_archive_grid_gap_css() );
	}
}
add_action( 'wp_enqueue_scripts', 'atelier_enqueue_assets', 20 );

/**
 * 出力タグに type="module" を付与（Vite の出力は ESM）。
 *
 * @param string $tag    スクリプトタグ。
 * @param string $handle ハンドル名。
 * @return string
 */
function atelier_script_loader_tag( $tag, $handle ) {
	if ( 'atelier-main' !== $handle ) {
		return $tag;
	}
	if ( false !== strpos( $tag, ' type=' ) ) {
		$tag = preg_replace( '/ type=(["\']).*?\1/', ' type="module"', $tag );
	} else {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'atelier_script_loader_tag', 10, 2 );
