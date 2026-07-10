<?php
/**
 * 共通ヘルパー関数（ナビ・店舗情報の取得・整形）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * テーマで使うナビゲーション項目（NEWS / STAFF / MENU / GALLERY）。
 *
 * @return array<int, array{url: string, label: string, active: bool, anchor?: string}>
 */
function atelier_get_nav_items() {
	$blog_url = '';
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts > 0 ) {
		$blog_url = (string) get_permalink( $page_for_posts );
	}
	if ( '' === $blog_url ) {
		$blog_url = home_url( '/news/' );
	}

	$staff_page = get_page_by_path( 'staff' );
	$staff_url  = $staff_page instanceof WP_Post ? (string) get_permalink( $staff_page ) : home_url( '/staff/' );

	$menu_archive = get_post_type_archive_link( 'menu_item' );
	if ( ! is_string( $menu_archive ) || '' === $menu_archive ) {
		$menu_archive = home_url( '/menu/' );
	}

	$gallery_archive = atelier_get_gallery_archive_url();

	$items = array(
		array(
			'url'    => $blog_url,
			'label'  => __( 'NEWS', 'hair-salon-atelier' ),
			'active' => atelier_is_news_context(),
		),
		array(
			'url'    => $staff_url,
			'label'  => __( 'STAFF', 'hair-salon-atelier' ),
			'active' => atelier_is_staff_context(),
		),
		array(
			'url'    => $menu_archive,
			'label'  => __( 'MENU', 'hair-salon-atelier' ),
			'active' => atelier_is_menu_context(),
		),
		array(
			'url'    => $gallery_archive,
			'label'  => __( 'GALLERY', 'hair-salon-atelier' ),
			'active' => atelier_is_gallery_context(),
		),
	);

	return $items;
}

/**
 * NEWS（投稿）系の表示中かを判定。
 *
 * @return bool
 */
function atelier_is_news_context() {
	if ( is_singular( 'post' ) ) {
		return true;
	}
	if ( is_home() && ! is_front_page() ) {
		return true;
	}
	if ( is_category() || is_tag() || is_date() || is_author() ) {
		return true;
	}
	return false;
}

/**
 * MENU 系の表示中かを判定。
 *
 * @return bool
 */
function atelier_is_menu_context() {
	if ( is_post_type_archive( 'menu_item' ) || is_singular( 'menu_item' ) ) {
		return true;
	}
	if ( is_tax( 'menu_category' ) ) {
		return true;
	}
	return false;
}

/**
 * GALLERY 系の表示中かを判定。
 *
 * @return bool
 */
function atelier_is_gallery_context() {
	if ( is_post_type_archive( 'gallery_item' ) || is_singular( 'gallery_item' ) ) {
		return true;
	}
	return false;
}

/**
 * CPT アーカイブ用のドキュメントタイトル（未対応なら null）。
 *
 * 管理画面ラベルは日本語のまま、フロントの <title> だけ英語にする。
 *
 * @param string $post_type Post type slug.
 * @return string|null
 */
function atelier_get_cpt_archive_document_title( $post_type ) {
	$titles = array(
		'menu_item'    => __( 'Menu', 'hair-salon-atelier' ),
		'gallery_item' => __( 'Gallery', 'hair-salon-atelier' ),
	);

	return isset( $titles[ $post_type ] ) ? $titles[ $post_type ] : null;
}

/**
 * CPT アーカイブの <title> を英語表記にする。
 *
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function atelier_document_title_parts( $parts ) {
	if ( ! is_array( $parts ) ) {
		return $parts;
	}

	$post_type = '';
	if ( is_post_type_archive( 'menu_item' ) ) {
		$post_type = 'menu_item';
	} elseif ( is_post_type_archive( 'gallery_item' ) ) {
		$post_type = 'gallery_item';
	}

	$title = atelier_get_cpt_archive_document_title( $post_type );
	if ( null !== $title ) {
		$parts['title'] = $title;
	}

	return $parts;
}
add_filter( 'document_title_parts', 'atelier_document_title_parts' );

/**
 * STAFF 系の表示中かを判定（page-staff.php 用テンプレに使う想定）。
 *
 * @return bool
 */
function atelier_is_staff_context() {
	if ( is_page_template( 'page-staff.php' ) ) {
		return true;
	}
	$queried = get_queried_object();
	if ( $queried instanceof WP_Post && 'staff' === $queried->post_name ) {
		return true;
	}
	return false;
}

/**
 * 添付画像IDから URL と alt を取得（未設定時はデフォルトを返却）。
 *
 * @param int    $attachment_id 添付画像 ID。
 * @param string $default_url   未設定時の画像URL（テーマ同梱の相対 or 絶対 URL）。
 * @param string $default_alt   未設定時の代替テキスト。
 * @return array{url: string, alt: string}
 */
function atelier_get_image_attrs( $attachment_id, $default_url, $default_alt ) {
	$attachment_id = absint( $attachment_id );

	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		$src = wp_get_attachment_image_url( $attachment_id, 'full' );
		if ( $src ) {
			$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
			if ( ! is_string( $alt ) || '' === $alt ) {
				$alt = $default_alt;
			}
			return array(
				'url' => $src,
				'alt' => $alt,
			);
		}
	}

	return array(
		'url' => $default_url,
		'alt' => $default_alt,
	);
}

/**
 * 電話番号を tel: リンク用に正規化（数字と + のみ残す）。
 *
 * @param string $raw 元の電話番号。
 * @return string
 */
function atelier_normalize_tel( $raw ) {
	$raw = (string) $raw;
	return preg_replace( '/[^0-9+]/', '', $raw ) ?? '';
}

/**
 * 投稿日を YYYY.MM.DD に整形。
 *
 * @param int|WP_Post|null $post 投稿。
 * @return string
 */
function atelier_format_post_date( $post = null ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	return get_the_date( 'Y.m.d', $post );
}

/**
 * 投稿に紐付くカテゴリ名（先頭1件）を取得。タグもフォールバックで使う。
 *
 * @param int|WP_Post|null $post 投稿。
 * @return string
 */
function atelier_get_post_primary_tag( $post = null ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$cats = get_the_category( $post->ID );
	if ( is_array( $cats ) && ! empty( $cats ) ) {
		$first = $cats[0];
		if ( $first instanceof WP_Term ) {
			return (string) $first->name;
		}
	}
	$tags = get_the_tags( $post->ID );
	if ( is_array( $tags ) && ! empty( $tags ) ) {
		$first = $tags[0];
		if ( $first instanceof WP_Term ) {
			return (string) $first->name;
		}
	}
	return __( 'お知らせ', 'hair-salon-atelier' );
}

/**
 * 投稿に紐付くタグ名の一覧を取得。
 *
 * @param int|WP_Post|null $post 投稿。
 * @return string[]
 */
function atelier_get_post_tag_names( $post = null ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post ) {
		return array();
	}

	$names = array();
	foreach ( (array) get_the_tags( $post->ID ) as $post_tag ) {
		if ( $post_tag instanceof WP_Term ) {
			$names[] = (string) $post_tag->name;
		}
	}

	return $names;
}

/**
 * 投稿のアイキャッチ URL / alt を取得（無ければ template-default を返す）。
 *
 * @param int|WP_Post|null $post 投稿。
 * @return array{url: string, alt: string}
 */
function atelier_get_post_thumbnail_attrs( $post = null ) {
	$post = get_post( $post );
	$default_url = esc_url( get_theme_file_uri( '/images/news-default.svg' ) );
	$default_alt = __( 'ATELIER のサロン風景', 'hair-salon-atelier' );

	if ( ! $post instanceof WP_Post ) {
		return array(
			'url' => $default_url,
			'alt' => $default_alt,
		);
	}
	$thumb_id = (int) get_post_thumbnail_id( $post->ID );
	return atelier_get_image_attrs( $thumb_id, $default_url, $default_alt );
}

/**
 * 文字列を sample-html 風の改行リッチに（カスタマイザー textarea の改行を保持）。
 *
 * @param string $raw 改行入り文字列。
 * @return string sanitize 済み HTML（esc_html + nl2br）
 */
function atelier_text_with_breaks( $raw ) {
	return nl2br( esc_html( (string) $raw ) );
}

/**
 * カスタムロゴの推奨サイズ（カスタマイザー表示・add_theme_support で共用）。
 *
 * @return array{width: int, height: int}
 */
function atelier_get_custom_logo_recommended_size() {
	return array(
		'width'  => 200,
		'height' => 48,
	);
}

/**
 * カスタマイザー「ロゴ」コントロールのラベル文言。
 *
 * @return string
 */
function atelier_get_custom_logo_label() {
	$size = atelier_get_custom_logo_recommended_size();

	return sprintf(
		/* translators: 1: recommended width in px, 2: recommended height in px */
		__( 'ロゴ（サイズ：%1$dpx × %2$dpx 推奨）', 'hair-salon-atelier' ),
		$size['width'],
		$size['height']
	);
}

/**
 * サイトロゴの HTML を組み立てる（テスト可能な純粋ロジック）。
 *
 * @param array{site_name: string, tagline: string, home_url: string, image_html: string} $context 表示コンテキスト。
 * @param array{variant?: string, link?: bool, wrapper_class?: string, image_class?: string, show_tagline?: bool} $args 表示オプション。
 * @return string
 */
function atelier_build_site_logo_html( array $context, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'variant'        => 'header',
			'link'           => null,
			'wrapper_class'  => '',
			'image_class'    => 'site-logo-image',
			'show_tagline'   => null,
		)
	);

	$site_name  = (string) ( $context['site_name'] ?? '' );
	$tagline    = (string) ( $context['tagline'] ?? '' );
	$home_url   = (string) ( $context['home_url'] ?? '/' );
	$image_html = (string) ( $context['image_html'] ?? '' );

	$variant       = (string) $args['variant'];
	$wrapper_class = '' !== (string) $args['wrapper_class']
		? (string) $args['wrapper_class']
		: ( 'footer' === $variant ? 'footer-logo' : 'logo' );
	$link          = null !== $args['link'] ? (bool) $args['link'] : ( 'header' === $variant );
	$show_tagline  = null !== $args['show_tagline']
		? (bool) $args['show_tagline']
		: ( 'header' === $variant && '' === trim( $image_html ) );

	$aria_label = sprintf(
		/* translators: %s: site name */
		__( '%s トップへ', 'hair-salon-atelier' ),
		$site_name
	);

	$inner_html = '';
	if ( '' !== trim( $image_html ) ) {
		$inner_html = $image_html;
	} else {
		$inner_html = esc_html( $site_name );
		if ( $show_tagline && '' !== $tagline ) {
			$inner_html .= '<span>' . esc_html( $tagline ) . '</span>';
		}
	}

	if ( $link ) {
		return sprintf(
			'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s</a>',
			esc_url( $home_url ),
			esc_attr( $wrapper_class ),
			esc_attr( $aria_label ),
			$inner_html
		);
	}

	return sprintf(
		'<p class="%1$s">%2$s</p>',
		esc_attr( $wrapper_class ),
		$inner_html
	);
}

/**
 * ヘッダー / フッター向けにサイトロゴを出力する。
 *
 * @param array{variant?: string, link?: bool, wrapper_class?: string, image_class?: string, show_tagline?: bool} $args 表示オプション。
 */
function atelier_render_site_logo( array $args = array() ) {
	$site_name  = (string) get_bloginfo( 'name', 'display' );
	$image_html = '';

	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id > 0 ) {
			$image_html = wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				array(
					'class' => isset( $args['image_class'] ) ? (string) $args['image_class'] : 'site-logo-image',
					'alt'   => $site_name,
				)
			);
		}
	}

	$context = array(
		'site_name'  => $site_name,
		'tagline'    => (string) get_bloginfo( 'description', 'display' ),
		'home_url'   => (string) home_url( '/' ),
		'image_html' => is_string( $image_html ) ? $image_html : '',
	);

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atelier_build_site_logo_html() escapes.
	echo atelier_build_site_logo_html( $context, $args );
}

/**
 * NEWS 詳細モーダル用の本文 HTML を整形する。
 *
 * @param string $filtered_html `the_content` フィルター適用済み HTML。
 * @param string $excerpt       本文が空のときのフォールバック抜粋。
 * @return string
 */
function atelier_prepare_news_detail_html( $filtered_html, $excerpt = '' ) {
	$html = wp_kses_post( (string) $filtered_html );
	if ( '' === trim( wp_strip_all_tags( $html ) ) ) {
		$excerpt = trim( (string) $excerpt );
		if ( '' !== $excerpt ) {
			return '<p>' . esc_html( $excerpt ) . '</p>';
		}
		return '';
	}
	return $html;
}

/**
 * 投稿本文を詳細モーダル用 HTML に変換する（NEWS / GALLERY 共通）。
 *
 * @param int|WP_Post|null $post_obj 投稿。
 * @return string
 */
function atelier_get_post_detail_html( $post_obj = null ) {
	$post_obj = get_post( $post_obj );
	if ( ! $post_obj instanceof WP_Post ) {
		return '';
	}

	global $post;
	$previous_post = $post;
	$post          = $post_obj;
	setup_postdata( $post_obj );

	$filtered = apply_filters( 'the_content', get_the_content() );

	wp_reset_postdata();
	$post = $previous_post;

	return atelier_prepare_news_detail_html( $filtered, $post_obj->post_excerpt );
}

/**
 * 投稿本文を NEWS 詳細モーダル用 HTML に変換する。
 *
 * @param int|WP_Post|null $post_obj 投稿。
 * @return string
 */
function atelier_get_news_detail_html( $post_obj = null ) {
	return atelier_get_post_detail_html( $post_obj );
}

/**
 * 投稿本文を GALLERY 詳細モーダル用 HTML に変換する。
 *
 * @param int|WP_Post|null $post_obj 投稿。
 * @return string
 */
function atelier_get_gallery_detail_html( $post_obj = null ) {
	return atelier_get_post_detail_html( $post_obj );
}

/**
 * Google マップ埋め込み URL のデフォルト値（唯一の定義元）。
 *
 * カスタマイザー登録（inc/customizer.php）の 'default' と
 * フロント取得（footer.php の get_theme_mod 第2引数）の両方から参照し、
 * デフォルト値の食い違いを防ぐ。
 *
 * @return string iframe の src に渡す URL。
 */
function atelier_get_default_map_embed_url() {
	return 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.769987525354!2d139.6990608747147!3d35.65803823124944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188b563b00109f%3A0x337328def1e2ab26!2z5riL6LC36aeF!5e0!3m2!1sja!2sjp!4v1778818476921!5m2!1sja!2sjp';
}

/**
 * Google マップ埋め込み URL を取得（未設定時は共通デフォルト）。
 *
 * @return string
 */
function atelier_get_shop_map_embed_url() {
	return (string) get_theme_mod( 'atelier_shop_map_embed_url', atelier_get_default_map_embed_url() );
}

/**
 * カスタマイザー設定のデフォルト値（唯一の定義元）。
 *
 * 「外観 > カスタマイズ」の登録（inc/customizer.php）と、テンプレート/ヘルパーの
 * get_theme_mod 第2引数の両方からこの値を参照することで、
 * 「プレビューには出るが、未保存だとフロントで空になる」食い違いを防ぐ。
 * デフォルトを変えたいときはこの一覧だけを修正すればよい。
 *
 * @param string $key 設定 ID。
 * @return string デフォルト値（未定義キーは空文字）。
 */
function atelier_default( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array(
			// ヒーロー.
			'atelier_hero_eyebrow'             => 'Hair Atelier — Tokyo',
			'atelier_hero_title_html'          => "The Art\nof <em>Beautiful</em>\nHair",
			'atelier_hero_subtitle'            => "髪という素材を通じて、あなたの美しさを\nより深く引き出す。技術と芸術の交点に、\n私たちのアトリエがあります。",
			'atelier_hero_cta_primary_label'   => 'RESERVE',
			'atelier_hero_cta_secondary_label' => 'GALLERY を見る',
			// トップページ.
			'atelier_front_gallery_grid_gap'   => '0.5',
			// GALLERY アーカイブ.
			'atelier_gallery_archive_grid_gap' => '0.5',
			// サブヒーロー / Statement.
			'atelier_statement_eyebrow'        => 'Our Philosophy',
			'atelier_statement_title_html'     => "髪を切ることは、\n<em>物語を編むこと</em>",
			'atelier_statement_body'           => "私たちは、単に髪を整えるのではありません。\n\nあなたの輪郭、質感、ライフスタイル、そして内側に宿るエネルギーを読み取り、それをかたちにします。\n\n技術は道具であり、感性が指針。スタイリストとの対話を通じて、あなただけの一作が生まれます。",
			// 店舗情報.
			'atelier_shop_zip'                 => '000-0000',
			'atelier_shop_address'             => "東京都〇〇区〇〇 0-0-0\n〇〇ビル 2F",
			'atelier_shop_phone'               => '03-0000-0000',
			'atelier_shop_email'               => 'salon@atelier.jp',
			'atelier_shop_hours'               => "10:00 — 19:00\n不定休",
			'atelier_shop_hours_short'         => '受付時間：10:00 — 19:00（不定休）',
			'atelier_shop_owner'               => '店主 山田 太郎',
			'atelier_shop_access'              => "〇〇線「〇〇駅」から\n徒歩5分",
			'atelier_shop_tagline'             => "技術と感性が交わる場所で、\nあなたの美しさを育てます。",
			'atelier_shop_map_embed_url'       => atelier_get_default_map_embed_url(),
			// MENU アーカイブ（ヒーロー文言）.
			'atelier_menu_hero_eyebrow'        => 'Services & pricing',
			'atelier_menu_hero_title_html'     => 'メニュー <em>— Menu</em>',
			'atelier_menu_hero_intro'          => '料金は税込表示です。施術内容やお悩みに合わせて、カウンセリングのうえご提案いたします。',
			'atelier_menu_footnote'            => "※ 表示価格はすべて税込です。\n※ 髪の長さ・量によって価格が異なる場合があります。カウンセリング時にお見積もりいたします。",
			// GALLERY アーカイブ.
			'atelier_gallery_archive_intro'    => 'サロンで手がけたスタイルの一部をご紹介します。カードをクリックすると、施術内容や担当スタイリストの詳細をご覧いただけます。',
			// SNS.
			'atelier_sns_instagram_url'        => '',
			'atelier_sns_twitter_url'          => '',
			'atelier_sns_youtube_url'          => '',
			'atelier_sns_line_url'             => '',
			// 予約.
			'atelier_reserve_hotpepper_url'    => '',
			'atelier_reserve_subtitle'         => "ご予約は以下の方法からお選びください。\nはじめての方も安心してご利用いただけます。",
			'atelier_reserve_cta_lead'         => "はじめての方も、初回カウンセリングから丁寧にご対応いたします。\nお気軽にご予約ください。",
			// フッター.
			'atelier_footer_copyright'         => '© ' . gmdate( 'Y' ) . ' ATELIER Hair Salon. All rights reserved.',
			'atelier_footer_privacy_url'       => '',
		);
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}
