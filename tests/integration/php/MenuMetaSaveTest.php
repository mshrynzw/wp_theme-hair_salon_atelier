<?php
/**
 * Integration tests for menu item meta saving.
 *
 * @package hair-salon-atelier
 */

class MenuMetaSaveTest extends WP_UnitTestCase {
	public function tear_down(): void {
		$_POST = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	public function test_saves_price_meta_with_valid_nonce_and_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['atelier_menu_item_price_nonce']  = wp_create_nonce( 'atelier_menu_item_price_save' );
		$_POST['atelier_menu_item_price']        = '¥6,600';
		$_POST['atelier_menu_item_price_suffix'] = '〜';

		atelier_menu_item_price_save( $post_id );

		self::assertSame( '¥6,600', get_post_meta( $post_id, 'atelier_menu_item_price', true ) );
		self::assertSame( '〜', get_post_meta( $post_id, 'atelier_menu_item_price_suffix', true ) );
	}

	public function test_does_not_save_without_valid_nonce(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['atelier_menu_item_price_nonce'] = 'invalid';
		$_POST['atelier_menu_item_price']       = '¥9,900';

		atelier_menu_item_price_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_menu_item_price', true ) );
	}

	public function test_does_not_save_without_edit_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['atelier_menu_item_price_nonce'] = wp_create_nonce( 'atelier_menu_item_price_save' );
		$_POST['atelier_menu_item_price']       = '¥9,900';

		atelier_menu_item_price_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_menu_item_price', true ) );
	}

	public function test_does_not_save_for_other_post_type(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'post' ) );

		$_POST['atelier_menu_item_price_nonce'] = wp_create_nonce( 'atelier_menu_item_price_save' );
		$_POST['atelier_menu_item_price']       = '¥9,900';

		atelier_menu_item_price_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'atelier_menu_item_price', true ) );
	}
}
