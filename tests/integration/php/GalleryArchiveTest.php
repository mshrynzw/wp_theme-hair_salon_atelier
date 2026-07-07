<?php
/**
 * Integration tests for gallery archive.
 *
 * @package hair-salon-atelier
 */

class GalleryArchiveTest extends WP_UnitTestCase {
	public function set_up(): void {
		parent::set_up();
		$this->enable_pretty_permalinks();
		delete_option( 'atelier_gallery_rewrite_slug' );
		atelier_gallery_maybe_flush_rewrite_rules();
	}

	public function tear_down(): void {
		remove_all_filters( 'post_type_archive_link' );
		parent::tear_down();
	}

	/**
	 * 本番と同様のパーマリンク構造を有効化する（デフォルトは ?post_type= 形式）。
	 */
	private function enable_pretty_permalinks(): void {
		update_option( 'permalink_structure', '/%postname%/' );
		global $wp_rewrite;
		$wp_rewrite->init();
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
	}

	public function test_gallery_archive_url_uses_gallery_slug(): void {
		$url = atelier_get_gallery_archive_url();

		self::assertSame( home_url( '/gallery/' ), $url );
	}

	public function test_gallery_archive_url_falls_back_when_link_unavailable(): void {
		add_filter(
			'post_type_archive_link',
			static function () {
				return false;
			}
		);

		$url = atelier_get_gallery_archive_url();

		self::assertSame( home_url( '/gallery/' ), $url );
	}

	public function test_is_gallery_context_on_archive(): void {
		// WP テスト環境では ?post_type= 形式のほうが go_to() のクエリ解決が安定する。
		$this->go_to( home_url( '/?post_type=gallery_item' ) );

		self::assertTrue( atelier_is_gallery_context() );
	}

	public function test_maybe_flush_rewrite_rules_updates_stored_slug(): void {
		update_option( 'atelier_gallery_rewrite_slug', 'works', false );

		atelier_gallery_maybe_flush_rewrite_rules();

		self::assertSame( 'gallery', get_option( 'atelier_gallery_rewrite_slug' ) );
	}

	public function test_nav_items_point_gallery_to_archive(): void {
		$this->enable_pretty_permalinks();

		$items   = atelier_get_nav_items();
		$gallery = null;

		foreach ( $items as $item ) {
			if ( 'GALLERY' === $item['label'] ) {
				$gallery = $item;
				break;
			}
		}

		self::assertIsArray( $gallery );
		self::assertSame( atelier_get_gallery_archive_url(), (string) $gallery['url'] );
		self::assertSame( home_url( '/gallery/' ), (string) $gallery['url'] );
		self::assertArrayNotHasKey( 'anchor', $gallery );
	}
}
