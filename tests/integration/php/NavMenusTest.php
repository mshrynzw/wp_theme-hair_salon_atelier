<?php
/**
 * Integration tests for WordPress nav menu setup and rendering.
 *
 * @package hair-salon-atelier
 */

class NavMenusTest extends WP_UnitTestCase {
	public function set_up(): void {
		parent::set_up();
		update_option( 'permalink_structure', '/%postname%/' );
		global $wp_rewrite;
		$wp_rewrite->init();
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
	}

	public function tear_down(): void {
		$this->reset_nav_menu_locations();
		parent::tear_down();
	}

	private function reset_nav_menu_locations(): void {
		set_theme_mod( 'nav_menu_locations', array() );
	}

	public function test_ensure_nav_menu_creates_menu_once(): void {
		$first_id  = atelier_ensure_nav_menu( 'Integration Nav Menu' );
		$second_id = atelier_ensure_nav_menu( 'Integration Nav Menu' );

		self::assertGreaterThan( 0, $first_id );
		self::assertSame( $first_id, $second_id );
	}

	public function test_seed_default_nav_menu_items_matches_fallback_items(): void {
		atelier_setup_default_pages();

		$menu_id = atelier_ensure_nav_menu( 'Seed Test Menu' );
		atelier_seed_default_nav_menu_items( $menu_id );

		$menu_items = wp_get_nav_menu_items( $menu_id );
		$fallback   = atelier_get_nav_items();

		self::assertIsArray( $menu_items );
		self::assertCount( count( $fallback ), $menu_items );

		foreach ( $fallback as $index => $expected ) {
			$actual = $menu_items[ $index ];
			self::assertInstanceOf( WP_Post::class, $actual );
			self::assertSame( $expected['label'], $actual->title );
			self::assertSame( $expected['url'], $actual->url );
		}

		$before_count = count( $menu_items );
		atelier_seed_default_nav_menu_items( $menu_id );
		$after_items = wp_get_nav_menu_items( $menu_id );

		self::assertIsArray( $after_items );
		self::assertCount( $before_count, $after_items );
	}

	public function test_setup_default_menus_assigns_primary_location(): void {
		$this->reset_nav_menu_locations();
		atelier_setup_default_pages();
		atelier_setup_default_menus();

		self::assertTrue( has_nav_menu( 'primary' ) );

		$locations = get_nav_menu_locations();
		self::assertArrayHasKey( 'primary', $locations );
		self::assertArrayHasKey( 'footer', $locations );
		self::assertGreaterThan( 0, (int) $locations['primary'] );
		self::assertSame( (int) $locations['primary'], (int) $locations['footer'] );

		$menu_items = wp_get_nav_menu_items( (int) $locations['primary'] );
		self::assertIsArray( $menu_items );
		self::assertCount( 4, $menu_items );
	}

	public function test_setup_default_menus_does_not_overwrite_existing_assignment(): void {
		$this->reset_nav_menu_locations();
		atelier_setup_default_pages();

		$custom_menu_id = atelier_ensure_nav_menu( 'Custom Existing Menu' );
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $custom_menu_id,
			)
		);

		atelier_setup_default_menus();

		$locations = get_nav_menu_locations();
		self::assertSame( $custom_menu_id, (int) $locations['primary'] );
	}

	public function test_primary_nav_output_uses_assigned_menu(): void {
		$this->reset_nav_menu_locations();
		atelier_setup_default_pages();
		atelier_setup_default_menus();

		$menu_id = (int) get_nav_menu_locations()['primary'];
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'Custom News Label',
				'menu-item-url'    => home_url( '/news/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);

		ob_start();
		atelier_render_primary_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'Custom News Label', $html );
		self::assertStringContainsString( 'site-nav-list', $html );
	}

	public function test_setup_default_menus_assigns_single_existing_menu(): void {
		$this->reset_nav_menu_locations();

		$existing_menu_id = atelier_ensure_nav_menu( 'Customer Menu' );
		wp_update_nav_menu_item(
			$existing_menu_id,
			0,
			array(
				'menu-item-title'  => 'About',
				'menu-item-url'    => home_url( '/about/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);

		atelier_setup_default_menus();

		$locations = get_nav_menu_locations();
		self::assertSame( $existing_menu_id, (int) $locations['primary'] );
	}
}
