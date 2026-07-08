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
			'show_in_nav_menus'   => true,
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
 * ギャラリー作品タグ（スタイリストの得意分野と連動）。
 */
function atelier_register_gallery_tag_taxonomy() {
	$labels = array(
		'name'          => __( '作品タグ', 'hair-salon-atelier' ),
		'singular_name' => __( '作品タグ', 'hair-salon-atelier' ),
		'search_items'  => __( 'タグを検索', 'hair-salon-atelier' ),
		'all_items'     => __( 'すべてのタグ', 'hair-salon-atelier' ),
		'edit_item'     => __( 'タグを編集', 'hair-salon-atelier' ),
		'update_item'   => __( 'タグを更新', 'hair-salon-atelier' ),
		'add_new_item'  => __( '新規タグを追加', 'hair-salon-atelier' ),
		'new_item_name' => __( '新しいタグ名', 'hair-salon-atelier' ),
	);

	register_taxonomy(
		'gallery_tag',
		array( 'gallery_item' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => false,
			'public'            => true,
			'query_var'         => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'gallery-tag',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'atelier_register_gallery_tag_taxonomy', 0 );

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
	update_option( 'atelier_gallery_rewrite_version', atelier_gallery_rewrite_version(), false );
}
add_action( 'after_switch_theme', 'atelier_gallery_on_switch_theme' );

/**
 * ギャラリー rewrite ルールのバージョン（タクソノミー追加時にインクリメント）。
 *
 * @return string
 */
function atelier_gallery_rewrite_version() {
	return '3';
}

/**
 * スラッグ変更後など、リライトルールが古い場合に 1 回だけ再生成する。
 */
function atelier_gallery_maybe_flush_rewrite_rules() {
	$expected_slug    = atelier_gallery_archive_slug();
	$expected_version = atelier_gallery_rewrite_version();
	$stored_slug      = (string) get_option( 'atelier_gallery_rewrite_slug', '' );
	$stored_version   = (string) get_option( 'atelier_gallery_rewrite_version', '' );
	if ( $expected_slug === $stored_slug && $expected_version === $stored_version ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'atelier_gallery_rewrite_slug', $expected_slug, false );
	update_option( 'atelier_gallery_rewrite_version', $expected_version, false );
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

	register_post_meta(
		'gallery_item',
		'atelier_gallery_stylist_id',
		array(
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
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

	$stylist_id = (int) get_post_meta( $post->ID, 'atelier_gallery_stylist_id', true );
	$choices    = atelier_get_gallery_stylist_choices( $stylist_id );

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
	echo '<tr><th scope="row"><label for="atelier_gallery_stylist_id">' . esc_html__( '担当スタイリスト', 'hair-salon-atelier' ) . '</label></th><td>';
	echo '<select id="atelier_gallery_stylist_id" name="atelier_gallery_stylist_id">';
	echo '<option value="0">' . esc_html__( '— 未選択 —', 'hair-salon-atelier' ) . '</option>';
	foreach ( $choices as $choice ) {
		printf(
			'<option value="%1$d" %2$s>%3$s</option>',
			(int) $choice['id'],
			selected( $stylist_id, (int) $choice['id'], false ),
			esc_html( (string) $choice['label'] )
		);
	}
	echo '</select>';
	echo '<p class="description">' . esc_html__( '選択すると表示名が自動で入力されます。作品タグは右サイドバーから設定できます。', 'hair-salon-atelier' ) . '</p>';
	echo '</td></tr>';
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

	$stylist_id = isset( $_POST['atelier_gallery_stylist_id'] ) ? absint( wp_unslash( $_POST['atelier_gallery_stylist_id'] ) ) : 0;
	update_post_meta( $post_id, 'atelier_gallery_stylist_id', $stylist_id );
	if ( $stylist_id > 0 ) {
		$display_name = atelier_get_stylist_display_name( $stylist_id );
		if ( '' !== $display_name ) {
			update_post_meta( $post_id, 'atelier_gallery_stylist', $display_name );
		}
	}
}
add_action( 'save_post_gallery_item', 'atelier_gallery_item_meta_save' );

/**
 * ギャラリー作品編集画面のスタイリスト選択肢。
 *
 * @param int $selected_id 現在選択中のユーザー ID。
 * @return array<int, array{id: int, label: string}>
 */
function atelier_get_gallery_stylist_choices( $selected_id = 0 ) {
	$selected_id = absint( $selected_id );
	$by_id       = array();

	foreach ( atelier_get_public_staff() as $user ) {
		$staff = atelier_format_staff( $user );
		$by_id[ (int) $user->ID ] = array(
			'id'    => (int) $user->ID,
			'label' => (string) $staff['name_ja'],
		);
	}

	if ( $selected_id > 0 && ! isset( $by_id[ $selected_id ] ) ) {
		$label = atelier_get_stylist_display_name( $selected_id );
		if ( '' !== $label ) {
			$by_id[ $selected_id ] = array(
				'id'    => $selected_id,
				'label' => $label,
			);
		}
	}

	return array_values( $by_id );
}

/**
 * ラベルからギャラリータグの URL トークン（スラッグ）を取得。
 *
 * @param string $label タグ名（例: ハイライト）。
 * @return string
 */
function atelier_gallery_tag_token( $label ) {
	$label = trim( (string) $label );
	if ( '' === $label ) {
		return '';
	}

	$slug = sanitize_title( $label );
	if ( '' !== $slug ) {
		return $slug;
	}

	return 'tag-' . substr( md5( $label ), 0, 8 );
}

/**
 * 既存タームがあればそのスラッグ、なければ生成トークンを返す。
 *
 * @param string $label タグ名。
 * @return string
 */
function atelier_gallery_tag_token_for_label( $label ) {
	$label = trim( (string) $label );
	if ( '' === $label ) {
		return '';
	}

	$term = get_term_by( 'name', $label, 'gallery_tag' );
	if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
		return (string) $term->slug;
	}

	return atelier_gallery_tag_token( $label );
}

/**
 * ギャラリー絞り込み URL のタグ用クエリキー。
 *
 * WordPress 予約変数 `tag`（投稿タグ）およびタクソノミー `gallery_tag` の
 * query_var と衝突して 404 になるため、専用の別名を使う。
 *
 * @return string
 */
function atelier_gallery_filter_tag_query_var() {
	return 'filter_tag';
}

/**
 * タグトークンを URL 用に正規化する。
 *
 * @param string $token タグ名またはスラッグ。
 * @return string
 */
function atelier_normalize_gallery_tag_token( $token ) {
	$token = trim( rawurldecode( (string) $token ) );
	if ( '' === $token ) {
		return '';
	}

	$term = get_term_by( 'slug', $token, 'gallery_tag' );
	if ( ! ( $term instanceof WP_Term ) || is_wp_error( $term ) ) {
		$term = get_term_by( 'name', $token, 'gallery_tag' );
	}
	if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
		return (string) $term->slug;
	}

	$ascii_slug = sanitize_title( $token );
	if ( '' !== $ascii_slug ) {
		$term = get_term_by( 'slug', $ascii_slug, 'gallery_tag' );
		if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
			return (string) $term->slug;
		}
		return $ascii_slug;
	}

	return atelier_gallery_tag_token( $token );
}

/**
 * ギャラリー絞り込み URL を組み立てる。
 *
 * @param array{stylist_id?: int, tag?: string} $args 絞り込み条件。
 * @return string
 */
function atelier_get_gallery_filter_url( $args = array() ) {
	$base       = atelier_get_gallery_archive_url();
	$stylist_id = isset( $args['stylist_id'] ) ? absint( $args['stylist_id'] ) : 0;
	$tag        = isset( $args['tag'] ) ? atelier_normalize_gallery_tag_token( (string) $args['tag'] ) : '';
	$tag_param  = atelier_gallery_filter_tag_query_var();
	$query_args = array();

	if ( $stylist_id > 0 ) {
		$query_args['stylist'] = (string) $stylist_id;
	}
	if ( '' !== $tag ) {
		$query_args[ $tag_param ] = $tag;
	}

	if ( empty( $query_args ) ) {
		return $base;
	}

	return add_query_arg( $query_args, $base );
}

/**
 * リクエストからギャラリー絞り込み条件を取得。
 *
 * @param array<string, mixed>|null $query クエリ配列（省略時は $_GET）。
 * @return array{stylist_id: int, tag: string}
 */
function atelier_parse_gallery_filter_query( $query = null ) {
	if ( null === $query ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$query = wp_unslash( $_GET );
	}
	if ( ! is_array( $query ) ) {
		$query = array();
	}

	$tag_param  = atelier_gallery_filter_tag_query_var();
	$stylist_id = isset( $query['stylist'] ) ? absint( $query['stylist'] ) : 0;
	$tag_raw    = '';
	if ( isset( $query[ $tag_param ] ) ) {
		$tag_raw = (string) $query[ $tag_param ];
	} elseif ( isset( $query['gallery_tag'] ) ) {
		$tag_raw = (string) $query['gallery_tag'];
	} elseif ( isset( $query['tag'] ) ) {
		$tag_raw = (string) $query['tag'];
	}

	return array(
		'stylist_id' => $stylist_id,
		'tag'        => atelier_normalize_gallery_tag_token( $tag_raw ),
	);
}

/**
 * gallery アーカイブでフィルター用クエリが WP 本体のクエリ解釈と衝突して 404 になるのを防ぐ。
 *
 * @param array<string, mixed> $query_vars クエリ変数。
 * @return array<string, mixed>
 */
function atelier_gallery_request_filter( $query_vars ) {
	$post_type = isset( $query_vars['post_type'] ) ? (string) $query_vars['post_type'] : '';
	if ( 'gallery_item' !== $post_type ) {
		return $query_vars;
	}

	$tag_param = atelier_gallery_filter_tag_query_var();

	if ( isset( $query_vars['tag'] ) ) {
		if ( ! isset( $query_vars[ $tag_param ] ) ) {
			$query_vars[ $tag_param ] = $query_vars['tag'];
		}
		unset( $query_vars['tag'] );
	}

	if ( isset( $query_vars['gallery_tag'] ) ) {
		if ( ! isset( $query_vars[ $tag_param ] ) ) {
			$query_vars[ $tag_param ] = $query_vars['gallery_tag'];
		}
		unset( $query_vars['gallery_tag'] );
	}

	return $query_vars;
}
add_filter( 'request', 'atelier_gallery_request_filter' );

/**
 * gallery_item の担当スタイリスト ID を解決（メタ未設定時は表示名から推定）。
 *
 * @param int $post_id 投稿 ID。
 * @return int
 */
function atelier_resolve_gallery_stylist_id( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return 0;
	}

	$stylist_id = (int) get_post_meta( $post_id, 'atelier_gallery_stylist_id', true );
	if ( $stylist_id > 0 ) {
		return $stylist_id;
	}

	$name = trim( (string) get_post_meta( $post_id, 'atelier_gallery_stylist', true ) );
	if ( '' === $name ) {
		return 0;
	}

	foreach ( atelier_get_public_staff() as $user ) {
		$staff = atelier_format_staff( $user );
		if ( $name === $staff['name_ja'] || ( '' !== $staff['name_en'] && $name === $staff['name_en'] ) ) {
			return (int) $user->ID;
		}
	}

	return 0;
}

/**
 * gallery_item に紐づくタグスラッグ一覧。
 *
 * @param int $post_id 投稿 ID。
 * @return array<int, string>
 */
function atelier_get_gallery_item_tag_slugs( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$terms = get_the_terms( $post_id, 'gallery_tag' );
	if ( ! is_array( $terms ) ) {
		return array();
	}

	$slugs = array();
	foreach ( $terms as $term ) {
		if ( $term instanceof WP_Term ) {
			$slugs[] = (string) $term->slug;
		}
	}

	return $slugs;
}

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
 *   id:int, title:string, category:string, subtitle:string, stylist:string, stylist_id:int,
 *   tag_slugs:array<int,string>, menu:string, img_url:string, img_alt:string, object_position:string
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
		'stylist_id'      => atelier_resolve_gallery_stylist_id( (int) $post->ID ),
		'tag_slugs'       => atelier_get_gallery_item_tag_slugs( (int) $post->ID ),
		'menu'            => (string) get_post_meta( $post->ID, 'atelier_gallery_menu', true ),
		'img_url'         => (string) $img_attrs['url'],
		'img_alt'         => (string) $img_attrs['alt'],
		'object_position' => (string) get_post_meta( $post->ID, 'atelier_gallery_object_position', true ),
	);
}
