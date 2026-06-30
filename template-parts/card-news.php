<?php
/**
 * NEWS カード（ループ内で利用）
 *
 * @package hair-salon-atelier
 *
 * @var array{post?: WP_Post, delay?: float} $args
 */

defined( 'ABSPATH' ) || exit;

$post_obj = isset( $args['post'] ) && $args['post'] instanceof WP_Post ? $args['post'] : null;
if ( ! $post_obj ) {
	global $post;
	$post_obj = $post;
}
if ( ! $post_obj instanceof WP_Post ) {
	return;
}

$delay = isset( $args['delay'] ) ? (float) $args['delay'] : 0.0;
$thumb = atelier_get_post_thumbnail_attrs( $post_obj );
$date  = atelier_format_post_date( $post_obj );
$tag   = atelier_get_post_primary_tag( $post_obj );

$term_tokens = array();
foreach ( (array) get_the_category( $post_obj->ID ) as $cat ) {
	if ( $cat instanceof WP_Term ) {
		$term_tokens[] = 'category:' . $cat->slug;
	}
}
foreach ( (array) get_the_tags( $post_obj->ID ) as $post_tag ) {
	if ( $post_tag instanceof WP_Term ) {
		$term_tokens[] = 'post_tag:' . $post_tag->slug;
	}
}
$terms_attr = implode( ' ', $term_tokens );

$content = strip_shortcodes( (string) $post_obj->post_content );
$paragraphs = preg_split( '/\r?\n\r?\n+/', $content );
$paragraphs = is_array( $paragraphs ) ? $paragraphs : array();
$html_parts = array();
foreach ( $paragraphs as $p ) {
	$p = trim( wp_strip_all_tags( $p ) );
	if ( '' === $p ) {
		continue;
	}
	$html_parts[] = '<p>' . esc_html( $p ) . '</p>';
}
if ( empty( $html_parts ) && '' !== $post_obj->post_excerpt ) {
	$html_parts[] = '<p>' . esc_html( $post_obj->post_excerpt ) . '</p>';
}
$detail_html = implode( '', $html_parts );

$news_detail = array(
	'tag'                 => $tag,
	'title'               => (string) $post_obj->post_title,
	'date'                => $date,
	'imageSrc'            => $thumb['url'],
	'imageAlt'            => $thumb['alt'],
	'imageObjectPosition' => 'center 45%',
	'html'                => $detail_html,
);

$news_id = 'news-' . (int) $post_obj->ID;
$style   = $delay > 0 ? sprintf( 'transition-delay: %.2fs;', $delay ) : '';
?>
<button
	type="button"
	class="news-card fade-up"
	<?php if ( '' !== $style ) : ?>style="<?php echo esc_attr( $style ); ?>"<?php endif; ?>
	data-news-id="<?php echo esc_attr( $news_id ); ?>"
	data-terms="<?php echo esc_attr( $terms_attr ); ?>"
	aria-haspopup="dialog"
>
	<div class="news-thumb">
		<img
			class="news-thumb-img"
			src="<?php echo esc_url( $thumb['url'] ); ?>"
			alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
			loading="lazy"
			decoding="async"
			sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
		/>
	</div>
	<div class="news-body">
		<span class="news-tag"><?php echo esc_html( $tag ); ?></span>
		<h3 class="news-title"><?php echo esc_html( $post_obj->post_title ); ?></h3>
		<p class="news-date"><?php echo esc_html( $date ); ?></p>
	</div>
</button>

<script type="application/json" data-news-detail="<?php echo esc_attr( $news_id ); ?>">
<?php echo wp_json_encode( $news_detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>
