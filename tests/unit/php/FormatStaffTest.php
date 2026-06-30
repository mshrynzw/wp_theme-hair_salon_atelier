<?php
/**
 * Tests for atelier_format_staff().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class FormatStaffTest extends TestCase {
	protected function tearDown(): void {
		atelier_test_reset_user_meta();
		parent::tearDown();
	}

	public function test_formats_staff_with_defaults(): void {
		$user = new WP_User(10, '山田 太郎');

		$staff = atelier_format_staff($user);

		self::assertSame(10, $staff['id']);
		self::assertSame('STYLIST', $staff['role']);
		self::assertSame('', $staff['name_en']);
		self::assertSame('山田 太郎', $staff['name_ja']);
		self::assertSame(array(), $staff['skills']);
		self::assertSame('https://example.test/theme/images/staff-default.svg', $staff['photo_url']);
		self::assertSame('山田 太郎', $staff['photo_alt']);
	}

	public function test_splits_skills_by_comma_and_japanese_comma(): void {
		$user = new WP_User(11, 'Fallback Name');
		atelier_test_set_user_meta(11, 'atelier_staff_name_ja', '佐藤 花子');
		atelier_test_set_user_meta(11, 'atelier_staff_role_label', 'DIRECTOR');
		atelier_test_set_user_meta(11, 'atelier_staff_name_en', 'HANAKO SATO');
		atelier_test_set_user_meta(11, 'atelier_staff_catchphrase', '似合わせが得意です');
		atelier_test_set_user_meta(11, 'atelier_staff_skills', 'カット, カラー、  ,パーマ');
		atelier_test_set_user_meta(11, 'atelier_staff_instagram_url', 'https://www.instagram.com/example/');
		atelier_test_set_user_meta(11, 'atelier_staff_photo_align', 'full');

		$staff = atelier_format_staff($user);

		self::assertSame('DIRECTOR', $staff['role']);
		self::assertSame('HANAKO SATO', $staff['name_en']);
		self::assertSame('佐藤 花子', $staff['name_ja']);
		self::assertSame('似合わせが得意です', $staff['comment']);
		self::assertSame(array('カット', 'カラー', 'パーマ'), $staff['skills']);
		self::assertSame('https://www.instagram.com/example/', $staff['instagram']);
		self::assertSame('full', $staff['photo_align']);
	}

	public function test_uses_attachment_image_when_photo_id_exists(): void {
		$user = new WP_User(12, 'Photo User');
		atelier_test_set_user_meta(12, 'atelier_staff_photo_id', 99);

		$staff = atelier_format_staff($user);

		self::assertSame('https://example.test/uploads/99-full.jpg', $staff['photo_url']);
		self::assertSame('Photo User', $staff['photo_alt']);
	}
}
