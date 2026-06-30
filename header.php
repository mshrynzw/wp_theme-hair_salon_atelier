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

<header id="header" role="banner">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name */ __( '%s トップへ', 'hair-salon-atelier' ), get_bloginfo( 'name', 'display' ) ) ); ?>">
		<?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?>
		<?php
		$tagline = get_bloginfo( 'description', 'display' );
		if ( '' !== $tagline ) :
			?>
			<span><?php echo esc_html( $tagline ); ?></span>
		<?php endif; ?>
	</a>

	<nav class="site-nav" aria-label="<?php esc_attr_e( 'メインナビゲーション', 'hair-salon-atelier' ); ?>">
		<ul class="site-nav-list">
			<?php foreach ( atelier_get_nav_items() as $item ) : ?>
				<li>
					<a
						href="<?php echo esc_url( $item['url'] ); ?>"
						<?php echo ! empty( $item['active'] ) ? 'aria-current="page"' : ''; ?>
					><?php echo esc_html( $item['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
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
