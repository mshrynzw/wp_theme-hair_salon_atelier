<?php
/**
 * PHPUnit bootstrap for WordPress-free unit tests.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

defined('ABSPATH') || define('ABSPATH', dirname(__DIR__, 3) . '/');

if (! class_exists('WP_User')) {
	class WP_User {
		public int $ID;
		public string $display_name;

		/**
		 * @param int    $id           User ID.
		 * @param string $display_name Display name.
		 */
		public function __construct(int $id = 0, string $display_name = '') {
			$this->ID           = $id;
			$this->display_name = $display_name;
		}
	}
}

$GLOBALS['atelier_test_user_meta'] = array();

function atelier_test_set_user_meta(int $user_id, string $key, mixed $value): void {
	$GLOBALS['atelier_test_user_meta'][$user_id][$key] = $value;
}

function atelier_test_reset_user_meta(): void {
	$GLOBALS['atelier_test_user_meta'] = array();
}

if (! function_exists('get_user_meta')) {
	function get_user_meta($user_id, $key = '', $single = false) {
		$meta = $GLOBALS['atelier_test_user_meta'][(int) $user_id] ?? array();
		if ('' === $key) {
			return $meta;
		}
		$value = $meta[(string) $key] ?? '';
		return $single ? $value : array($value);
	}
}

if (! function_exists('get_theme_mod')) {
	/**
	 * @param string $name    Setting name.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	function get_theme_mod($name, $default = false) {
		return $default;
	}
}

if (! function_exists('sanitize_hex_color')) {
	/**
	 * @param string $color Color string.
	 * @return string|null
	 */
	function sanitize_hex_color($color) {
		$color = trim((string) $color);
		if (preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color)) {
			return $color;
		}
		return null;
	}
}

if (! function_exists('sanitize_text_field')) {
	function sanitize_text_field($str): string {
		$str = (string) $str;
		$str = strip_tags($str);
		$str = preg_replace('/[\r\n\t]+/', ' ', $str);
		return trim($str);
	}
}

if (! function_exists('sanitize_key')) {
	function sanitize_key($key): string {
		$key = strtolower((string) $key);
		return preg_replace('/[^a-z0-9_\-]/', '', $key) ?? '';
	}
}

if (! function_exists('esc_html')) {
	function esc_html($text): string {
		return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}

if (! function_exists('esc_url')) {
	function esc_url($url): string {
		return (string) $url;
	}
}

if (! function_exists('absint')) {
	function absint($maybeint): int {
		return abs((int) $maybeint);
	}
}

if (! function_exists('__')) {
	function __($text, $domain = 'default'): string {
		return (string) $text;
	}
}

if (! function_exists('add_action')) {
	function add_action($hook_name, $callback, $priority = 10, $accepted_args = 1): bool {
		return true;
	}
}

if (! function_exists('add_filter')) {
	function add_filter($hook_name, $callback, $priority = 10, $accepted_args = 1): bool {
		return true;
	}
}

if (! function_exists('get_theme_file_uri')) {
	function get_theme_file_uri($file = ''): string {
		return 'https://example.test/theme' . (string) $file;
	}
}

if (! function_exists('wp_attachment_is_image')) {
	function wp_attachment_is_image($attachment_id): bool {
		return (int) $attachment_id > 0;
	}
}

if (! function_exists('wp_get_attachment_image_url')) {
	function wp_get_attachment_image_url($attachment_id, $size = 'thumbnail') {
		if ((int) $attachment_id <= 0) {
			return false;
		}
		return 'https://example.test/uploads/' . (int) $attachment_id . '-' . (string) $size . '.jpg';
	}
}

if (! function_exists('get_post_meta')) {
	function get_post_meta($post_id, $key = '', $single = false) {
		return '';
	}
}

if (! function_exists('wp_kses')) {
	function wp_kses($value, $allowed_html): string {
		$allowed_tags = '';
		foreach (array_keys((array) $allowed_html) as $tag) {
			$allowed_tags .= '<' . $tag . '>';
		}
		$clean = strip_tags((string) $value, $allowed_tags);
		$clean = preg_replace('/<(em|br)\b[^>]*>/i', '<$1>', $clean);
		return $clean ?? '';
	}
}

if (! function_exists('esc_attr')) {
	function esc_attr($text): string {
		return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}

if (! function_exists('wp_parse_args')) {
	/**
	 * @param array<string, mixed>|object $args
	 * @param array<string, mixed>        $defaults
	 * @return array<string, mixed>
	 */
	function wp_parse_args($args, $defaults = array()): array {
		if (is_object($args)) {
			$parsed = get_object_vars($args);
		} else {
			$parsed = (array) $args;
		}

		return array_merge($defaults, $parsed);
	}
}

if (! function_exists('wp_kses_post')) {
	function wp_kses_post($data): string {
		$data = (string) $data;
		$data = preg_replace('@<(script|style)[^>]*?>.*?</\\1>@si', '', $data);
		return strip_tags(
			$data,
			'<p><br><em><strong><a><img><figure><figcaption><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote>'
		);
	}
}

if (! function_exists('wp_strip_all_tags')) {
	function wp_strip_all_tags($string, $remove_breaks = false): string {
		$string = (string) $string;
		$string = preg_replace('@<(script|style)[^>]*?>.*?</\\1>@si', '', $string);
		return strip_tags($string);
	}
}

require_once dirname(__DIR__, 3) . '/inc/helpers.php';
require_once dirname(__DIR__, 3) . '/inc/colors.php';
require_once dirname(__DIR__, 3) . '/inc/customizer.php';
require_once dirname(__DIR__, 3) . '/inc/staff.php';
