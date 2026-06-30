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
?>
<button
	type="button"
	class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
	<?php if ( '' !== $style ) : ?>style="<?php echo esc_attr( $style ); ?>"<?php endif; ?>
	data-gallery-item
	data-gallery-category="<?php echo esc_attr( (string) $item['category'] ); ?>"
	data-gallery-title="<?php echo esc_attr( (string) $item['title'] ); ?>"
	data-gallery-desc="<?php echo esc_attr( (string) $item['description'] ); ?>"
	data-gallery-staff="<?php echo esc_attr( (string) $item['stylist'] ); ?>"
	data-gallery-menu="<?php echo esc_attr( (string) $item['menu'] ); ?>"
	data-gallery-img="<?php echo esc_url( (string) $item['img_url'] ); ?>"
	data-gallery-object-position="<?php echo esc_attr( (string) $item['object_position'] ); ?>"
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
