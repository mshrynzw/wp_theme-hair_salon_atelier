<?php
/**
 * Tests for site logo helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SiteLogoHtmlTest extends TestCase {
	public function test_recommended_size_matches_theme_support(): void {
		$size = atelier_get_custom_logo_recommended_size();

		self::assertSame(200, $size['width']);
		self::assertSame(48, $size['height']);
	}

	public function test_custom_logo_label_includes_recommended_size(): void {
		self::assertSame(
			'ロゴ（サイズ：200px × 48px 推奨）',
			atelier_get_custom_logo_label()
		);
	}

	public function test_header_text_fallback_includes_tagline(): void {
		$html = atelier_build_site_logo_html(
			array(
				'site_name'  => 'ATELIER',
				'tagline'    => 'Hair Atelier',
				'home_url'   => 'https://example.test/',
				'image_html' => '',
			),
			array( 'variant' => 'header' )
		);

		self::assertStringContainsString('class="logo"', $html);
		self::assertStringContainsString('href="https://example.test/"', $html);
		self::assertStringContainsString('aria-label="ATELIER トップへ"', $html);
		self::assertStringContainsString('>ATELIER<span>Hair Atelier</span></a>', $html);
	}

	public function test_header_image_replaces_text_and_hides_tagline(): void {
		$html = atelier_build_site_logo_html(
			array(
				'site_name'  => 'ATELIER',
				'tagline'    => 'Hair Atelier',
				'home_url'   => 'https://example.test/',
				'image_html' => '<img src="https://example.test/logo.png" alt="ATELIER" class="site-logo-image" />',
			),
			array( 'variant' => 'header' )
		);

		self::assertStringContainsString('<a href="https://example.test/" class="logo"', $html);
		self::assertStringContainsString('<img src="https://example.test/logo.png"', $html);
		self::assertStringNotContainsString('<span>Hair Atelier</span>', $html);
		self::assertStringNotContainsString('>ATELIER<', $html);
	}

	public function test_footer_text_fallback_uses_paragraph_without_link(): void {
		$html = atelier_build_site_logo_html(
			array(
				'site_name'  => 'ATELIER',
				'tagline'    => 'Hair Atelier',
				'home_url'   => 'https://example.test/',
				'image_html' => '',
			),
			array( 'variant' => 'footer' )
		);

		self::assertSame('<p class="footer-logo">ATELIER</p>', $html);
		self::assertStringNotContainsString('<a ', $html);
		self::assertStringNotContainsString('Hair Atelier', $html);
	}

	public function test_footer_image_uses_paragraph_wrapper(): void {
		$html = atelier_build_site_logo_html(
			array(
				'site_name'  => 'ATELIER',
				'tagline'    => 'Hair Atelier',
				'home_url'   => 'https://example.test/',
				'image_html' => '<img src="https://example.test/logo.png" alt="ATELIER" class="site-logo-image" />',
			),
			array( 'variant' => 'footer' )
		);

		self::assertSame(
			'<p class="footer-logo"><img src="https://example.test/logo.png" alt="ATELIER" class="site-logo-image" /></p>',
			$html
		);
	}
}
