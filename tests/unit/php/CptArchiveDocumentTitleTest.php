<?php
/**
 * Tests for atelier_get_cpt_archive_document_title().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CptArchiveDocumentTitleTest extends TestCase {
	public function test_returns_english_title_for_menu_and_gallery(): void {
		self::assertSame( 'Menu', atelier_get_cpt_archive_document_title( 'menu_item' ) );
		self::assertSame( 'Gallery', atelier_get_cpt_archive_document_title( 'gallery_item' ) );
	}

	public function test_returns_null_for_unknown_post_type(): void {
		self::assertNull( atelier_get_cpt_archive_document_title( 'post' ) );
		self::assertNull( atelier_get_cpt_archive_document_title( '' ) );
	}
}
