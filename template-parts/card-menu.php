<?php
/**
 * MENU 1 行（アコーディオン項目）
 *
 * @package hair-salon-atelier
 *
 * @var array{post?: WP_Post} $args
 */

defined( 'ABSPATH' ) || exit;

$post_obj = isset( $args['post'] ) && $args['post'] instanceof WP_Post ? $args['post'] : null;
if ( ! $post_obj ) {
	return;
}

$price  = (string) get_post_meta( $post_obj->ID, 'atelier_menu_item_price', true );
$suffix = (string) get_post_meta( $post_obj->ID, 'atelier_menu_item_price_suffix', true );

$description = $post_obj->post_excerpt;
if ( '' === trim( (string) $description ) ) {
	$description = wp_strip_all_tags( (string) $post_obj->post_content );
}
$description = trim( (string) $description );
?>
<div class="accordion-item">
	<div class="accordion-header">
		<div><span class="accordion-title"><?php echo esc_html( (string) $post_obj->post_title ); ?></span></div>
		<div class="menu-actions">
			<?php if ( '' !== $price ) : ?>
				<span class="accordion-price"><?php echo esc_html( $price ); ?><?php if ( '' !== $suffix ) : ?><sub><?php echo esc_html( $suffix ); ?></sub><?php endif; ?></span>
			<?php endif; ?>
			<span class="accordion-icon">+</span>
		</div>
	</div>
	<?php if ( '' !== $description ) : ?>
		<div class="accordion-body">
			<div class="accordion-content"><?php echo esc_html( $description ); ?></div>
		</div>
	<?php endif; ?>
</div>
