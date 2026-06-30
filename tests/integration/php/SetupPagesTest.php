<?php
/**
 * Integration tests for setup helpers.
 *
 * @package hair-salon-atelier
 */

class SetupPagesTest extends WP_UnitTestCase {
	public function test_ensure_page_creates_page_once_and_returns_existing_id(): void {
		$first_id = atelier_ensure_page( 'integration-test-page', 'Integration Test Page' );
		$second_id = atelier_ensure_page( 'integration-test-page', 'Changed Title' );

		self::assertGreaterThan( 0, $first_id );
		self::assertSame( $first_id, $second_id );

		$page = get_post( $first_id );
		self::assertInstanceOf( WP_Post::class, $page );
		self::assertSame( 'integration-test-page', $page->post_name );
		self::assertSame( 'Integration Test Page', $page->post_title );
		self::assertSame( 'page', $page->post_type );
		self::assertSame( 'publish', $page->post_status );
	}

	public function test_seed_menu_categories_creates_default_terms_once(): void {
		delete_option( 'atelier_menu_categories_seeded' );
		foreach ( array( 'cut', 'color', 'perm', 'treatment', 'course', 'other' ) as $slug ) {
			$existing = term_exists( $slug, 'menu_category' );
			if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
				wp_delete_term( (int) $existing['term_id'], 'menu_category' );
			}
		}

		atelier_seed_menu_categories();

		$terms = get_terms(
			array(
				'taxonomy'   => 'menu_category',
				'hide_empty' => false,
				'slug'       => array( 'cut', 'color', 'perm', 'treatment', 'course', 'other' ),
			)
		);

		self::assertIsArray( $terms );
		self::assertCount( 6, $terms );
		self::assertSame( '1', get_option( 'atelier_menu_categories_seeded' ) );

		$cut = get_term_by( 'slug', 'cut', 'menu_category' );
		self::assertInstanceOf( WP_Term::class, $cut );
		self::assertSame( '10', get_term_meta( $cut->term_id, 'atelier_menu_category_order', true ) );

		atelier_seed_menu_categories();

		$terms_after_second_run = get_terms(
			array(
				'taxonomy'   => 'menu_category',
				'hide_empty' => false,
				'slug'       => array( 'cut', 'color', 'perm', 'treatment', 'course', 'other' ),
			)
		);

		self::assertIsArray( $terms_after_second_run );
		self::assertCount( 6, $terms_after_second_run );
	}
}
