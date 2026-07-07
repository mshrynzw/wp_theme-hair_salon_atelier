<?php
/**
 * 外観 > メニュー とヘッダー / フッター / モバイルナビの連携
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

/**
 * フラット出力用 Walker（<a> のみ、<ul>/<li> なし）。
 */
class Atelier_Flat_Nav_Menu_Walker extends Walker_Nav_Menu {
	/**
	 * @param string   $output 出力バッファ。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ): void {
		unset( $output, $depth, $args );
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ): void {
		unset( $output, $depth, $args );
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param WP_Post  $item   メニュー項目。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 * @param int      $id     項目 ID。
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ): void {
		unset( $depth, $args, $id );

		if ( ! $item instanceof WP_Post ) {
			return;
		}

		$atts           = array();
		$atts['href']   = ! empty( $item->url ) ? (string) $item->url : '';
		$atts['title']  = ! empty( $item->attr_title ) ? (string) $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? (string) $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? (string) $item->xfn : '';

		if ( atelier_nav_item_is_current( (array) $item->classes ) ) {
			$atts['aria-current'] = 'page';
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' === $value ) {
				continue;
			}
			if ( 'href' === $attr ) {
				$value = esc_url( $value );
			} else {
				$value = esc_attr( $value );
			}
			$attributes .= ' ' . $attr . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', (string) $item->title, $item->ID );

		$output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param WP_Post  $item   メニュー項目。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ): void {
		unset( $output, $item, $depth, $args );
	}
}

/**
 * メニュー項目が現在ページかどうか（単体テスト対象の純粋ロジック）。
 *
 * @param array<int, string> $classes メニュー項目の CSS クラス。
 * @return bool
 */
function atelier_nav_item_is_current( array $classes ): bool {
	$current_classes = array(
		'current-menu-item',
		'current-menu-ancestor',
		'current-menu-parent',
	);

	foreach ( $current_classes as $class ) {
		if ( in_array( $class, $classes, true ) ) {
			return true;
		}
	}

	return false;
}

/**
 * wp_nav_menu のリンク属性に aria-current を付与する。
 *
 * @param array<string, string> $atts      リンク属性。
 * @param WP_Post               $menu_item メニュー項目。
 * @param stdClass              $args      wp_nav_menu 引数。
 * @param int                   $depth     深さ。
 * @return array<string, string>
 */
function atelier_filter_nav_menu_link_attributes( $atts, $menu_item, $args, $depth ) {
	unset( $args, $depth );

	if ( $menu_item instanceof WP_Post && atelier_nav_item_is_current( (array) $menu_item->classes ) ) {
		$atts['aria-current'] = 'page';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'atelier_filter_nav_menu_link_attributes', 10, 4 );

/**
 * デフォルトで作成するナビメニュー名。
 *
 * @return string
 */
function atelier_get_default_nav_menu_name() {
	return _x( 'メインナビ', 'default nav menu name', 'hair-salon-atelier' );
}

/**
 * ヘッダー向けナビ（<ul class="site-nav-list">）を出力する。
 */
function atelier_render_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav-list',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		return;
	}

	atelier_render_fallback_primary_nav_list();
}

/**
 * フッター / モバイル向けナビ（フラットな <a> 連続）を出力する。
 *
 * @param array{title_case?: bool} $args 表示オプション。
 */
function atelier_render_primary_nav_links( array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title_case' => false,
		)
	);

	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'fallback_cb'    => false,
				'depth'          => 1,
				'walker'         => new Atelier_Flat_Nav_Menu_Walker(),
			)
		);
		return;
	}

	atelier_render_fallback_primary_nav_links( (bool) $args['title_case'] );
}

/**
 * メニュー未割り当て時のヘッダーナビ（従来の固定4項目）。
 */
function atelier_render_fallback_primary_nav_list() {
	echo '<ul class="site-nav-list">';
	foreach ( atelier_get_nav_items() as $item ) {
		printf(
			'<li><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $item['url'] ),
			! empty( $item['active'] ) ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * メニュー未割り当て時のフラットナビ（従来の固定4項目）。
 *
 * @param bool $title_case ラベルを先頭大文字にする（フッター互換）。
 */
function atelier_render_fallback_primary_nav_links( $title_case = false ) {
	foreach ( atelier_get_nav_items() as $item ) {
		$label = $title_case ? ucfirst( strtolower( $item['label'] ) ) : $item['label'];
		printf(
			'<a href="%1$s">%2$s</a>',
			esc_url( $item['url'] ),
			esc_html( $label )
		);
	}
}

/**
 * 名前でナビメニューを取得（無ければ作成）し、term_id を返す。
 *
 * @param string $menu_name メニュー名。
 * @return int
 */
function atelier_ensure_nav_menu( $menu_name ) {
	$menu_name = (string) $menu_name;
	if ( '' === $menu_name ) {
		return 0;
	}

	$menu = wp_get_nav_menu_object( $menu_name );
	if ( $menu && ! is_wp_error( $menu ) ) {
		return (int) $menu->term_id;
	}

	$menu_id = wp_create_nav_menu( $menu_name );
	return is_wp_error( $menu_id ) ? 0 : (int) $menu_id;
}

/**
 * デフォルトの4項目をメニューに追加（既に項目がある場合は何もしない）。
 *
 * @param int $menu_id nav_menu term_id。
 */
function atelier_seed_default_nav_menu_items( $menu_id ) {
	$menu_id = (int) $menu_id;
	if ( $menu_id <= 0 ) {
		return;
	}

	$existing = wp_get_nav_menu_items( $menu_id );
	if ( is_array( $existing ) && count( $existing ) > 0 ) {
		return;
	}

	$position = 0;
	foreach ( atelier_get_nav_items() as $item ) {
		$position += 10;
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => $item['label'],
				'menu-item-url'      => $item['url'],
				'menu-item-status'   => 'publish',
				'menu-item-position' => $position,
				'menu-item-type'     => 'custom',
			)
		);
	}
}

/**
 * テーマ有効化時にデフォルトメニューを作成し primary / footer に割り当てる。
 *
 * 既に primary が割り当て済みの場合は上書きしない。
 * メニューは1件だけ存在する場合は、そのメニューを自動割り当てする（既存サイト移行用）。
 */
function atelier_setup_default_menus() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		return;
	}

	$menus = wp_get_nav_menus();
	if ( is_array( $menus ) && 1 === count( $menus ) ) {
		$menu_id = (int) $menus[0]->term_id;
		if ( $menu_id > 0 ) {
			set_theme_mod(
				'nav_menu_locations',
				array(
					'primary' => $menu_id,
					'footer'  => $menu_id,
				)
			);
			return;
		}
	}

	$menu_id = atelier_ensure_nav_menu( atelier_get_default_nav_menu_name() );
	if ( $menu_id <= 0 ) {
		return;
	}

	atelier_seed_default_nav_menu_items( $menu_id );

	set_theme_mod(
		'nav_menu_locations',
		array(
			'primary' => $menu_id,
			'footer'  => $menu_id,
		)
	);
}
add_action( 'after_switch_theme', 'atelier_setup_default_menus', 20 );

/**
 * テーマ更新後も primary 未割り当てなら一度だけメニューを整備する。
 */
function atelier_maybe_bootstrap_nav_menus() {
	atelier_setup_default_menus();
}
add_action( 'init', 'atelier_maybe_bootstrap_nav_menus', 20 );
