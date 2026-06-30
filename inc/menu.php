<?php
/**
 * MENU: カスタム投稿タイプ menu_item + タクソノミー menu_category
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * CPT・タクソノミー登録。
 */
function atelier_register_menu_item_cpt() {
	$labels = array(
		'name'               => __( 'メニュー', 'hair-salon-atelier' ),
		'singular_name'      => __( 'メニュー', 'hair-salon-atelier' ),
		'add_new'            => __( '新規追加', 'hair-salon-atelier' ),
		'add_new_item'       => __( 'メニューを追加', 'hair-salon-atelier' ),
		'edit_item'          => __( 'メニューを編集', 'hair-salon-atelier' ),
		'new_item'           => __( '新しいメニュー', 'hair-salon-atelier' ),
		'view_item'          => __( 'メニューを表示', 'hair-salon-atelier' ),
		'search_items'       => __( 'メニューを検索', 'hair-salon-atelier' ),
		'not_found'          => __( 'メニューが見つかりません', 'hair-salon-atelier' ),
		'not_found_in_trash' => __( 'ゴミ箱にメニューはありません', 'hair-salon-atelier' ),
		'all_items'          => __( 'メニュー一覧', 'hair-salon-atelier' ),
		'menu_name'          => __( 'サロンメニュー', 'hair-salon-atelier' ),
	);

	register_post_type(
		'menu_item',
		array(
			'labels'              => $labels,
			'public'              => true,
			'has_archive'         => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-cut',
			'menu_position'       => 20,
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'             => array(
				'slug'       => 'menu',
				'with_front' => false,
			),
		)
	);

	$tax_labels = array(
		'name'          => __( 'メニューカテゴリ', 'hair-salon-atelier' ),
		'singular_name' => __( 'メニューカテゴリ', 'hair-salon-atelier' ),
		'search_items'  => __( 'カテゴリを検索', 'hair-salon-atelier' ),
		'all_items'     => __( 'すべてのカテゴリ', 'hair-salon-atelier' ),
		'edit_item'     => __( 'カテゴリを編集', 'hair-salon-atelier' ),
		'update_item'   => __( 'カテゴリを更新', 'hair-salon-atelier' ),
		'add_new_item'  => __( '新規カテゴリを追加', 'hair-salon-atelier' ),
		'new_item_name' => __( '新しいカテゴリ名', 'hair-salon-atelier' ),
	);

	register_taxonomy(
		'menu_category',
		array( 'menu_item' ),
		array(
			'labels'            => $tax_labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'menu-category',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);
}
add_action( 'init', 'atelier_register_menu_item_cpt', 0 );

/**
 * 投稿メタ: 価格表示用と単位表記。
 */
function atelier_register_menu_item_post_meta() {
	register_post_meta(
		'menu_item',
		'atelier_menu_item_price',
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
	register_post_meta(
		'menu_item',
		'atelier_menu_item_price_suffix',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'default'           => '〜',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'atelier_register_menu_item_post_meta' );

/**
 * 管理画面: 価格メタボックス。
 */
function atelier_menu_item_price_meta_box() {
	add_meta_box(
		'atelier_menu_item_price',
		__( '価格', 'hair-salon-atelier' ),
		'atelier_menu_item_price_meta_box_render',
		'menu_item',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'atelier_menu_item_price_meta_box' );

/**
 * @param WP_Post $post Post object.
 */
function atelier_menu_item_price_meta_box_render( $post ) {
	wp_nonce_field( 'atelier_menu_item_price_save', 'atelier_menu_item_price_nonce' );
	$price  = get_post_meta( $post->ID, 'atelier_menu_item_price', true );
	$suffix = get_post_meta( $post->ID, 'atelier_menu_item_price_suffix', true );
	$price  = is_string( $price ) ? $price : '';
	$suffix = is_string( $suffix ) ? $suffix : '〜';
	?>
	<p>
		<label for="atelier_menu_item_price_input"><?php esc_html_e( '価格（表示用）', 'hair-salon-atelier' ); ?></label>
		<input
			type="text"
			id="atelier_menu_item_price_input"
			name="atelier_menu_item_price"
			class="widefat"
			value="<?php echo esc_attr( $price ); ?>"
			placeholder="<?php echo esc_attr__( '例: ¥6,600', 'hair-salon-atelier' ); ?>"
		/>
	</p>
	<p>
		<label for="atelier_menu_item_price_suffix_input"><?php esc_html_e( '価格の末尾記号（例: 〜）', 'hair-salon-atelier' ); ?></label>
		<input
			type="text"
			id="atelier_menu_item_price_suffix_input"
			name="atelier_menu_item_price_suffix"
			class="widefat"
			value="<?php echo esc_attr( $suffix ); ?>"
		/>
	</p>
	<p class="description"><?php esc_html_e( '税込価格で入力してください。空欄なら表示されません。', 'hair-salon-atelier' ); ?></p>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function atelier_menu_item_price_save( $post_id ) {
	if ( ! isset( $_POST['atelier_menu_item_price_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['atelier_menu_item_price_nonce'] ) ),
		'atelier_menu_item_price_save'
	) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'menu_item' !== get_post_type( $post_id ) ) {
		return;
	}

	$price  = isset( $_POST['atelier_menu_item_price'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_menu_item_price'] ) ) : '';
	$suffix = isset( $_POST['atelier_menu_item_price_suffix'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_menu_item_price_suffix'] ) ) : '';

	update_post_meta( $post_id, 'atelier_menu_item_price', $price );
	update_post_meta( $post_id, 'atelier_menu_item_price_suffix', $suffix );
}
add_action( 'save_post_menu_item', 'atelier_menu_item_price_save' );

/**
 * メニューアーカイブ URL。
 *
 * @return string
 */
function atelier_get_menu_archive_url() {
	$url = get_post_type_archive_link( 'menu_item' );
	return is_string( $url ) && '' !== $url ? $url : home_url( '/menu/' );
}

/**
 * カスタマイザー: メニューアーカイブ向けヒーロー文言。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function atelier_menu_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'atelier_menu_archive',
		array(
			'title'    => __( 'メニューページ', 'hair-salon-atelier' ),
			'priority' => 41,
		)
	);

	$settings = array(
		'atelier_menu_hero_eyebrow' => array(
			'default'  => atelier_default( 'atelier_menu_hero_eyebrow' ),
			'label'    => __( '小見出し', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'atelier_menu_hero_title_html' => array(
			'default'  => atelier_default( 'atelier_menu_hero_title_html' ),
			'label'    => __( '見出し（<em> 可）', 'hair-salon-atelier' ),
			'type'     => 'text',
			'sanitize' => 'atelier_sanitize_inline_html',
		),
		'atelier_menu_hero_intro'  => array(
			'default'  => atelier_default( 'atelier_menu_hero_intro' ),
			'label'    => __( '導入文', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'atelier_menu_footnote'    => array(
			'default'  => atelier_default( 'atelier_menu_footnote' ),
			'label'    => __( '末尾注記（改行可）', 'hair-salon-atelier' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $settings as $id => $cfg ) {
		atelier_customize_add( $wp_customize, 'atelier_menu_archive', $id, $cfg );
	}
}
add_action( 'customize_register', 'atelier_menu_customize_register', 20 );

/**
 * 初期カテゴリ（カット・カラー・パーマ・トリートメント・コース・その他）を未登録時のみ作成。
 */
function atelier_seed_menu_categories() {
	if ( get_option( 'atelier_menu_categories_seeded' ) ) {
		return;
	}

	$defs = array(
		array( 'name' => 'カット',        'slug' => 'cut' ),
		array( 'name' => 'カラー',        'slug' => 'color' ),
		array( 'name' => 'パーマ',        'slug' => 'perm' ),
		array( 'name' => 'トリートメント', 'slug' => 'treatment' ),
		array( 'name' => 'コース',        'slug' => 'course' ),
		array( 'name' => 'その他',        'slug' => 'other' ),
	);

	$order = 10;
	foreach ( $defs as $def ) {
		if ( term_exists( $def['slug'], 'menu_category' ) ) {
			continue;
		}
		$result = wp_insert_term(
			$def['name'],
			'menu_category',
			array( 'slug' => $def['slug'] )
		);
		if ( is_wp_error( $result ) ) {
			continue;
		}
		$term_id = isset( $result['term_id'] ) ? (int) $result['term_id'] : 0;
		if ( $term_id > 0 ) {
			update_term_meta( $term_id, 'atelier_menu_category_order', $order );
			$order += 10;
		}
	}

	update_option( 'atelier_menu_categories_seeded', '1', false );
}

/**
 * タームメタ: 表示順。
 */
function atelier_register_menu_category_term_meta() {
	register_term_meta(
		'menu_category',
		'atelier_menu_category_order',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => true,
			'auth_callback'     => static function () {
				return current_user_can( 'manage_categories' );
			},
		)
	);
}
add_action( 'init', 'atelier_register_menu_category_term_meta' );

/**
 * カテゴリ編集画面に「表示順」フィールド。
 *
 * @param string $taxonomy Taxonomy slug.
 */
function atelier_menu_category_add_fields( $taxonomy ) {
	wp_nonce_field( 'atelier_menu_category_meta_save', 'atelier_menu_category_meta_nonce' );
	?>
	<div class="form-field term-order-wrap">
		<label for="atelier_menu_category_order"><?php esc_html_e( '表示順（小さいほど上）', 'hair-salon-atelier' ); ?></label>
		<input type="number" name="atelier_menu_category_order" id="atelier_menu_category_order" value="0" min="0" step="1" class="small-text" />
	</div>
	<?php
}
add_action( 'menu_category_add_form_fields', 'atelier_menu_category_add_fields' );

/**
 * @param WP_Term $term Term object.
 */
function atelier_menu_category_edit_fields( $term ) {
	wp_nonce_field( 'atelier_menu_category_meta_save', 'atelier_menu_category_meta_nonce' );
	$order = (int) get_term_meta( $term->term_id, 'atelier_menu_category_order', true );
	?>
	<tr class="form-field term-order-wrap">
		<th scope="row"><label for="atelier_menu_category_order"><?php esc_html_e( '表示順（小さいほど上）', 'hair-salon-atelier' ); ?></label></th>
		<td>
			<input type="number" name="atelier_menu_category_order" id="atelier_menu_category_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" step="1" class="small-text" />
		</td>
	</tr>
	<?php
}
add_action( 'menu_category_edit_form_fields', 'atelier_menu_category_edit_fields' );

/**
 * @param int $term_id Term ID.
 */
function atelier_menu_category_save_fields( $term_id ) {
	if ( ! isset( $_POST['atelier_menu_category_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['atelier_menu_category_meta_nonce'] ) ),
		'atelier_menu_category_meta_save'
	) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$order = isset( $_POST['atelier_menu_category_order'] ) ? absint( $_POST['atelier_menu_category_order'] ) : 0;
	update_term_meta( $term_id, 'atelier_menu_category_order', $order );
}
add_action( 'created_menu_category', 'atelier_menu_category_save_fields' );
add_action( 'edited_menu_category', 'atelier_menu_category_save_fields' );

/**
 * 投稿があるカテゴリを「表示順」メタでソート。
 *
 * @return array<int, WP_Term>
 */
function atelier_get_menu_categories_sorted() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'menu_category',
			'hide_empty' => true,
		)
	);
	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'atelier_menu_category_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'atelier_menu_category_order', true );
			if ( $oa === $ob ) {
				return $a->term_id <=> $b->term_id;
			}
			return $oa <=> $ob;
		}
	);
	return $terms;
}

/**
 * 指定カテゴリの menu_item を menu_order 昇順で取得。
 *
 * @param int $term_id ターム ID。
 * @return WP_Post[]
 */
function atelier_get_menu_items_in_category( $term_id ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'menu_item',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'menu_category',
					'field'    => 'term_id',
					'terms'    => (int) $term_id,
				),
			),
		)
	);
	return $q->posts;
}

/**
 * テーマ有効化時 / 初回 init: リライトルール更新・初期カテゴリ。
 */
function atelier_menu_on_switch_theme() {
	atelier_seed_menu_categories();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'atelier_menu_on_switch_theme' );

function atelier_menu_maybe_flush_rewrite_once() {
	if ( get_option( 'atelier_menu_rewrite_v1' ) ) {
		return;
	}
	atelier_seed_menu_categories();
	flush_rewrite_rules( false );
	update_option( 'atelier_menu_rewrite_v1', '1', false );
}
add_action( 'init', 'atelier_menu_maybe_flush_rewrite_once', 99 );
