<?php
/**
 * Tests for atelier_sanitize_gap_rem().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SanitizeGapRemTest extends TestCase {
	public function test_returns_default_for_non_numeric(): void {
		self::assertSame(0.5, atelier_sanitize_gap_rem(''));
		self::assertSame(0.5, atelier_sanitize_gap_rem('invalid'));
		self::assertSame(0.5, atelier_sanitize_gap_rem(array()));
	}

	public function test_clamps_to_valid_range(): void {
		self::assertSame(0.0, atelier_sanitize_gap_rem(-1));
		self::assertSame(3.0, atelier_sanitize_gap_rem(5));
		self::assertSame(1.25, atelier_sanitize_gap_rem(1.25));
	}

	public function test_rounds_to_two_decimal_places(): void {
		self::assertSame(0.12, atelier_sanitize_gap_rem(0.1234));
	}

	public function test_archive_sanitize_uses_archive_default_for_invalid_value(): void {
		self::assertSame(0.5, atelier_sanitize_gallery_archive_grid_gap('invalid'));
	}
}
