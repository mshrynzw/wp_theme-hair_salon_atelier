<?php
/**
 * パンくずリスト（テンプレ階層に応じて簡易表示）
 *
 * @package hair-salon-atelier
 *
 * @var array{trail?: array<int, array{label:string, url?:string}>} $args
 */

defined( 'ABSPATH' ) || exit;

$trail = isset( $args['trail'] ) && is_array( $args['trail'] ) ? $args['trail'] : array();
if ( empty( $trail ) ) {
	return;
}
?>
<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'パンくずリスト', 'hair-salon-atelier' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'TOP', 'hair-salon-atelier' ); ?></a>
	<?php foreach ( $trail as $node ) : ?>
		<span class="breadcrumb-sep">/</span>
		<?php if ( ! empty( $node['url'] ) ) : ?>
			<a href="<?php echo esc_url( $node['url'] ); ?>"><?php echo esc_html( $node['label'] ); ?></a>
		<?php else : ?>
			<span><?php echo esc_html( $node['label'] ); ?></span>
		<?php endif; ?>
	<?php endforeach; ?>
</nav>
