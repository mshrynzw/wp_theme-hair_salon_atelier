<?php
/**
 * テーマ初期化エントリ
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( '/inc/helpers.php' );
require_once get_theme_file_path( '/inc/colors.php' );
require_once get_theme_file_path( '/inc/nav-menus.php' );
require_once get_theme_file_path( '/inc/enqueue.php' );
require_once get_theme_file_path( '/inc/customizer.php' );
require_once get_theme_file_path( '/inc/menu.php' );
require_once get_theme_file_path( '/inc/gallery.php' );
require_once get_theme_file_path( '/inc/staff.php' );
require_once get_theme_file_path( '/inc/setup-pages.php' );

/**
 * テーマ機能の有効化。
 */
function atelier_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	$logo_size = atelier_get_custom_logo_recommended_size();
	add_theme_support(
		'custom-logo',
		array(
			'height'      => $logo_size['height'],
			'width'       => $logo_size['width'],
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support( 'wp-block-styles' );

	load_theme_textdomain( 'hair-salon-atelier', get_theme_file_path( '/languages' ) );

	register_nav_menus(
		array(
			'primary' => __( 'メインメニュー（ヘッダー）', 'hair-salon-atelier' ),
			'footer'  => __( 'フッターナビ', 'hair-salon-atelier' ),
		)
	);

	add_image_size( 'atelier-gallery', 1200, 1600, true );
	add_image_size( 'atelier-news-card', 1200, 750, true );
	add_image_size( 'atelier-staff', 900, 1200, true );
}
add_action( 'after_setup_theme', 'atelier_setup' );

/**
 * NEWS 一覧（ブログ）は全件取得する。
 *
 * クライアントサイドでカテゴリー / タグ絞り込みを行うため、
 * 一覧ページに全投稿を出力する必要がある（ページネーションは使わない）。
 */
function atelier_set_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'atelier_set_posts_per_page' );

/**
 * <body> に文脈クラスを追加（CSS で活用）。
 *
 * @param array<int,string> $classes クラス配列。
 * @return array<int,string>
 */
function atelier_body_class( $classes ) {
	if ( atelier_is_menu_context() ) {
		$classes[] = 'is-menu-context';
	}
	if ( atelier_is_news_context() ) {
		$classes[] = 'is-news-context';
	}
	if ( atelier_is_staff_context() ) {
		$classes[] = 'is-staff-context';
	}
	if ( atelier_is_gallery_context() ) {
		$classes[] = 'is-gallery-context';
	}
	return $classes;
}
add_filter( 'body_class', 'atelier_body_class' );
