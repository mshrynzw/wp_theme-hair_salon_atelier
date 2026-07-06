<?php
/**
 * Tests for statement body HTML formatting.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class StatementBodyHtmlTest extends TestCase {
	public function test_single_line_break_becomes_br(): void {
		$actual = atelier_format_statement_body_html("Line1\nLine2");

		self::assertSame("<p>Line1<br />\nLine2</p>", $actual);
	}

	public function test_blank_line_becomes_double_br(): void {
		$actual = atelier_format_statement_body_html("Line1\n\nLine2");

		self::assertSame("<p>Line1<br />\n<br />\nLine2</p>", $actual);
	}

	public function test_escapes_html(): void {
		$actual = atelier_format_statement_body_html("<script>alert(1)</script>");

		self::assertSame('<p>&lt;script&gt;alert(1)&lt;/script&gt;</p>', $actual);
	}

	public function test_returns_empty_string_for_whitespace_only(): void {
		self::assertSame('', atelier_format_statement_body_html("  \n\n  "));
	}
}
