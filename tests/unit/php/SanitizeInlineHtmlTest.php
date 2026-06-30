<?php
/**
 * Tests for inline HTML and line-break helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SanitizeInlineHtmlTest extends TestCase {
	public function test_allows_em_and_br_only(): void {
		$actual = atelier_sanitize_inline_html('<strong>Bold</strong><em class="x">Em</em><br><script>alert(1)</script>');

		self::assertStringNotContainsString('<strong>', $actual);
		self::assertStringContainsString('<em>Em</em>', $actual);
		self::assertStringContainsString('<br>', $actual);
		self::assertStringNotContainsString('<script>', $actual);
	}

	public function test_returns_empty_string_for_non_string_input(): void {
		self::assertSame('', atelier_sanitize_inline_html(array('not string')));
	}

	public function test_text_with_breaks_escapes_html_and_preserves_line_breaks(): void {
		$actual = atelier_text_with_breaks("<b>Line1</b>\nLine2");

		self::assertSame("&lt;b&gt;Line1&lt;/b&gt;<br />\nLine2", $actual);
	}
}
