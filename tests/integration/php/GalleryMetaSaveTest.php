<?php
/**
 * Integration tests for gallery item meta saving.
 *
 * @package hair-salon-atelier
 */

class GalleryMetaSaveTest extends WP_UnitTestCase {
	public function tear_down(): void {
		$_POST = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	public function test_saves_gallery_meta_with_valid_nonce_and_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'gallery_item' ) );

		$_POST['atelier_gallery_item_meta_nonce']     = wp_create_nonce( 'atelier_gallery_item_meta_save' );
		$_POST['atelier_gallery_category']            = 'カット × カラー';
		$_POST['atelier_gallery_subtitle']            = 'ハイライト';
		$_POST['atelier_gallery_stylist']             = '大橋 凛';
		$_POST['atelier_gallery_menu']                = 'ハイライトカラー + カット';
		$_POST['atelier_gallery_object_position']     = 'center 40%';

		atelier_gallery_item_meta_save( $post_id );

		self::assertSame( 'カット × カラー', get_post_meta( $post_id, 'atelier_gallery_category', true ) );
		self::assertSame( 'ハイライト', get_post_meta( $post_id, 'atelier_gallery_subtitle', true ) );
		self::assertSame( '大橋 凛', get_post_meta( $post_id, 'atelier_gallery_stylist', true ) );
		self::assertSame( 'ハイライトカラー + カット', get_post_meta( $post_id, 'atelier_gallery_menu', true ) );
		self::assertSame( 'center 40%', get_post_meta( $post_id, 'atelier_gallery_object_position', true ) );
	}

	public function test_saves_stylist_id_and_syncs_display_name(): void {
		$stylist_id = self::factory()->user->create(
			array(
				'role'         => 'author',
				'display_name' => 'Fallback Name',
			)
		);
		update_user_meta( $stylist_id, 'atelier_staff_name_ja', '大橋 凛' );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'gallery_item' ) );

		$_POST['atelier_gallery_item_meta_nonce'] = wp_create_nonce( 'atelier_gallery_item_meta_save' );
		$_POST['atelier_gallery_stylist_id']      = (string) $stylist_id;

		atelier_gallery_item_meta_save( $post_id );

		self::assertSame( $stylist_id, (int) get_post_meta( $post_id, 'atelier_gallery_stylist_id', true ) );
		self::assertSame( '大橋 凛', get_post_meta( $post_id, 'atelier_gallery_stylist', true ) );
		self::assertSame( $stylist_id, atelier_resolve_gallery_stylist_id( $post_id ) );
	}

	public function test_resolve_gallery_stylist_id_falls_back_to_display_name(): void {
		$stylist_id = self::factory()->user->create( array( 'role' => 'author' ) );
		update_user_meta( $stylist_id, 'atelier_staff_is_public', '1' );
		update_user_meta( $stylist_id, 'atelier_staff_name_ja', '森田 海' );

		$post_id = self::factory()->post->create( array( 'post_type' => 'gallery_item' ) );
		update_post_meta( $post_id, 'atelier_gallery_stylist', '森田 海' );

		self::assertSame( $stylist_id, atelier_resolve_gallery_stylist_id( $post_id ) );
	}

	public function test_does_not_save_without_valid_nonce(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'gallery_item' ) );

		$_POST['atelier_gallery_item_meta_nonce'] = 'invalid';
		$_POST['atelier_gallery_category']        = 'カラー';

		atelier_gallery_item_meta_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_gallery_category', true ) );
	}

	public function test_does_not_save_without_edit_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'gallery_item' ) );

		$_POST['atelier_gallery_item_meta_nonce'] = wp_create_nonce( 'atelier_gallery_item_meta_save' );
		$_POST['atelier_gallery_category']        = 'カラー';

		atelier_gallery_item_meta_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_gallery_category', true ) );
	}

	public function test_does_not_save_for_other_post_type(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'post' ) );

		$_POST['atelier_gallery_item_meta_nonce'] = wp_create_nonce( 'atelier_gallery_item_meta_save' );
		$_POST['atelier_gallery_category']        = 'カラー';

		atelier_gallery_item_meta_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_gallery_category', true ) );
	}
}
