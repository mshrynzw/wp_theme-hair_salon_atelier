<?php
/**
 * Unit tests for atelier_get_post_tag_names().
 *
 * @package hair-salon-atelier
 */

declare(strict_types=1);

if (! class_exists('WP_Post')) {
	class WP_Post {}
}

$GLOBALS['atelier_test_posts']     = array();
$GLOBALS['atelier_test_post_tags'] = array();

function atelier_test_set_post(int $post_id, WP_Post $post): void {
	$GLOBALS['atelier_test_posts'][$post_id] = $post;
}

function atelier_test_set_post_tags(int $post_id, array $tags): void {
	$GLOBALS['atelier_test_post_tags'][$post_id] = $tags;
}

function atelier_test_reset_post_tags(): void {
	$GLOBALS['atelier_test_posts']     = array();
	$GLOBALS['atelier_test_post_tags'] = array();
}

if (! function_exists('get_post')) {
	function get_post($post = null) {
		if ($post instanceof WP_Post) {
			return $post;
		}
		$post_id = (int) $post;
		return $GLOBALS['atelier_test_posts'][$post_id] ?? null;
	}
}

if (! function_exists('get_the_tags')) {
	function get_the_tags($post_id = 0) {
		$post_id = (int) $post_id;
		return $GLOBALS['atelier_test_post_tags'][$post_id] ?? false;
	}
}

use PHPUnit\Framework\TestCase;

final class PostTagNamesTest extends TestCase {
	protected function tearDown(): void {
		atelier_test_reset_post_tags();
		parent::tearDown();
	}

	public function test_returns_empty_array_for_invalid_post(): void {
		self::assertSame(array(), atelier_get_post_tag_names(null));
		self::assertSame(array(), atelier_get_post_tag_names(999));
	}

	public function test_returns_tag_names_in_order(): void {
		$post    = new WP_Post();
		$post->ID = 42;
		atelier_test_set_post(42, $post);
		atelier_test_set_post_tags(
			42,
			array(
				new WP_Term('campaign', 'キャンペーン'),
				new WP_Term('spring', '春'),
			)
		);

		self::assertSame(
			array('キャンペーン', '春'),
			atelier_get_post_tag_names($post)
		);
	}

	public function test_skips_non_term_items(): void {
		$post    = new WP_Post();
		$post->ID = 7;
		atelier_test_set_post(7, $post);
		atelier_test_set_post_tags(
			7,
			array(
				new WP_Term('event', 'イベント'),
				'invalid',
			)
		);

		self::assertSame(array('イベント'), atelier_get_post_tag_names($post));
	}
}
