<?php
/**
 * Integration tests for staff user meta.
 *
 * @package hair-salon-atelier
 */

class StaffUserMetaTest extends WP_UnitTestCase {
	public function tear_down(): void {
		$_POST = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	public function test_saves_staff_user_meta_with_valid_nonce_and_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$user_id = self::factory()->user->create( array( 'display_name' => 'Target User' ) );

		$_POST['atelier_staff_user_nonce']    = wp_create_nonce( 'atelier_staff_user_save' );
		$_POST['atelier_staff_is_public']     = '1';
		$_POST['atelier_staff_order']         = '20';
		$_POST['atelier_staff_role_label']    = 'DIRECTOR';
		$_POST['atelier_staff_name_en']       = 'RIN OHHASHI';
		$_POST['atelier_staff_name_ja']       = '大橋 凛';
		$_POST['atelier_staff_catchphrase']   = "似合わせが得意です\n丁寧にご提案します";
		$_POST['atelier_staff_skills']        = 'カット,カラー';
		$_POST['atelier_staff_instagram_url'] = 'https://www.instagram.com/example/';
		$_POST['atelier_staff_photo_id']      = '123';
		$_POST['atelier_staff_photo_align']   = 'full';

		atelier_save_staff_user_fields( $user_id );

		self::assertSame( '1', get_user_meta( $user_id, 'atelier_staff_is_public', true ) );
		self::assertSame( '20', get_user_meta( $user_id, 'atelier_staff_order', true ) );
		self::assertSame( 'DIRECTOR', get_user_meta( $user_id, 'atelier_staff_role_label', true ) );
		self::assertSame( 'RIN OHHASHI', get_user_meta( $user_id, 'atelier_staff_name_en', true ) );
		self::assertSame( '大橋 凛', get_user_meta( $user_id, 'atelier_staff_name_ja', true ) );
		self::assertSame( "似合わせが得意です\n丁寧にご提案します", get_user_meta( $user_id, 'atelier_staff_catchphrase', true ) );
		self::assertSame( 'カット,カラー', get_user_meta( $user_id, 'atelier_staff_skills', true ) );
		self::assertSame( 'https://www.instagram.com/example/', get_user_meta( $user_id, 'atelier_staff_instagram_url', true ) );
		self::assertSame( '123', get_user_meta( $user_id, 'atelier_staff_photo_id', true ) );
		self::assertSame( 'full', get_user_meta( $user_id, 'atelier_staff_photo_align', true ) );
	}

	public function test_rejects_invalid_photo_alignment(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$user_id = self::factory()->user->create();

		$_POST['atelier_staff_user_nonce']  = wp_create_nonce( 'atelier_staff_user_save' );
		$_POST['atelier_staff_photo_align'] = 'left';

		atelier_save_staff_user_fields( $user_id );

		self::assertSame( '', get_user_meta( $user_id, 'atelier_staff_photo_align', true ) );
	}

	public function test_does_not_save_without_valid_nonce(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$user_id = self::factory()->user->create();

		$_POST['atelier_staff_user_nonce'] = 'invalid';
		$_POST['atelier_staff_name_ja']    = '保存されない名前';

		atelier_save_staff_user_fields( $user_id );

		self::assertSame( '', get_user_meta( $user_id, 'atelier_staff_name_ja', true ) );
	}

	public function test_get_public_staff_filters_and_sorts_by_order(): void {
		$first = self::factory()->user->create( array( 'display_name' => 'First' ) );
		$third = self::factory()->user->create( array( 'display_name' => 'Third' ) );
		$second = self::factory()->user->create( array( 'display_name' => 'Second' ) );
		$hidden = self::factory()->user->create( array( 'display_name' => 'Hidden' ) );

		update_user_meta( $first, 'atelier_staff_is_public', '1' );
		update_user_meta( $first, 'atelier_staff_order', 10 );
		update_user_meta( $second, 'atelier_staff_is_public', '1' );
		update_user_meta( $second, 'atelier_staff_order', 20 );
		update_user_meta( $third, 'atelier_staff_is_public', '1' );
		update_user_meta( $third, 'atelier_staff_order', 30 );
		update_user_meta( $hidden, 'atelier_staff_is_public', '' );
		update_user_meta( $hidden, 'atelier_staff_order', 1 );

		$users = atelier_get_public_staff();
		$ids   = wp_list_pluck( $users, 'ID' );

		self::assertSame( array( $first, $second, $third ), $ids );
	}
}
