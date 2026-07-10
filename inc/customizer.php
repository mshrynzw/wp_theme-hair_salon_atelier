<?php
/**
 * 外観 > カスタマイズ: 店舗情報・ヒーロー・Statement・SNS・予約 URL ほか
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * カスタマイザー登録。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function atelier_customize_register( $wp_customize ) {
	require_once get_theme_file_path( '/inc/customize/class-atelier-customize-gap-rem-control.php' );

	/* -----------------------------------------------------------------
	 * Section: トップページ
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_front_page',
		array(
			'title'       => __( 'トップページ', 'hair-salon-atelier' ),
			'description' => __( 'トップページのレイアウト調整。', 'hair-salon-atelier' ),
			'priority'    => 34,
		)
	);

	$wp_customize->add_setting(
		'atelier_front_gallery_grid_gap',
		array(
			'default'           => atelier_get_default_gap_rem( 'atelier_front_gallery_grid_gap' ),
			'sanitize_callback' => 'atelier_sanitize_front_gallery_grid_gap',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new Atelier_Customize_Gap_Rem_Control(
			$wp_customize,
			'atelier_front_gallery_grid_gap',
			array(
				'label'       => __( 'GALLERY グリッドの gap（rem）', 'hair-salon-atelier' ),
				'default_rem' => atelier_get_default_gap_rem( 'atelier_front_gallery_grid_gap' ),
				'description' => sprintf(
					/* translators: %s: default gap value in rem */
					__( 'デフォルト: %srem。「デフォルトに戻す」ボタンで初期値に戻せます。', 'hair-salon-atelier' ),
					(string) atelier_get_default_gap_rem( 'atelier_front_gallery_grid_gap' )
				),
				'section'     => 'atelier_front_page',
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 3,
					'step' => 0.05,
				),
			)
		)
	);

	/* -----------------------------------------------------------------
	 * Section: GALLERY アーカイブ
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_gallery_archive',
		array(
			'title'       => __( 'GALLERY アーカイブ', 'hair-salon-atelier' ),
			'description' => __( 'GALLERY 一覧ページのレイアウト調整。', 'hair-salon-atelier' ),
			'priority'    => 33,
		)
	);

	$wp_customize->add_setting(
		'atelier_gallery_archive_grid_gap',
		array(
			'default'           => atelier_get_default_gap_rem( 'atelier_gallery_archive_grid_gap' ),
			'sanitize_callback' => 'atelier_sanitize_gallery_archive_grid_gap',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new Atelier_Customize_Gap_Rem_Control(
			$wp_customize,
			'atelier_gallery_archive_grid_gap',
			array(
				'label'       => __( 'GALLERY グリッドの gap（rem）', 'hair-salon-atelier' ),
				'default_rem' => atelier_get_default_gap_rem( 'atelier_gallery_archive_grid_gap' ),
				'description' => sprintf(
					/* translators: %s: default gap value in rem */
					__( 'デフォルト: %srem。「デフォルトに戻す」ボタンで初期値に戻せます。', 'hair-salon-atelier' ),
					(string) atelier_get_default_gap_rem( 'atelier_gallery_archive_grid_gap' )
				),
				'section'     => 'atelier_gallery_archive',
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 3,
					'step' => 0.05,
				),
			)
		)
	);

	/* -----------------------------------------------------------------
	 * Section: ヒーロー
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_hero',
		array(
			'title'       => __( 'フロント: ヒーロー', 'hair-salon-atelier' ),
			'description' => __( 'トップページ上部のメインビジュアル・コピーを設定します。', 'hair-salon-atelier' ),
			'priority'    => 35,
		)
	);

	$hero_settings = array(
		'atelier_hero_eyebrow'   => array(
			'default' => atelier_default( 'atelier_hero_eyebrow' ),
			'label'   => __( '小見出し', 'hair-salon-atelier' ),
			'type'    => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_hero_title_html' => array(
			'default' => atelier_default( 'atelier_hero_title_html' ),
			'label'   => __( '見出し（改行可・<em> 使用可）', 'hair-salon-atelier' ),
			'type'    => 'textarea',
			'sanitize' => 'atelier_sanitize_inline_html',
		),
		'atelier_hero_subtitle'  => array(
			'default' => atelier_default( 'atelier_hero_subtitle' ),
			'label'   => __( 'サブ本文（改行可）', 'hair-salon-atelier' ),
			'type'    => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_hero_cta_primary_label'   => array(
			'default' => atelier_default( 'atelier_hero_cta_primary_label' ),
			'label'   => __( '主 CTA ラベル', 'hair-salon-atelier' ),
			'type'    => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_hero_cta_secondary_label' => array(
			'default' => atelier_default( 'atelier_hero_cta_secondary_label' ),
			'label'   => __( '副 CTA ラベル（GALLERY へのリンク）', 'hair-salon-atelier' ),
			'type'    => 'text',
			'sanitize' => 'sanitize_text_field',
		),
	);
	foreach ( $hero_settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_hero', $id, $cfg );
	}

	$wp_customize->add_setting(
		'atelier_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'atelier_hero_image',
			array(
				'label'     => __( 'ヒーロー画像', 'hair-salon-atelier' ),
				'section'   => 'atelier_hero',
				'mime_type' => 'image',
			)
		)
	);

	/* -----------------------------------------------------------------
	 * Section: サブヒーロー / Statement
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_statement',
		array(
			'title'    => __( 'フロント: サブヒーロー', 'hair-salon-atelier' ),
			'priority' => 36,
		)
	);

	$statement_settings = array(
		'atelier_statement_eyebrow' => array(
			'default'  => atelier_default( 'atelier_statement_eyebrow' ),
			'label'    => __( '小見出し', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_statement_title_html' => array(
			'default'  => atelier_default( 'atelier_statement_title_html' ),
			'label'    => __( '見出し（改行可・<em> 可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'atelier_sanitize_inline_html',
		),
		'atelier_statement_body'    => array(
			'default'  => atelier_default( 'atelier_statement_body' ),
			'label'    => __( '本文（改行1つで改行、空行で余白）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $statement_settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_statement', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: 店舗情報（フッターおよび予約 CTA に共通利用）
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_shop',
		array(
			'title'       => __( '店舗情報', 'hair-salon-atelier' ),
			'description' => __( 'フッター・予約 CTA・モーダルで使う住所・電話・営業時間など。', 'hair-salon-atelier' ),
			'priority'    => 37,
		)
	);

	$shop_settings = array(
		'atelier_shop_zip'      => array(
			'default'  => atelier_default( 'atelier_shop_zip' ),
			'label'    => __( '郵便番号', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_shop_address'  => array(
			'default'  => atelier_default( 'atelier_shop_address' ),
			'label'    => __( '住所（改行可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_shop_phone'    => array(
			'default'  => atelier_default( 'atelier_shop_phone' ),
			'label'    => __( '電話番号（表示用）', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_shop_email'    => array(
			'default'  => atelier_default( 'atelier_shop_email' ),
			'label'    => __( 'メールアドレス', 'hair-salon-atelier' ),
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		),
		'atelier_shop_hours'    => array(
			'default'  => atelier_default( 'atelier_shop_hours' ),
			'label'    => __( '営業時間（改行可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_shop_hours_short'    => array(
			'default'  => atelier_default( 'atelier_shop_hours_short' ),
			'label'    => __( '営業時間（1行短縮版・CTA / モーダル用）', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_shop_owner'    => array(
			'default'  => atelier_default( 'atelier_shop_owner' ),
			'label'    => __( '店主', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_shop_access'   => array(
			'default'  => atelier_default( 'atelier_shop_access' ),
			'label'    => __( 'アクセス（改行可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_shop_tagline'  => array(
			'default'  => atelier_default( 'atelier_shop_tagline' ),
			'label'    => __( 'フッターのタグライン', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_shop_map_embed_url'   => array(
			'default'  => atelier_default( 'atelier_shop_map_embed_url' ),
			'label'    => __( 'Google マップ埋め込み URL（iframe の src）', 'hair-salon-atelier' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
	);
	foreach ( $shop_settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_shop', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: SNS
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_sns',
		array(
			'title'    => __( 'SNS', 'hair-salon-atelier' ),
			'priority' => 38,
		)
	);

	$sns_settings = array(
		'atelier_sns_instagram_url' => array(
			'default'  => atelier_default( 'atelier_sns_instagram_url' ),
			'label'    => 'Instagram URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'atelier_sns_twitter_url' => array(
			'default'  => atelier_default( 'atelier_sns_twitter_url' ),
			'label'    => 'X (Twitter) URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'atelier_sns_youtube_url' => array(
			'default'  => atelier_default( 'atelier_sns_youtube_url' ),
			'label'    => 'YouTube URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
	);
	foreach ( $sns_settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_sns', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: 予約
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_reserve',
		array(
			'title'       => __( '予約', 'hair-salon-atelier' ),
			'description' => __( '予約モーダルから飛ばす外部予約サービスのリンクを設定します。', 'hair-salon-atelier' ),
			'priority'    => 39,
		)
	);

	$reserve_settings = array(
		'atelier_reserve_hotpepper_url' => array(
			'default'  => atelier_default( 'atelier_reserve_hotpepper_url' ),
			'label'    => __( 'HOT PEPPER Beauty URL', 'hair-salon-atelier' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'atelier_sns_line_url' => array(
			'default'  => atelier_default( 'atelier_sns_line_url' ),
			'label'    => __( 'LINE 公式アカウント URL', 'hair-salon-atelier' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'atelier_reserve_subtitle' => array(
			'default'  => atelier_default( 'atelier_reserve_subtitle' ),
			'label'    => __( '予約モーダル サブ文', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_reserve_cta_lead' => array(
			'default'  => atelier_default( 'atelier_reserve_cta_lead' ),
			'label'    => __( '予約 CTA セクション リード文（改行可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $reserve_settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_reserve', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: フッター
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'atelier_footer',
		array(
			'title'    => __( 'フッター', 'hair-salon-atelier' ),
			'priority' => 40,
		)
	);

	atelier_customize_add(
		$wp_customize,
		'atelier_footer',
		'atelier_footer_copyright',
		array(
			'default'  => atelier_default( 'atelier_footer_copyright' ),
			'label'    => __( 'コピーライト表記', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);
	atelier_customize_add(
		$wp_customize,
		'atelier_footer',
		'atelier_footer_privacy_url',
		array(
			'default'  => atelier_default( 'atelier_footer_privacy_url' ),
			'label'    => __( 'プライバシーポリシー URL', 'hair-salon-atelier' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		)
	);
}
add_action( 'customize_register', 'atelier_customize_register' );

/**
 * gap（rem）のデフォルト値を取得する。
 *
 * @param string $default_key atelier_default() のキー。
 * @return float
 */
function atelier_get_default_gap_rem( $default_key ) {
	$raw = atelier_default( $default_key );
	if ( ! is_numeric( $raw ) ) {
		return 0.5;
	}

	return round( max( 0.0, min( 3.0, (float) $raw ) ), 2 );
}

/**
 * gap（rem）のサニタイズ。0〜3rem にクランプし、小数第2位まで。
 *
 * @param mixed  $value       入力値。
 * @param string $default_key atelier_default() のキー。
 * @return float
 */
function atelier_sanitize_gap_rem_for_key( $value, $default_key ) {
	$default = atelier_get_default_gap_rem( $default_key );
	if ( ! is_numeric( $value ) ) {
		return $default;
	}

	$gap = (float) $value;
	return round( max( 0.0, min( 3.0, $gap ) ), 2 );
}

/**
 * トップページ GALLERY gap 用サニタイズ。
 *
 * @param mixed $value 入力値。
 * @return float
 */
function atelier_sanitize_front_gallery_grid_gap( $value ) {
	return atelier_sanitize_gap_rem_for_key( $value, 'atelier_front_gallery_grid_gap' );
}

/**
 * GALLERY アーカイブ gap 用サニタイズ。
 *
 * @param mixed $value 入力値。
 * @return float
 */
function atelier_sanitize_gallery_archive_grid_gap( $value ) {
	return atelier_sanitize_gap_rem_for_key( $value, 'atelier_gallery_archive_grid_gap' );
}

/**
 * gap（rem）のサニタイズ（トップページ GALLERY 向けエイリアス）。
 *
 * @param mixed $value 入力値。
 * @return float
 */
function atelier_sanitize_gap_rem( $value ) {
	return atelier_sanitize_front_gallery_grid_gap( $value );
}

/**
 * theme_mod から gap（rem）を取得する。
 *
 * @param string $setting_id  設定 ID。
 * @param string $default_key atelier_default() のキー。
 * @return float
 */
function atelier_get_gap_rem_theme_mod( $setting_id, $default_key ) {
	$raw = get_theme_mod( $setting_id, atelier_default( $default_key ) );
	return atelier_sanitize_gap_rem_for_key( $raw, $default_key );
}

/**
 * トップページ GALLERY グリッド gap のデフォルト値（rem）。
 *
 * @return float
 */
function atelier_get_default_front_gallery_grid_gap_rem() {
	return atelier_get_default_gap_rem( 'atelier_front_gallery_grid_gap' );
}

/**
 * トップページ GALLERY グリッドの gap（rem）。
 *
 * @return float
 */
function atelier_get_front_gallery_grid_gap_rem() {
	return atelier_get_gap_rem_theme_mod( 'atelier_front_gallery_grid_gap', 'atelier_front_gallery_grid_gap' );
}

/**
 * GALLERY アーカイブ グリッドの gap（rem）。
 *
 * @return float
 */
function atelier_get_gallery_archive_grid_gap_rem() {
	return atelier_get_gap_rem_theme_mod( 'atelier_gallery_archive_grid_gap', 'atelier_gallery_archive_grid_gap' );
}

/**
 * トップページ GALLERY グリッド用 CSS 変数のインラインスタイル。
 *
 * @return string
 */
function atelier_get_front_gallery_grid_gap_css() {
	$gap = atelier_get_front_gallery_grid_gap_rem();
	return ':root { --atelier-gallery-grid-gap: ' . $gap . 'rem; }';
}

/**
 * GALLERY アーカイブ グリッド用 CSS 変数のインラインスタイル。
 *
 * @return string
 */
function atelier_get_gallery_archive_grid_gap_css() {
	$gap = atelier_get_gallery_archive_grid_gap_rem();
	return ':root { --atelier-gallery-archive-grid-gap: ' . $gap . 'rem; }';
}

/**
 * カスタマイザープレビューで gap をライブ反映する。
 */
function atelier_customize_preview_init() {
	$preview_path = get_theme_file_path( '/assets/js/customize-preview.js' );
	if ( ! file_exists( $preview_path ) ) {
		return;
	}

	wp_enqueue_script(
		'atelier-customize-preview',
		get_theme_file_uri( '/assets/js/customize-preview.js' ),
		array( 'customize-preview', 'jquery' ),
		(string) filemtime( $preview_path ),
		true
	);
}
add_action( 'customize_preview_init', 'atelier_customize_preview_init' );

/**
 * サイト基本情報のカスタムロゴコントロール文言を調整する。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function atelier_customize_site_identity_logo( $wp_customize ) {
	$control = $wp_customize->get_control( 'custom_logo' );
	if ( ! $control ) {
		return;
	}

	$control->label       = atelier_get_custom_logo_label();
	$control->description = __( '透明背景の PNG または SVG を推奨します。ロゴを設定した場合、サイトのタイトルとキャッチフレーズは非表示になります。', 'hair-salon-atelier' );
}
add_action( 'customize_register', 'atelier_customize_site_identity_logo', 20 );

/**
 * 設定 + コントロールを 1 行で登録するヘルパー。
 *
 * @param WP_Customize_Manager       $wp_customize Manager。
 * @param string                     $section      Section ID。
 * @param string                     $setting_id   Setting ID。
 * @param array<string, mixed>       $cfg          default / label / type / sanitize。
 */
function atelier_customize_add( $wp_customize, $section, $setting_id, $cfg ) {
	$default  = isset( $cfg['default'] ) ? $cfg['default'] : '';
	$type     = isset( $cfg['type'] ) ? (string) $cfg['type'] : 'text';
	$label    = isset( $cfg['label'] ) ? (string) $cfg['label'] : $setting_id;
	$sanitize = isset( $cfg['sanitize'] ) && is_callable( $cfg['sanitize'] ) ? $cfg['sanitize'] : 'sanitize_text_field';

	$wp_customize->add_setting(
		$setting_id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
		)
	);
	$wp_customize->add_control(
		$setting_id,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}

/**
 * <em> と <br> のみ許可するサニタイズ。
 *
 * @param string $value 入力値。
 * @return string
 */
function atelier_sanitize_inline_html( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}
	return wp_kses(
		$value,
		array(
			'em' => array(),
			'br' => array(),
		)
	);
}

/**
 * ヒーローのタイトル HTML（改行をそのまま <br> に）。
 *
 * @return string sanitize 済み HTML。
 */
function atelier_get_hero_title_html() {
	$raw = (string) get_theme_mod( 'atelier_hero_title_html', atelier_default( 'atelier_hero_title_html' ) );
	$raw = atelier_sanitize_inline_html( $raw );
	return nl2br( $raw );
}

/**
 * Statement タイトル HTML。
 *
 * @return string
 */
function atelier_get_statement_title_html() {
	$raw = (string) get_theme_mod( 'atelier_statement_title_html', atelier_default( 'atelier_statement_title_html' ) );
	$raw = atelier_sanitize_inline_html( $raw );
	return nl2br( $raw );
}

/**
 * Statement 本文の生テキストを HTML に変換（sample-html と同様に 1 段落 + nl2br）。
 *
 * @param string $raw 改行入り本文。
 * @return string sanitize 済み HTML。
 */
function atelier_format_statement_body_html( $raw ) {
	$raw = (string) $raw;
	if ( '' === trim( $raw ) ) {
		return '';
	}
	return '<p>' . nl2br( esc_html( $raw ) ) . '</p>';
}

/**
 * Statement 本文（1連改行 → <br>、空行 → 余白）。
 *
 * @return string
 */
function atelier_get_statement_body_html() {
	$raw = (string) get_theme_mod( 'atelier_statement_body', atelier_default( 'atelier_statement_body' ) );
	return atelier_format_statement_body_html( $raw );
}

/**
 * ヒーロー画像属性（未設定時は sample-html のローカル参照）。
 *
 * @return array{url: string, alt: string}
 */
function atelier_get_hero_image_attrs() {
	$default_url = esc_url( get_theme_file_uri( '/images/hero-default.webp' ) );
	$default_alt = __( 'ATELIER のヘアサロン イメージビジュアル', 'hair-salon-atelier' );
	return atelier_get_image_attrs(
		(int) get_theme_mod( 'atelier_hero_image', 0 ),
		$default_url,
		$default_alt
	);
}

/**
 * 住所の <br> 入り表示用。郵便番号があれば先頭に付ける。
 *
 * @return string sanitize 済み HTML。
 */
function atelier_get_shop_address_html() {
	$zip     = trim( (string) get_theme_mod( 'atelier_shop_zip', atelier_default( 'atelier_shop_zip' ) ) );
	$address = (string) get_theme_mod( 'atelier_shop_address', atelier_default( 'atelier_shop_address' ) );
	$out     = '';
	if ( '' !== $zip ) {
		$out .= '〒' . esc_html( $zip ) . '<br />';
	}
	$out .= nl2br( esc_html( $address ) );
	return $out;
}
