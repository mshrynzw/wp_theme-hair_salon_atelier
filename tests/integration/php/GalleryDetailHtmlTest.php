<?php
/**
 * Integration tests for GALLERY detail modal HTML generation.
 *
 * @package hair-salon-atelier
 */

class GalleryDetailHtmlTest extends WP_UnitTestCase {
	public function test_get_gallery_detail_html_preserves_block_formatting(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'gallery_item',
				'post_content' => '<p class="has-text-align-center"><strong>太字</strong>と<em>イタリック</em></p><h2 class="wp-block-heading">見出し</h2><ul class="wp-block-list"><li>項目1</li><li>項目2</li></ul><blockquote class="wp-block-quote"><p>引用文</p></blockquote><p><a href="https://example.test">リンク</a></p>',
			)
		);

		$html = atelier_get_gallery_detail_html( $post_id );

		self::assertStringContainsString( 'has-text-align-center', $html );
		self::assertStringContainsString( '<strong>', $html );
		self::assertStringContainsString( '<em>', $html );
		self::assertStringContainsString( '<h2', $html );
		self::assertStringContainsString( '見出し', $html );
		self::assertStringContainsString( '<ul', $html );
		self::assertStringContainsString( '<blockquote', $html );
		self::assertStringContainsString( 'href="https://example.test"', $html );
	}

	public function test_get_gallery_detail_html_falls_back_to_excerpt(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'gallery_item',
				'post_content' => '',
				'post_excerpt' => '抜粋のみ',
			)
		);

		$html = atelier_get_gallery_detail_html( $post_id );

		self::assertStringContainsString( '抜粋のみ', $html );
	}

	public function test_get_gallery_detail_html_includes_inline_image(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'gallery_item',
				'post_content' => '<p>施術の説明</p><figure class="wp-block-image"><img src="https://example.test/inline.png" alt="inline" /></figure>',
			)
		);

		$html = atelier_get_gallery_detail_html( $post_id );

		self::assertStringContainsString( '施術の説明', $html );
		self::assertStringContainsString( '<img', $html );
		self::assertStringContainsString( 'inline.png', $html );
	}
}
