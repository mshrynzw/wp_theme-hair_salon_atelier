<?php
/**
 * Tests for front page gallery grid gap helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class FrontGalleryGridGapTest extends TestCase {
	public function test_default_gap_css_uses_fallback_value(): void {
		self::assertSame( 0.5, atelier_get_default_front_gallery_grid_gap_rem() );
		self::assertSame( 0.5, atelier_get_front_gallery_grid_gap_rem() );
		self::assertSame(
			':root { --atelier-gallery-grid-gap: 0.5rem; }',
			atelier_get_front_gallery_grid_gap_css()
		);
	}

	public function test_default_key_is_defined(): void {
		self::assertSame('0.5', atelier_default('atelier_front_gallery_grid_gap'));
		self::assertSame('0.5', atelier_default('atelier_gallery_archive_grid_gap'));
	}

	public function test_archive_default_gap_css_uses_fallback_value(): void {
		self::assertSame(0.5, atelier_get_gallery_archive_grid_gap_rem());
		self::assertSame(
			':root { --atelier-gallery-archive-grid-gap: 0.5rem; }',
			atelier_get_gallery_archive_grid_gap_css()
		);
	}
}
