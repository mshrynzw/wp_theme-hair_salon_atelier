<?php
/**
 * Unit tests for gallery filter helpers.
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

if (! function_exists('sanitize_title')) {
	function sanitize_title($title): string {
		$title = (string) $title;
		$slug  = strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $title));
		$slug  = trim($slug, '-');
		return $slug;
	}
}

if (! function_exists('sanitize_text_field')) {
	function sanitize_text_field($str): string {
		return trim((string) $str);
	}
}

if (! function_exists('wp_unslash')) {
	function wp_unslash($value) {
		return $value;
	}
}

if (! function_exists('add_query_arg')) {
	/**
	 * @param array<string, string> $args
	 */
	function add_query_arg($args, $url): string {
		$parts = parse_url((string) $url);
		$query = array();
		if (! empty($parts['query'])) {
			parse_str((string) $parts['query'], $query);
		}
		foreach ((array) $args as $key => $value) {
			$query[(string) $key] = (string) $value;
		}
		$base = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? 'example.test') . ($parts['path'] ?? '/');
		return $base . '?' . http_build_query($query);
	}
}

if (! function_exists('get_post_type_archive_link')) {
	function get_post_type_archive_link($post_type) {
		return 'https://example.test/gallery/';
	}
}

if (! class_exists('WP_Term')) {
	class WP_Term {
		public string $slug;
		public string $name;

		public function __construct(string $slug, string $name) {
			$this->slug = $slug;
			$this->name = $name;
		}
	}
}

if (! function_exists('get_term_by')) {
	function get_term_by($field, $value, $taxonomy) {
		unset($taxonomy);
		if ( 'name' === $field && 'ハイライト' === $value ) {
			return new WP_Term('highlight', 'ハイライト');
		}
		if ( 'name' === $field && 'ボブ' === $value ) {
			return new WP_Term('%e3%83%9c%e3%83%96', 'ボブ');
		}
		if ( 'slug' === $field && ( 'highlight' === $value || '%e3%83%9c%e3%83%96' === $value ) ) {
			return 'highlight' === $value
				? new WP_Term('highlight', 'ハイライト')
				: new WP_Term('%e3%83%9c%e3%83%96', 'ボブ');
		}
		return false;
	}
}

if (! function_exists('is_wp_error')) {
	function is_wp_error($thing): bool {
		return false;
	}
}

require_once dirname(__DIR__, 3) . '/inc/gallery.php';

class GalleryFilterTest extends PHPUnit\Framework\TestCase {
	public function test_gallery_tag_token_uses_slug_for_ascii(): void {
		self::assertSame('highlight', atelier_gallery_tag_token('Highlight'));
	}

	public function test_gallery_tag_token_falls_back_for_empty_slug(): void {
		$token = atelier_gallery_tag_token('ハイライト');
		self::assertStringStartsWith('tag-', $token);
		self::assertSame(12, strlen($token));
	}

	public function test_gallery_tag_token_for_label_prefers_existing_term(): void {
		self::assertSame('highlight', atelier_gallery_tag_token_for_label('ハイライト'));
	}

	public function test_get_gallery_filter_url_builds_query(): void {
		$url = atelier_get_gallery_filter_url(
			array(
				'stylist_id' => 3,
				'tag'        => 'highlight',
			)
		);

		self::assertStringContainsString('stylist=3', $url);
		self::assertStringContainsString('filter_tag=highlight', $url);

		$query = array();
		parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
		self::assertSame('3', $query['stylist'] ?? '');
		self::assertSame('highlight', $query['filter_tag'] ?? '');
		self::assertArrayNotHasKey('tag', $query);
		self::assertArrayNotHasKey('gallery_tag', $query);
	}

	public function test_get_gallery_filter_url_returns_archive_without_filters(): void {
		self::assertSame('https://example.test/gallery/', atelier_get_gallery_filter_url());
	}

	public function test_parse_gallery_filter_query_reads_params(): void {
		$parsed = atelier_parse_gallery_filter_query(
			array(
				'stylist'    => '7',
				'filter_tag' => 'bob',
			)
		);

		self::assertSame(7, $parsed['stylist_id']);
		self::assertSame('bob', $parsed['tag']);
	}

	public function test_parse_gallery_filter_query_supports_legacy_gallery_tag_param(): void {
		$parsed = atelier_parse_gallery_filter_query(
			array(
				'stylist'     => '7',
				'gallery_tag' => 'bob',
			)
		);

		self::assertSame(7, $parsed['stylist_id']);
		self::assertSame('bob', $parsed['tag']);
	}

	public function test_parse_gallery_filter_query_supports_legacy_tag_param(): void {
		$parsed = atelier_parse_gallery_filter_query(
			array(
				'stylist' => '4',
				'tag'     => 'ボブ',
			)
		);

		self::assertSame(4, $parsed['stylist_id']);
		self::assertSame('%e3%83%9c%e3%83%96', $parsed['tag']);
	}

	public function test_get_gallery_filter_url_uses_canonical_tag_slug(): void {
		$url = atelier_get_gallery_filter_url(
			array(
				'stylist_id' => 4,
				'tag'        => 'ボブ',
			)
		);

		self::assertStringContainsString('stylist=4', $url);
		self::assertStringContainsString('filter_tag=%25e3%2583%259c%25e3%2583%2596', $url);
	}

	public function test_gallery_request_filter_moves_legacy_tag_param(): void {
		$filtered = atelier_gallery_request_filter(
			array(
				'post_type' => 'gallery_item',
				'tag'       => 'bob',
			)
		);

		self::assertArrayNotHasKey('tag', $filtered);
		self::assertSame('bob', $filtered['filter_tag']);
	}

	public function test_gallery_request_filter_moves_legacy_gallery_tag_param(): void {
		$filtered = atelier_gallery_request_filter(
			array(
				'post_type'   => 'gallery_item',
				'gallery_tag' => 'ショート',
			)
		);

		self::assertArrayNotHasKey('gallery_tag', $filtered);
		self::assertSame('ショート', $filtered['filter_tag']);
	}

	public function test_parse_gallery_filter_query_defaults_to_empty(): void {
		$parsed = atelier_parse_gallery_filter_query(array());

		self::assertSame(0, $parsed['stylist_id']);
		self::assertSame('', $parsed['tag']);
	}
}
