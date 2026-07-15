<?php
/**
 * Tests for color palette sanitize / CSS helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ColorPaletteTest extends TestCase {
	public function test_default_palette_matches_role_definitions(): void {
		$palette = atelier_get_default_color_palette();

		self::assertSame('#d1d8e0', $palette['page_bg']);
		self::assertSame('#1a1a1a', $palette['text']);
		self::assertSame('#6a6a6a', $palette['text_muted']);
		self::assertSame('#f8f6f3', $palette['surface']);
		self::assertSame('#0a0a0a', $palette['ink']);
		self::assertSame('#fefefe', $palette['on_dark']);
		self::assertSame('#c8c8c8', $palette['subtle']);
		self::assertSame('#ffffff', $palette['water']);
		self::assertSame('#ededed', $palette['seabed']);
	}

	public function test_sanitize_hex_falls_back_to_default(): void {
		self::assertSame('#1a1a1a', atelier_sanitize_hex_color_value('', '#1a1a1a'));
		self::assertSame('#1a1a1a', atelier_sanitize_hex_color_value('not-a-color', '#1a1a1a'));
		self::assertSame('#1a1a1a', atelier_sanitize_hex_color_value(array(), '#1a1a1a'));
	}

	public function test_sanitize_hex_normalizes_short_and_long(): void {
		self::assertSame('#aabbcc', atelier_sanitize_hex_color_value('#abc', '#000000'));
		self::assertSame('#abcdef', atelier_sanitize_hex_color_value('#ABCDEF', '#000000'));
	}

	public function test_sanitize_palette_fills_missing_keys(): void {
		$palette = atelier_sanitize_color_palette(array('text' => '#112233'));

		self::assertSame('#112233', $palette['text']);
		self::assertSame('#d1d8e0', $palette['page_bg']);
		self::assertCount(count(atelier_get_color_role_keys()), $palette);
	}

	public function test_sanitize_presets_rejects_invalid_and_limits_count(): void {
		$items = array();
		for ($i = 0; $i < 15; $i++) {
			$items[] = array(
				'id'     => 'preset_' . $i,
				'name'   => '候補 ' . $i,
				'colors' => array('text' => '#123456'),
			);
		}
		$items[] = array('id' => '', 'name' => 'bad');
		$items[] = array('id' => 'dup', 'name' => 'first', 'colors' => array());
		$items[] = array('id' => 'dup', 'name' => 'second', 'colors' => array());

		$sanitized = atelier_sanitize_color_presets($items);

		self::assertCount(atelier_get_color_presets_max(), $sanitized);
		self::assertSame('preset_0', $sanitized[0]['id']);
		self::assertSame('#123456', $sanitized[0]['colors']['text']);
	}

	public function test_sanitize_presets_accepts_json_string(): void {
		$json = json_encode(
			array(
				array(
					'id'     => 'p1',
					'name'   => 'マイパレット',
					'colors' => array('page_bg' => '#ccddee'),
				),
			)
		);

		$sanitized = atelier_sanitize_color_presets($json);

		self::assertCount(1, $sanitized);
		self::assertSame('p1', $sanitized[0]['id']);
		self::assertSame('#ccddee', $sanitized[0]['colors']['page_bg']);
	}

	public function test_palette_css_empty_when_defaults(): void {
		self::assertSame('', atelier_get_color_palette_css(atelier_get_default_color_palette()));
	}

	public function test_palette_css_empty_when_only_webgl_colors_change(): void {
		$palette           = atelier_get_default_color_palette();
		$palette['water']  = '#ffeeee';
		$palette['seabed'] = '#ccddee';

		self::assertSame('', atelier_get_color_palette_css($palette));
	}

	public function test_palette_css_emits_custom_variables(): void {
		$palette           = atelier_get_default_color_palette();
		$palette['text']   = '#334455';
		$palette['page_bg'] = '#aabbcc';

		$css = atelier_get_color_palette_css($palette);

		self::assertStringContainsString('--color-charcoal: #334455', $css);
		self::assertStringContainsString('--atelier-page-bg: #aabbcc', $css);
		self::assertStringStartsWith(':root {', $css);
		self::assertStringNotContainsString('#ffeeee', $css);
	}

	public function test_theme_colors_for_js_returns_water_and_seabed(): void {
		$colors = atelier_get_theme_colors_for_js();

		self::assertSame('#ffffff', $colors['water']);
		self::assertSame('#ededed', $colors['seabed']);
	}

	public function test_builtin_presets_cover_all_roles(): void {
		$roles = atelier_get_color_role_keys();
		foreach (atelier_get_builtin_color_presets() as $key => $preset) {
			self::assertArrayHasKey('label', $preset, $key);
			self::assertArrayHasKey('colors', $preset, $key);
			foreach ($roles as $role) {
				self::assertArrayHasKey($role, $preset['colors'], $key . ':' . $role);
				self::assertMatchesRegularExpression(
					'/^#[0-9a-f]{6}$/',
					atelier_normalize_hex_color($preset['colors'][$role]),
					$key . ':' . $role
				);
			}
		}
	}
}
