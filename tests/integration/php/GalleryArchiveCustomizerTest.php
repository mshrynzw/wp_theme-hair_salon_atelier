<?php
/**
 * Integration tests for gallery archive customizer settings.
 *
 * @package hair-salon-atelier
 */

class GalleryArchiveCustomizerTest extends WP_UnitTestCase {
	public function tear_down(): void {
		remove_theme_mod( 'atelier_gallery_archive_grid_gap' );
		parent::tear_down();
	}

	public function test_theme_mod_overrides_gallery_archive_grid_gap(): void {
		set_theme_mod( 'atelier_gallery_archive_grid_gap', 1.25 );

		self::assertSame( 1.25, atelier_get_gallery_archive_grid_gap_rem() );
		self::assertSame(
			':root { --atelier-gallery-archive-grid-gap: 1.25rem; }',
			atelier_get_gallery_archive_grid_gap_css()
		);
	}

	public function test_sanitize_clamps_saved_theme_mod_on_read(): void {
		set_theme_mod( 'atelier_gallery_archive_grid_gap', 9 );

		self::assertSame( 3.0, atelier_get_gallery_archive_grid_gap_rem() );
	}

	public function test_customizer_registers_gallery_archive_gap_setting(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$setting = $wp_customize->get_setting( 'atelier_gallery_archive_grid_gap' );
		$control   = $wp_customize->get_control( 'atelier_gallery_archive_grid_gap' );

		self::assertNotNull( $setting );
		self::assertNotNull( $control );
		self::assertSame( 0.5, (float) $setting->default );
		self::assertSame( 'atelier_gallery_archive', $control->section );
		self::assertInstanceOf( Atelier_Customize_Gap_Rem_Control::class, $control );
		self::assertSame( 'atelier_gap_rem', $control->type );
	}
}
