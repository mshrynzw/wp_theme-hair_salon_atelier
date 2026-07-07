<?php
/**
 * Integration tests for custom site logo rendering.
 *
 * @package hair-salon-atelier
 */

class SiteLogoTest extends WP_UnitTestCase {
	/**
	 * @param string $title Attachment title.
	 * @return int
	 */
	private function create_logo_attachment( string $title = 'Site Logo' ): int {
		$file = dirname( __DIR__, 3 ) . '/vendor/wp-phpunit/wp-phpunit/data/images/test-image.jpg';
		if ( ! is_readable( $file ) ) {
			$this->markTestSkipped( 'WordPress test image fixture is unavailable.' );
		}

		return (int) self::factory()->attachment->create_upload_object(
			$file,
			0,
			array(
				'post_title' => $title,
			)
		);
	}

	public function tear_down(): void {
		remove_theme_mod( 'custom_logo' );
		parent::tear_down();
	}

	public function test_custom_logo_theme_mod_enables_has_custom_logo(): void {
		$attachment_id = $this->create_logo_attachment( 'Site Logo' );

		set_theme_mod( 'custom_logo', $attachment_id );

		self::assertTrue( has_custom_logo() );
		self::assertSame( $attachment_id, (int) get_theme_mod( 'custom_logo' ) );
	}

	public function test_render_site_logo_outputs_attachment_image_when_set(): void {
		$attachment_id = $this->create_logo_attachment( 'Rendered Logo' );
		set_theme_mod( 'custom_logo', $attachment_id );

		$site_name = (string) get_bloginfo( 'name', 'display' );
		$logo_url  = (string) wp_get_attachment_image_url( $attachment_id, 'full' );

		ob_start();
		atelier_render_site_logo( array( 'variant' => 'header' ) );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'class="logo"', $html );
		self::assertStringContainsString( 'site-logo-image', $html );
		self::assertStringContainsString( '<img', $html );
		self::assertStringContainsString( esc_url( $logo_url ), $html );
		self::assertStringContainsString( 'alt="' . esc_attr( $site_name ) . '"', $html );
	}

	public function test_render_site_logo_falls_back_to_site_name_without_logo(): void {
		remove_theme_mod( 'custom_logo' );

		ob_start();
		atelier_render_site_logo( array( 'variant' => 'footer' ) );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '<p class="footer-logo">', $html );
		self::assertStringContainsString( get_bloginfo( 'name', 'display' ), $html );
		self::assertStringNotContainsString( '<img', $html );
	}
}