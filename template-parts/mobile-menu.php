<?php
/**
 * モバイルメニュー（ハンバーガーから開く）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;
?>
<div
	id="mobile-menu"
	role="dialog"
	aria-label="<?php esc_attr_e( 'モバイルメニュー', 'hair-salon-atelier' ); ?>"
	aria-modal="true"
>
	<button
		type="button"
		class="mobile-menu-close"
		aria-label="<?php esc_attr_e( 'メニューを閉じる', 'hair-salon-atelier' ); ?>"
		data-mobile-menu-close
	>✕</button>

	<nav class="mobile-menu-nav" aria-label="<?php esc_attr_e( 'モバイルナビゲーション', 'hair-salon-atelier' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'TOP', 'hair-salon-atelier' ); ?></a>
		<?php atelier_render_primary_nav_links( array( 'title_case' => true ) ); ?>
		<a href="#" class="hero-cta-primary" data-reserve-open data-mobile-menu-close>RESERVE</a>
	</nav>
</div>
