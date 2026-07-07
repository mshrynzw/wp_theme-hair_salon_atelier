<?php
/**
 * GALLERY: カスタム投稿タイプ gallery_item
 *
 * sample-html のギャラリーは 6 枚固定（g1〜g6）。
 * CPT は単純に「投稿（順序）」で並べ、トップでは menu_order 昇順の先頭 6 件を取り出して
 * 自動で g1〜g6 のクラスを当てる。
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * CPT 登録。
 */
function atelier_register_gallery_item_cpt() {
	$labels = array(
		'name'               => __( 'ギャラリー', 'hair-salon-atelier' ),
		'singular_name'      => __( '作品', 'hair-salon-atelier' ),
		'add_new'            => __( '新規追加', 'hair-salon-atelier' ),
		'add_new_item'       => __( '作品を追加', 'hair-salon-atelier' ),
		'edit_item'          => __( '作品を編集', 'hair-salon-atelier' ),
		'new_item'           => __( '新しい作品', 'hair-salon-atelier' ),
		'view_item'          => __( '作品を表示', 'hair-salon-atelier' ),
		'search_items'       => __( '作品を検索', 'hair-salon-atelier' ),
		'not_found'          => __( '作品が見つかりません', 'hair-salon-atelier' ),
		'not_found_in_trash' => __( 'ゴミ箱に作品はありません', 'hair-salon-atelier' ),
		'all_items'          => __( '作品一覧', 'hair-salon-atelier' ),
		'menu_name'          => __( 'ギャラリー', 'hair-salon-atelier' ),
	);

	register_post_type(
		'gallery_item',
		array(
			'labels'              => $labels,
			'public'              => true,
			'has_archive'         => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-format-gallery',
			'menu_position'       => 21,
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'             => array(
				'slug'       => 'gallery',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'atelier_register_gallery_item_cpt', 0 );

/**
 * ギャラリー CPT のアーカイブスラッグ（リライトルール再生成の判定用）。
 *
 * @return string
 */
function atelier_gallery_archive_slug() {
	return 'gallery';
}

/**
 * テーマ有効化時: ギャラリーアーカイブのリライトルールを更新。
 */
function atelier_gallery_on_switch_theme() {
	flush_rewrite_rules( false );
	update_option( 'atelier_gallery_rewrite_slug', atelier_gallery_archive_slug(), false );
}
add_action( 'after_switch_theme', 'atelier_gallery_on_switch_theme' );

/**
 * スラッグ変更後など、リライトルールが古い場合に 1 回だけ再生成する。
 */
function atelier_gallery_maybe_flush_rewrite_rules() {
	$expected = atelier_gallery_archive_slug();
	$stored   = (string) get_option( 'atelier_gallery_rewrite_slug', '' );
	if ( $expected === $stored ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'atelier_gallery_rewrite_slug', $expected, false );
}
add_action( 'init', 'atelier_gallery_maybe_flush_rewrite_rules', 99 );

/**
 * 投稿メタ: 作品の補足情報。
 */
function atelier_register_gallery_item_post_meta() {
	$keys = array(
		'atelier_gallery_category' => __( 'カテゴリ表記（例: カット × カラー）', 'hair-salon-atelier' ),
		'atelier_gallery_subtitle' => __( 'サブタイトル（オーバーレイ用）', 'hair-salon-atelier' ),
		'atelier_gallery_stylist'  => __( '担当スタイリスト名（表示用）', 'hair-salon-atelier' ),
		'atelier_gallery_menu'     => __( '使用メニュー（表示用）', 'hair-salon-atelier' ),
		'atelier_gallery_object_position' => __( '画像の object-position（例: center 40%）', 'hair-salon-atelier' ),
	);
	foreach ( $keys as $key => $_label ) {
		register_post_meta(
			'gallery_item',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'atelier_register_gallery_item_post_meta' );

/**
 * メタボックス。
 */
function atelier_gallery_item_meta_box() {
	add_meta_box(
		'atelier_gallery_item_meta',
		__( '作品情報', 'hair-salon-atelier' ),
		'atelier_gallery_item_meta_box_render',
		'gallery_item',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'atelier_gallery_item_meta_box' );

/**
 * @param WP_Post $post Post object.
 */
function atelier_gallery_item_meta_box_render( $post ) {
	wp_nonce_field( 'atelier_gallery_item_meta_save', 'atelier_gallery_item_meta_nonce' );

	$fields = array(
		array(
			'key'   => 'atelier_gallery_category',
			'label' => __( 'カテゴリ表記（モーダル上部の小見出し）', 'hair-salon-atelier' ),
			'placeholder' => __( '例: カット × カラー', 'hair-salon-atelier' ),
		),
		array(
			'key'   => 'atelier_gallery_subtitle',
			'label' => __( 'サブタイトル（カードのオーバーレイ）', 'hair-salon-atelier' ),
			'placeholder' => __( '例: カット × ハイライト', 'hair-salon-atelier' ),
		),
		array(
			'key'   => 'atelier_gallery_stylist',
			'label' => __( '担当スタイリスト（表示用テキスト）', 'hair-salon-atelier' ),
			'placeholder' => __( '例: 大橋 凛', 'hair-salon-atelier' ),
		),
		array(
			'key'   => 'atelier_gallery_menu',
			'label' => __( '使用メニュー（表示用テキスト）', 'hair-salon-atelier' ),
			'placeholder' => __( '例: ハイライトカラー + カット', 'hair-salon-atelier' ),
		),
		array(
			'key'   => 'atelier_gallery_object_position',
			'label' => __( '画像 object-position（任意・モーダルでの位置調整）', 'hair-salon-atelier' ),
			'placeholder' => 'center 40%',
		),
	);

	echo '<p class="description" style="margin-top:0;">'
		. esc_html__( '本文（エディタ）はモーダルの説明文に表示されます。アイキャッチに作品写真を設定してください。', 'hair-salon-atelier' )
		. '</p>';
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $fields as $f ) {
		$value = (string) get_post_meta( $post->ID, $f['key'], true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $f['key'] ) . '">' . esc_html( $f['label'] ) . '</label></th><td>';
		echo '<input type="text" id="' . esc_attr( $f['key'] ) . '" name="' . esc_attr( $f['key'] ) . '" class="regular-text" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $f['placeholder'] ) . '" />';
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">'
		. esc_html__( '並び順は「ページ属性 > 順序」で制御します。トップページの GALLERY は順序の昇順で先頭 6 件を g1〜g6 に配置します。', 'hair-salon-atelier' )
		. '</p>';
}

/**
 * @param int $post_id Post ID.
 */
function atelier_gallery_item_meta_save( $post_id ) {
	if ( ! isset( $_POST['atelier_gallery_item_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['atelier_gallery_item_meta_nonce'] ) ),
		'atelier_gallery_item_meta_save'
	) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'gallery_item' !== get_post_type( $post_id ) ) {
		return;
	}

	$keys = array(
		'atelier_gallery_category',
		'atelier_gallery_subtitle',
		'atelier_gallery_stylist',
		'atelier_gallery_menu',
		'atelier_gallery_object_position',
	);
	foreach ( $keys as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_gallery_item', 'atelier_gallery_item_meta_save' );

/**
 * ギャラリーアーカイブ URL。
 *
 * @return string
 */
function atelier_get_gallery_archive_url() {
	$url = get_post_type_archive_link( 'gallery_item' );
	return is_string( $url ) && '' !== $url ? $url : home_url( '/gallery/' );
}

/**
 * カスタマイザー: ギャラリー一覧ページ向け文言。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function atelier_gallery_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'atelier_gallery_archive',
		array(
			'title'    => __( 'ギャラリーページ', 'hair-salon-atelier' ),
			'priority' => 42,
		)
	);

	$wp_customize->add_setting(
		'atelier_gallery_archive_intro',
		array(
			'default'           => atelier_default( 'atelier_gallery_archive_intro' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'atelier_gallery_archive_intro',
		array(
			'label'   => __( '導入文', 'hair-salon-atelier' ),
			'section' => 'atelier_gallery_archive',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'atelier_gallery_customize_register' );

/**
 * フロント GALLERY 用に先頭 6 件を取得。
 *
 * @return WP_Post[]
 */
function atelier_get_gallery_items_front() {
	$q = new WP_Query(
		array(
			'post_type'      => 'gallery_item',
			'posts_per_page' => 6,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
		)
	);
	return $q->posts;
}

/**
 * アーカイブ用：全件取得。
 *
 * @return WP_Post[]
 */
function atelier_get_gallery_items_all() {
	$q = new WP_Query(
		array(
			'post_type'      => 'gallery_item',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
		)
	);
	return $q->posts;
}

/**
 * gallery_item の作品データを表示用配列に整形。
 *
 * @param WP_Post $post 投稿。
 * @return array{
 *   id:int, title:string, category:string, subtitle:string, stylist:string, menu:string,
 *   img_url:string, img_alt:string, object_position:string
 * }
 */
function atelier_format_gallery_item( $post ) {
	$thumb_id = (int) get_post_thumbnail_id( $post->ID );
	$default_url = esc_url( get_theme_file_uri( '/images/gallery-default.svg' ) );
	$img_attrs = atelier_get_image_attrs(
		$thumb_id,
		$default_url,
		(string) $post->post_title
	);
	return array(
		'id'              => (int) $post->ID,
		'title'           => (string) $post->post_title,
		'category'        => (string) get_post_meta( $post->ID, 'atelier_gallery_category', true ),
		'subtitle'        => (string) get_post_meta( $post->ID, 'atelier_gallery_subtitle', true ),
		'stylist'         => (string) get_post_meta( $post->ID, 'atelier_gallery_stylist', true ),
		'menu'            => (string) get_post_meta( $post->ID, 'atelier_gallery_menu', true ),
		'img_url'         => (string) $img_attrs['url'],
		'img_alt'         => (string) $img_attrs['alt'],
		'object_position' => (string) get_post_meta( $post->ID, 'atelier_gallery_object_position', true ),
	);
}
