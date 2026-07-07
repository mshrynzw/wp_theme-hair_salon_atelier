<?php
/**
 * Tests for NEWS detail modal HTML preparation.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NewsDetailHtmlTest extends TestCase {
	public function test_preserves_image_tags_in_filtered_html(): void {
		$input = '<p>本文です</p><figure class="wp-block-image"><img src="https://example.test/photo.png" alt="サンプル" /></figure>';

		$actual = atelier_prepare_news_detail_html( $input );

		self::assertStringContainsString( '<img src="https://example.test/photo.png"', $actual );
		self::assertStringContainsString( '<p>本文です</p>', $actual );
	}

	public function test_strips_unsafe_tags(): void {
		$input = '<p>安全</p><script>alert(1)</script>';

		$actual = atelier_prepare_news_detail_html( $input );

		self::assertSame( '<p>安全</p>', $actual );
	}

	public function test_falls_back_to_excerpt_when_filtered_html_is_empty(): void {
		$actual = atelier_prepare_news_detail_html( '', '抜粋テキスト' );

		self::assertSame( '<p>抜粋テキスト</p>', $actual );
	}

	public function test_returns_empty_string_when_both_content_and_excerpt_are_empty(): void {
		self::assertSame( '', atelier_prepare_news_detail_html( '<p></p>', '' ) );
	}

	public function test_preserves_inline_formatting_tags(): void {
		$input = '<p><strong>太字</strong> <em>斜体</em></p><h2>見出し</h2><ul><li>項目</li></ul><blockquote><p>引用</p></blockquote>';

		$actual = atelier_prepare_news_detail_html( $input );

		self::assertStringContainsString( '<strong>太字</strong>', $actual );
		self::assertStringContainsString( '<em>斜体</em>', $actual );
		self::assertStringContainsString( '<h2>見出し</h2>', $actual );
		self::assertStringContainsString( '<ul>', $actual );
		self::assertStringContainsString( '<blockquote>', $actual );
	}
}
