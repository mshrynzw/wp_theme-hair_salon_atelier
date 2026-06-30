<?php
/**
 * テーマ有効化時に固定ページ・表示設定を自動構成
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * テーマ有効化時に、トップ用と NEWS 用の固定ページを用意し、
 * 「表示設定（固定ページ）」へ自動割り当てする。
 *
 * これにより運用者が管理画面で表示設定を行わなくても
 * /news/（投稿一覧）が表示される。
 */
function atelier_setup_default_pages() {
	$home_id = atelier_ensure_page( 'home', _x( 'Top', 'auto page title', 'hair-salon-atelier' ) );
	$news_id = atelier_ensure_page( 'news', _x( 'News', 'auto page title', 'hair-salon-atelier' ) );

	// STAFF 一覧（page-staff.php がスラッグ staff の固定ページへ自動適用される）。
	atelier_ensure_page( 'staff', _x( 'Staff', 'auto page title', 'hair-salon-atelier' ) );

	if ( $home_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $news_id > 0 ) {
		update_option( 'page_for_posts', $news_id );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'atelier_setup_default_pages' );

/**
 * 指定スラッグの固定ページを取得（無ければ作成）し、その ID を返す。
 *
 * @param string $slug  ページスラッグ。
 * @param string $title ページ作成時のタイトル。
 * @return int 固定ページの ID（失敗時は 0）。
 */
function atelier_ensure_page( $slug, $title ) {
	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_type'   => 'page',
		)
	);

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}
