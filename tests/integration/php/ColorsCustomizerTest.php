<?php
/**
 * Integration tests for color customizer settings.
 *
 * @package hair-salon-atelier
 */

class ColorsCustomizerTest extends WP_UnitTestCase {
	public function tear_down(): void {
		foreach ( atelier_get_color_role_keys() as $role ) {
			remove_theme_mod( atelier_get_color_setting_id( $role ) );
		}
		remove_theme_mod( 'atelier_color_presets' );
		parent::tear_down();
	}

	public function test_theme_mod_overrides_palette_and_css(): void {
		set_theme_mod( 'atelier_color_text', '#224466' );
		set_theme_mod( 'atelier_color_page_bg', '#ddeeff' );

		$palette = atelier_get_color_palette();
		self::assertSame( '#224466', $palette['text'] );
		self::assertSame( '#ddeeff', $palette['page_bg'] );

		$css = atelier_get_color_palette_css();
		self::assertStringContainsString( '--color-charcoal: #224466', $css );
		self::assertStringContainsString( '--atelier-page-bg: #ddeeff', $css );
	}

	public function test_invalid_theme_mod_falls_back_to_default(): void {
		set_theme_mod( 'atelier_color_text', 'nope' );

		$palette = atelier_get_color_palette();
		self::assertSame( '#1a1a1a', $palette['text'] );
	}

	public function test_water_and_seabed_reach_js_payload_without_css(): void {
		set_theme_mod( 'atelier_color_water', '#112233' );
		set_theme_mod( 'atelier_color_seabed', '#445566' );

		$js = atelier_get_theme_colors_for_js();
		self::assertSame( '#112233', $js['water'] );
		self::assertSame( '#445566', $js['seabed'] );
		self::assertSame( '', atelier_get_color_palette_css() );
	}

	public function test_saved_presets_round_trip(): void {
		set_theme_mod(
			'atelier_color_presets',
			array(
				array(
					'id'     => 'my_preset',
					'name'   => '候補A',
					'colors' => array( 'text' => '#101010' ),
				),
			)
		);

		$presets = atelier_get_saved_color_presets();
		self::assertCount( 1, $presets );
		self::assertSame( 'my_preset', $presets[0]['id'] );
		self::assertSame( '候補A', $presets[0]['name'] );
		self::assertSame( '#101010', $presets[0]['colors']['text'] );
		self::assertSame( '#d1d8e0', $presets[0]['colors']['page_bg'] );
	}

	public function test_customizer_registers_color_section_and_controls(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		self::assertNotNull( $wp_customize->get_section( 'atelier_colors' ) );

		$presets_control = $wp_customize->get_control( 'atelier_color_presets' );
		self::assertNotNull( $presets_control );
		self::assertInstanceOf( Atelier_Customize_Color_Presets_Control::class, $presets_control );
		self::assertSame( 'atelier_color_presets', $presets_control->type );

		foreach ( atelier_get_color_role_keys() as $role ) {
			$setting_id = atelier_get_color_setting_id( $role );
			$setting    = $wp_customize->get_setting( $setting_id );
			$control    = $wp_customize->get_control( $setting_id );

			self::assertNotNull( $setting, $setting_id );
			self::assertNotNull( $control, $setting_id );
			self::assertSame( 'postMessage', $setting->transport );
			self::assertSame( 'atelier_colors', $control->section );
		}
	}
}
