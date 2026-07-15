<?php
/**
 * サイトカラー（背景・文字）・プリセット・インライン CSS
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * カラーロール定義（setting サフィックス => メタ）。
 *
 * @return array<string, array{label: string, css: list<string>, default: string}>
 */
function atelier_get_color_role_definitions() {
	return array(
		'page_bg'     => array(
			'label'   => __( 'ページ遷移時の背景色', 'hair-salon-atelier' ),
			'css'     => array( '--atelier-page-bg' ),
			'default' => '#d1d8e0',
		),
		'text'        => array(
			'label'   => __( '文字色（メイン）・背景色（ボタン・サロンメニューページ背景）', 'hair-salon-atelier' ),
			'css'     => array( '--color-charcoal' ),
			'default' => '#1a1a1a',
		),
		'text_muted'  => array(
			'label'   => __( '文字色（サブ）', 'hair-salon-atelier' ),
			'css'     => array( '--color-gray' ),
			'default' => '#6a6a6a',
		),
		'surface'     => array(
			'label'   => __( 'STAFFのホバー背景色・モーダル背景色', 'hair-salon-atelier' ),
			'css'     => array( '--color-cream' ),
			'default' => '#f8f6f3',
		),
		'ink'         => array(
			'label'   => __( 'ヘッダーのHPタイトル・フッターの背景色', 'hair-salon-atelier' ),
			'css'     => array( '--color-black' ),
			'default' => '#0a0a0a',
		),
		'on_dark'     => array(
			'label'   => __( '暗い背景上の文字色', 'hair-salon-atelier' ),
			'css'     => array( '--color-white' ),
			'default' => '#fefefe',
		),
		'subtle'      => array(
			'label'   => __( 'ボーダー', 'hair-salon-atelier' ),
			'css'     => array( '--color-gray-light' ),
			'default' => '#c8c8c8',
		),
		'water'       => array(
			'label'   => __( '水面ティント（WebGL）', 'hair-salon-atelier' ),
			'css'     => array(),
			'default' => '#ffffff',
		),
		'seabed'      => array(
			'label'   => __( '海底の色（WebGL）', 'hair-salon-atelier' ),
			'css'     => array(),
			'default' => '#ededed',
		),
	);
}

/**
 * カラー role キー一覧。
 *
 * @return list<string>
 */
function atelier_get_color_role_keys() {
	return array_keys( atelier_get_color_role_definitions() );
}

/**
 * theme_mod 設定 ID（例: atelier_color_page_bg）。
 *
 * @param string $role ロールキー。
 * @return string
 */
function atelier_get_color_setting_id( $role ) {
	return 'atelier_color_' . $role;
}

/**
 * デフォルトパレット（ロール => #rrggbb）。
 *
 * @return array<string, string>
 */
function atelier_get_default_color_palette() {
	$palette = array();
	foreach ( atelier_get_color_role_definitions() as $role => $meta ) {
		$palette[ $role ] = $meta['default'];
	}
	return $palette;
}

/**
 * 組み込みカラープリセット。
 *
 * @return array<string, array{label: string, colors: array<string, string>}>
 */
function atelier_get_builtin_color_presets() {
	$default = atelier_get_default_color_palette();

	return array(
		'default'         => array(
			'label'  => __( 'デフォルト', 'hair-salon-atelier' ),
			'colors' => $default,
		),
		'warm_cream'      => array(
			'label'  => __( 'ウォームクリーム', 'hair-salon-atelier' ),
			'colors' => array(
				'page_bg'    => '#e8e0d4',
				'text'       => '#2c241c',
				'text_muted' => '#7a6e62',
				'surface'    => '#f7f1e8',
				'ink'        => '#1a1410',
				'on_dark'    => '#fefcf8',
				'subtle'     => '#d4c9bb',
				'water'      => '#fff8f0',
				'seabed'     => '#ebe4d8',
			),
		),
		'cool_mist'       => array(
			'label'  => __( 'クールミスト', 'hair-salon-atelier' ),
			'colors' => array(
				'page_bg'    => '#c5d0db',
				'text'       => '#1a2330',
				'text_muted' => '#5a6a7a',
				'surface'    => '#eef2f6',
				'ink'        => '#0d1218',
				'on_dark'    => '#f5f8fb',
				'subtle'     => '#b0bdc9',
				'water'      => '#f0f6ff',
				'seabed'     => '#d5dde6',
			),
		),
		'high_contrast'   => array(
			'label'  => __( 'ハイコントラスト', 'hair-salon-atelier' ),
			'colors' => array(
				'page_bg'    => '#f5f5f5',
				'text'       => '#111111',
				'text_muted' => '#555555',
				'surface'    => '#ffffff',
				'ink'        => '#000000',
				'on_dark'    => '#ffffff',
				'subtle'     => '#cccccc',
				'water'      => '#ffffff',
				'seabed'     => '#eeeeee',
			),
		),
	);
}

/**
 * ユーザープリセットの最大件数。
 *
 * @return int
 */
function atelier_get_color_presets_max() {
	return 12;
}

/**
 * Hex 色を正規化する。無効時は $default。
 *
 * @param mixed  $value   入力。
 * @param string $default フォールバック（#rrggbb）。
 * @return string
 */
function atelier_sanitize_hex_color_value( $value, $default ) {
	$default = atelier_normalize_hex_color( $default );
	if ( ! is_string( $value ) && ! is_numeric( $value ) ) {
		return $default;
	}

	$normalized = atelier_normalize_hex_color( (string) $value );
	if ( '' === $normalized ) {
		return $default;
	}

	return $normalized;
}

/**
 * #rgb / #rrggbb を #rrggbb 小文字に正規化。失敗時は空文字。
 *
 * @param string $color 色文字列。
 * @return string
 */
function atelier_normalize_hex_color( $color ) {
	$color = trim( (string) $color );
	if ( function_exists( 'sanitize_hex_color' ) ) {
		$sanitized = sanitize_hex_color( $color );
		if ( is_string( $sanitized ) && '' !== $sanitized ) {
			$color = $sanitized;
		} else {
			return '';
		}
	}

	if ( preg_match( '/^#([A-Fa-f0-9]{3})$/', $color, $m ) ) {
		$hex = $m[1];
		return strtolower(
			'#' . $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2]
		);
	}

	if ( preg_match( '/^#([A-Fa-f0-9]{6})$/', $color, $m ) ) {
		return '#' . strtolower( $m[1] );
	}

	return '';
}

/**
 * カスタマイザー用: ロール別サニタイズコールバックを返す。
 *
 * @param string $role ロールキー。
 * @return callable
 */
function atelier_get_color_sanitize_callback( $role ) {
	return static function ( $value ) use ( $role ) {
		$defs = atelier_get_color_role_definitions();
		$default = isset( $defs[ $role ]['default'] ) ? $defs[ $role ]['default'] : '#000000';
		return atelier_sanitize_hex_color_value( $value, $default );
	};
}

/**
 * パレット配列をサニタイズ（不明キー除去・欠損はデフォルト）。
 *
 * @param mixed $colors 入力。
 * @return array<string, string>
 */
function atelier_sanitize_color_palette( $colors ) {
	$defaults = atelier_get_default_color_palette();
	if ( ! is_array( $colors ) ) {
		return $defaults;
	}

	$out = array();
	foreach ( $defaults as $role => $default ) {
		$out[ $role ] = isset( $colors[ $role ] )
			? atelier_sanitize_hex_color_value( $colors[ $role ], $default )
			: $default;
	}
	return $out;
}

/**
 * 保存済みユーザープリセット一覧のサニタイズ。
 *
 * @param mixed $value 配列または JSON 文字列。
 * @return list<array{id: string, name: string, colors: array<string, string>}>
 */
function atelier_sanitize_color_presets( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$max   = atelier_get_color_presets_max();
	$out   = array();
	$seen  = array();

	foreach ( $value as $item ) {
		if ( count( $out ) >= $max ) {
			break;
		}
		if ( ! is_array( $item ) ) {
			continue;
		}

		$id = isset( $item['id'] ) ? sanitize_key( (string) $item['id'] ) : '';
		if ( '' === $id || isset( $seen[ $id ] ) ) {
			continue;
		}

		$name = isset( $item['name'] ) ? sanitize_text_field( (string) $item['name'] ) : '';
		$name = function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 40 ) : substr( $name, 0, 40 );
		if ( '' === $name ) {
			continue;
		}

		$colors = isset( $item['colors'] ) ? $item['colors'] : array();
		$out[]  = array(
			'id'     => $id,
			'name'   => $name,
			'colors' => atelier_sanitize_color_palette( $colors ),
		);
		$seen[ $id ] = true;
	}

	return $out;
}

/**
 * theme_mod から現在のパレットを取得。
 *
 * @return array<string, string>
 */
function atelier_get_color_palette() {
	$defaults = atelier_get_default_color_palette();
	$palette  = array();

	foreach ( $defaults as $role => $default ) {
		$setting_id       = atelier_get_color_setting_id( $role );
		$raw              = get_theme_mod( $setting_id, $default );
		$palette[ $role ] = atelier_sanitize_hex_color_value( $raw, $default );
	}

	return $palette;
}

/**
 * 保存済みユーザープリセットを取得。
 *
 * @return list<array{id: string, name: string, colors: array<string, string>}>
 */
function atelier_get_saved_color_presets() {
	$raw = get_theme_mod( 'atelier_color_presets', array() );
	return atelier_sanitize_color_presets( $raw );
}

/**
 * パレット → :root の CSS 変数宣言。
 *
 * デフォルトと同一の場合は空文字を返し、インライン上書きを省略する。
 *
 * @param array<string, string>|null $palette 省略時は現在値。
 * @param bool                       $force   true ならデフォルトでも出力。
 * @return string
 */
function atelier_get_color_palette_css( $palette = null, $force = false ) {
	if ( null === $palette ) {
		$palette = atelier_get_color_palette();
	} else {
		$palette = atelier_sanitize_color_palette( $palette );
	}

	$defaults = atelier_get_default_color_palette();
	$defs     = atelier_get_color_role_definitions();

	if ( ! $force && ! atelier_color_palette_has_css_overrides( $palette, $defaults ) ) {
		return '';
	}

	$declarations = array();

	foreach ( $palette as $role => $hex ) {
		if ( ! isset( $defs[ $role ]['css'] ) || ! is_array( $defs[ $role ]['css'] ) || empty( $defs[ $role ]['css'] ) ) {
			continue;
		}
		foreach ( $defs[ $role ]['css'] as $css_var ) {
			$declarations[] = $css_var . ': ' . $hex;
		}
	}

	if ( empty( $declarations ) ) {
		return '';
	}

	return ':root { ' . implode( '; ', $declarations ) . '; }';
}

/**
 * CSS 変数対象ロールにデフォルトと異なる値があるか。
 *
 * @param array<string, string> $palette  現在パレット。
 * @param array<string, string> $defaults デフォルトパレット。
 * @return bool
 */
function atelier_color_palette_has_css_overrides( $palette, $defaults ) {
	foreach ( atelier_get_color_role_definitions() as $role => $meta ) {
		if ( empty( $meta['css'] ) || ! is_array( $meta['css'] ) ) {
			continue;
		}
		$current  = isset( $palette[ $role ] ) ? $palette[ $role ] : '';
		$expected = isset( $defaults[ $role ] ) ? $defaults[ $role ] : '';
		if ( $current !== $expected ) {
			return true;
		}
	}
	return false;
}

/**
 * フロント JS（WebGL 背景）向けのカラーデータ。
 *
 * @return array{water: string, seabed: string}
 */
function atelier_get_theme_colors_for_js() {
	$palette = atelier_get_color_palette();
	$defaults = atelier_get_default_color_palette();

	return array(
		'water'  => isset( $palette['water'] ) ? $palette['water'] : $defaults['water'],
		'seabed' => isset( $palette['seabed'] ) ? $palette['seabed'] : $defaults['seabed'],
	);
}

/**
 * カスタマイザーにカラーセクションを登録。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function atelier_colors_customize_register( $wp_customize ) {
	require_once get_theme_file_path( '/inc/customize/class-atelier-customize-color-presets-control.php' );

	$wp_customize->add_section(
		'atelier_colors',
		array(
			'title'       => __( 'カラー', 'hair-salon-atelier' ),
			'description' => __( '背景色・文字色・水面／海底色を調整し、気に入った組み合わせをプリセットとして保存できます。', 'hair-salon-atelier' ),
			'priority'    => 32,
		)
	);

	$wp_customize->add_setting(
		'atelier_color_presets',
		array(
			'default'           => array(),
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'atelier_sanitize_color_presets',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new Atelier_Customize_Color_Presets_Control(
			$wp_customize,
			'atelier_color_presets',
			array(
				'label'   => __( 'カラープリセット', 'hair-salon-atelier' ),
				'section' => 'atelier_colors',
				'priority' => 5,
			)
		)
	);

	$priority = 10;
	foreach ( atelier_get_color_role_definitions() as $role => $meta ) {
		$setting_id = atelier_get_color_setting_id( $role );
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $meta['default'],
				'sanitize_callback' => atelier_get_color_sanitize_callback( $role ),
				'transport'         => 'postMessage',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'    => $meta['label'],
					'section'  => 'atelier_colors',
					'priority' => $priority,
				)
			)
		);
		$priority += 10;
	}
}
add_action( 'customize_register', 'atelier_colors_customize_register' );

/**
 * カスタマイザーコントロール用スクリプトへ色データを渡す。
 */
function atelier_colors_customize_controls_enqueue() {
	$controls_js_path = get_theme_file_path( '/assets/js/customize-controls.js' );
	if ( ! file_exists( $controls_js_path ) ) {
		return;
	}

	wp_enqueue_script(
		'atelier-customize-controls',
		get_theme_file_uri( '/assets/js/customize-controls.js' ),
		array( 'jquery', 'customize-controls' ),
		(string) filemtime( $controls_js_path ),
		true
	);

	$controls_css_path = get_theme_file_path( '/assets/css/customize-controls.css' );
	if ( file_exists( $controls_css_path ) ) {
		wp_enqueue_style(
			'atelier-customize-controls',
			get_theme_file_uri( '/assets/css/customize-controls.css' ),
			array( 'customize-controls' ),
			(string) filemtime( $controls_css_path )
		);
	}

	$roles = array();
	foreach ( atelier_get_color_role_definitions() as $role => $meta ) {
		$roles[ $role ] = array(
			'setting' => atelier_get_color_setting_id( $role ),
			'css'     => $meta['css'],
			'default' => $meta['default'],
		);
	}

	wp_localize_script(
		'atelier-customize-controls',
		'atelierColorCustomize',
		array(
			'roles'     => $roles,
			'builtins'  => atelier_get_builtin_color_presets(),
			'maxPresets'=> atelier_get_color_presets_max(),
			'presetsSetting' => 'atelier_color_presets',
			'i18n'      => array(
				'apply'           => __( '適用', 'hair-salon-atelier' ),
				'save'            => __( '現在の組み合わせを保存', 'hair-salon-atelier' ),
				'reset'           => __( '初期化に戻す', 'hair-salon-atelier' ),
				'delete'          => __( '選択中のプリセットを削除', 'hair-salon-atelier' ),
				'namePlaceholder' => __( 'プリセット名（例: 候補A）', 'hair-salon-atelier' ),
				'selectPreset'    => __( 'プリセットを選ぶ', 'hair-salon-atelier' ),
				'builtinGroup'    => __( '組み込み', 'hair-salon-atelier' ),
				'savedGroup'      => __( '保存済み', 'hair-salon-atelier' ),
				'nameRequired'    => __( 'プリセット名を入力してください。', 'hair-salon-atelier' ),
				'limitReached'    => __( '保存できるプリセットは最大 %d 件です。', 'hair-salon-atelier' ),
				'confirmDelete'   => __( 'このプリセットを削除しますか？', 'hair-salon-atelier' ),
				'confirmReset'    => __( 'すべての色を初期値に戻しますか？', 'hair-salon-atelier' ),
			),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'atelier_colors_customize_controls_enqueue' );

/**
 * プレビュー用にカラーバインディングを渡す。
 */
function atelier_colors_customize_preview_localize() {
	$preview_path = get_theme_file_path( '/assets/js/customize-preview.js' );
	if ( ! file_exists( $preview_path ) ) {
		return;
	}

	if ( ! wp_script_is( 'atelier-customize-preview', 'enqueued' ) ) {
		wp_enqueue_script(
			'atelier-customize-preview',
			get_theme_file_uri( '/assets/js/customize-preview.js' ),
			array( 'customize-preview', 'jquery' ),
			(string) filemtime( $preview_path ),
			true
		);
	}

	$roles = array();
	foreach ( atelier_get_color_role_definitions() as $role => $meta ) {
		$roles[ $role ] = array(
			'setting' => atelier_get_color_setting_id( $role ),
			'css'     => $meta['css'],
			'default' => $meta['default'],
		);
	}

	wp_localize_script(
		'atelier-customize-preview',
		'atelierColorPreview',
		array(
			'roles' => $roles,
		)
	);
}
add_action( 'customize_preview_init', 'atelier_colors_customize_preview_localize', 20 );
