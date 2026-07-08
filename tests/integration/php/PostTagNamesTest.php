<?php
/**
 * Integration tests for atelier_get_post_tag_names().
 *
 * @package hair-salon-atelier
 */

class PostTagNamesTest extends WP_UnitTestCase {
	public function test_returns_assigned_post_tag_names(): void {
		$post_id = self::factory()->post->create();
		wp_set_object_terms( $post_id, array( 'campaign', 'spring' ), 'post_tag' );

		$names = atelier_get_post_tag_names( $post_id );

		self::assertContains( 'campaign', $names );
		self::assertContains( 'spring', $names );
		self::assertCount( 2, $names );
	}

	public function test_returns_empty_array_when_post_has_no_tags(): void {
		$post_id = self::factory()->post->create();

		self::assertSame( array(), atelier_get_post_tag_names( $post_id ) );
	}
}
