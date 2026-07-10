<?php
/**
 * Integration tests for CPT archive document titles.
 *
 * @package hair-salon-atelier
 */

class DocumentTitleTest extends WP_UnitTestCase {
	public function test_menu_archive_document_title_is_english(): void {
		$this->go_to( home_url( '/?post_type=menu_item' ) );

		$parts = apply_filters(
			'document_title_parts',
			array(
				'title'   => 'メニュー',
				'site'    => 'ATELIER',
				'tagline' => '',
			)
		);

		self::assertTrue( is_post_type_archive( 'menu_item' ) );
		self::assertSame( 'Menu', $parts['title'] );
	}

	public function test_gallery_archive_document_title_is_english(): void {
		$this->go_to( home_url( '/?post_type=gallery_item' ) );

		$parts = apply_filters(
			'document_title_parts',
			array(
				'title'   => 'ギャラリー',
				'site'    => 'ATELIER',
				'tagline' => '',
			)
		);

		self::assertTrue( is_post_type_archive( 'gallery_item' ) );
		self::assertSame( 'Gallery', $parts['title'] );
	}

	public function test_non_archive_document_title_is_unchanged(): void {
		$this->go_to( home_url( '/' ) );

		$parts = apply_filters(
			'document_title_parts',
			array(
				'title'   => 'Home',
				'site'    => 'ATELIER',
				'tagline' => '',
			)
		);

		self::assertSame( 'Home', $parts['title'] );
	}
}
