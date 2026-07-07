<?php
/**
 * Tests for atelier_default().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DefaultsTest extends TestCase {
	public function test_returns_known_customizer_default(): void {
		self::assertSame('Hair Atelier — Tokyo', atelier_default('atelier_hero_eyebrow'));
		self::assertSame('03-0000-0000', atelier_default('atelier_shop_phone'));
		self::assertSame('', atelier_default('atelier_sns_instagram_url'));
		self::assertStringContainsString('サロンで手がけたスタイル', atelier_default('atelier_gallery_archive_intro'));
	}

	public function test_returns_empty_string_for_unknown_key(): void {
		self::assertSame('', atelier_default('atelier_unknown_key'));
	}

	public function test_footer_copyright_contains_current_year(): void {
		$copyright = atelier_default('atelier_footer_copyright');

		self::assertStringContainsString(gmdate('Y'), $copyright);
		self::assertStringContainsString('ATELIER Hair Salon', $copyright);
	}
}
