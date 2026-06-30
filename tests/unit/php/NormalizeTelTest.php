<?php
/**
 * Tests for atelier_normalize_tel().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NormalizeTelTest extends TestCase {
	public function test_removes_separators_and_keeps_digits(): void {
		self::assertSame('0300000000', atelier_normalize_tel('03-0000-0000'));
		self::assertSame('0312345678', atelier_normalize_tel('03 (1234) 5678'));
	}

	public function test_keeps_plus_for_international_numbers(): void {
		self::assertSame('+81312345678', atelier_normalize_tel('+81-3-1234-5678'));
	}

	public function test_removes_non_ascii_digits_and_symbols(): void {
		self::assertSame('', atelier_normalize_tel('０３−１２３４−５６７８'));
		self::assertSame('031234', atelier_normalize_tel('TEL: 03 / 1234'));
	}
}
