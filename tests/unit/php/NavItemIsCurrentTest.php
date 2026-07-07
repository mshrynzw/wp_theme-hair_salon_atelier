<?php
/**
 * Unit tests for nav menu helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

if ( ! class_exists( 'Walker_Nav_Menu' ) ) {
	class Walker_Nav_Menu {}
}

if ( ! class_exists( 'WP_Post' ) ) {
	class WP_Post {}
}

require_once dirname( __DIR__, 3 ) . '/inc/nav-menus.php';

class NavItemIsCurrentTest extends PHPUnit\Framework\TestCase {
	public function test_returns_true_for_current_menu_item(): void {
		self::assertTrue(
			atelier_nav_item_is_current(
				array( 'menu-item', 'current-menu-item' )
			)
		);
	}

	public function test_returns_true_for_current_menu_ancestor(): void {
		self::assertTrue(
			atelier_nav_item_is_current(
				array( 'menu-item', 'current-menu-ancestor' )
			)
		);
	}

	public function test_returns_true_for_current_menu_parent(): void {
		self::assertTrue(
			atelier_nav_item_is_current(
				array( 'menu-item', 'current-menu-parent' )
			)
		);
	}

	public function test_returns_false_for_unrelated_classes(): void {
		self::assertFalse(
			atelier_nav_item_is_current(
				array( 'menu-item', 'menu-item-type-custom' )
			)
		);
	}
}
