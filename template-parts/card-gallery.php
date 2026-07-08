<?php
/**
 * GALLERY カード（フロント・アーカイブで共通）
 *
 * @package hair-salon-atelier
 *
 * @var array{
 *   item?: array<string, mixed>,
 *   index?: int,
 *   delay?: float,
 *   sizes?: string,
 *   grid_class?: string
 * } $args
 */

defined( 'ABSPATH' ) || exit;

$item = isset( $args['item'] ) && is_array( $args['item'] ) ? $args['item'] : null;
if ( ! $item || ! isset( $item['title'] ) ) {
	return;
}

$index      = isset( $args['index'] ) ? (int) $args['index'] : 0;
$delay      = isset( $args['delay'] ) ? (float) $args['delay'] : 0.0;
$sizes      = isset( $args['sizes'] ) ? (string) $args['sizes'] : '(max-width: 768px) 50vw, 30vw';
$grid_class = isset( $args['grid_class'] ) ? (string) $args['grid_class'] : '';

$classes = array( 'gallery-item', 'fade-up' );
if ( '' !== $grid_class ) {
	$classes[] = $grid_class;
}
$style = $delay > 0 ? sprintf( 'transition-delay: %.2fs;', $delay ) : '';

$gallery_id = 'gallery-' . (int) $item['id'];
$object_pos = (string) $item['object_position'];
$stylist_id = isset( $item['stylist_id'] ) ? (int) $item['stylist_id'] : 0;
$tag_slugs  = isset( $item['tag_slugs'] ) && is_array( $item['tag_slugs'] ) ? $item['tag_slugs'] : array();
$filter_tags = implode( ' ', array_map( 'strval', $tag_slugs ) );
$gallery_detail = array(
	'category'            => (string) $item['category'],
	'title'               => (string) $item['title'],
	'stylist'             => (string) $item['stylist'],
	'menu'                => (string) $item['menu'],
	'imageSrc'            => (string) $item['img_url'],
	'imageAlt'            => (string) $item['img_alt'],
	'imageObjectPosition' => '' !== $object_pos ? $object_pos : 'center 40%',
	'html'                => atelier_get_gallery_detail_html( (int) $item['id'] ),
);
?>
<button
	type="button"
	class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
	<?php if ( '' !== $style ) : ?>style="<?php echo esc_attr( $style ); ?>"<?php endif; ?>
	data-gallery-item
	data-gallery-id="<?php echo esc_attr( $gallery_id ); ?>"
	<?php if ( $stylist_id > 0 ) : ?>data-filter-stylist="<?php echo esc_attr( (string) $stylist_id ); ?>"<?php endif; ?>
	<?php if ( '' !== $filter_tags ) : ?>data-filter-tags="<?php echo esc_attr( $filter_tags ); ?>"<?php endif; ?>
	aria-haspopup="dialog"
	aria-label="<?php echo esc_attr( sprintf( /* translators: %s: 作品タイトル */ __( '作品「%s」を開く', 'hair-salon-atelier' ), (string) $item['title'] ) ); ?>"
>
	<div class="gallery-item-inner">
		<img
			class="gallery-photo"
			src="<?php echo esc_url( (string) $item['img_url'] ); ?>"
			alt="<?php echo esc_attr( (string) $item['img_alt'] ); ?>"
			loading="<?php echo $index < 3 ? 'eager' : 'lazy'; ?>"
			decoding="async"
			sizes="<?php echo esc_attr( $sizes ); ?>"
		/>
		<div class="gallery-overlay">
			<div class="gallery-overlay-content">
				<span class="gallery-overlay-title"><?php echo esc_html( (string) $item['title'] ); ?></span>
				<?php if ( '' !== (string) $item['subtitle'] ) : ?>
					<span class="gallery-overlay-sub"><?php echo esc_html( (string) $item['subtitle'] ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</button>

<script type="application/json" data-gallery-detail="<?php echo esc_attr( $gallery_id ); ?>">
<?php echo wp_json_encode( $gallery_detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>
