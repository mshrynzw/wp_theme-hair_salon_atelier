<?php
/**
 * Integration tests for custom post type and taxonomy registration.
 *
 * @package hair-salon-atelier
 */

class MenuCptTest extends WP_UnitTestCase {
	public function test_menu_item_post_type_is_registered(): void {
		$post_type = get_post_type_object( 'menu_item' );

		self::assertNotNull( $post_type );
		self::assertTrue( $post_type->public );
		self::assertTrue( $post_type->has_archive );
		self::assertTrue( $post_type->show_in_rest );
		self::assertSame( 'menu', $post_type->rewrite['slug'] );
		self::assertTrue( post_type_supports( 'menu_item', 'page-attributes' ) );
	}

	public function test_menu_category_taxonomy_is_registered(): void {
		$taxonomy = get_taxonomy( 'menu_category' );

		self::assertNotFalse( $taxonomy );
		self::assertTrue( $taxonomy->hierarchical );
		self::assertTrue( $taxonomy->show_in_rest );
		self::assertSame( 'menu-category', $taxonomy->rewrite['slug'] );
		self::assertContains( 'menu_item', $taxonomy->object_type );
	}

	public function test_gallery_item_post_type_is_registered(): void {
		$post_type = get_post_type_object( 'gallery_item' );

		self::assertNotNull( $post_type );
		self::assertTrue( $post_type->public );
		self::assertTrue( $post_type->has_archive );
		self::assertTrue( $post_type->show_in_rest );
		self::assertSame( 'gallery', $post_type->rewrite['slug'] );
		self::assertTrue( post_type_supports( 'gallery_item', 'thumbnail' ) );
		self::assertTrue( post_type_supports( 'gallery_item', 'page-attributes' ) );
	}
}
