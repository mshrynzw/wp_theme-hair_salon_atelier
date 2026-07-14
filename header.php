<?php
/**
 * サイト共通ヘッダー
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<canvas id="water-bg" class="water-bg-canvas" aria-hidden="true"></canvas>

<header id="header" role="banner">
	<?php atelier_render_site_logo( array( 'variant' => 'header' ) ); ?>

	<nav class="site-nav" aria-label="<?php esc_attr_e( 'メインナビゲーション', 'hair-salon-atelier' ); ?>">
		<?php atelier_render_primary_nav(); ?>
	</nav>

	<div class="header-actions">
		<a
			href="#"
			class="btn-reserve"
			data-reserve-open
			aria-label="<?php esc_attr_e( '予約する', 'hair-salon-atelier' ); ?>"
		><?php esc_html_e( 'RESERVE / ご予約', 'hair-salon-atelier' ); ?></a>

		<button
			type="button"
			class="hamburger"
			aria-label="<?php esc_attr_e( 'メニューを開く', 'hair-salon-atelier' ); ?>"
			data-mobile-menu-open
		>
			<span></span><span></span><span></span>
		</button>
	</div>
</header>

<?php get_template_part( 'template-parts/mobile-menu' ); ?>
