<?php
/**
 * 予約モーダル
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

$phone     = (string) get_theme_mod( 'atelier_shop_phone', atelier_default( 'atelier_shop_phone' ) );
$subtitle  = (string) get_theme_mod( 'atelier_reserve_subtitle', atelier_default( 'atelier_reserve_subtitle' ) );
$hours     = (string) get_theme_mod( 'atelier_shop_hours_short', atelier_default( 'atelier_shop_hours_short' ) );
$hotpepper = (string) get_theme_mod( 'atelier_reserve_hotpepper_url', atelier_default( 'atelier_reserve_hotpepper_url' ) );
$line      = (string) get_theme_mod( 'atelier_sns_line_url', atelier_default( 'atelier_sns_line_url' ) );
?>

<div
	id="reserve-modal-overlay"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'ご予約', 'hair-salon-atelier' ); ?>"
>
	<div class="reserve-modal-card">
		<button
			type="button"
			class="modal-close"
			data-reserve-close
			aria-label="<?php esc_attr_e( '閉じる', 'hair-salon-atelier' ); ?>"
			style="position:absolute;top:1rem;right:1rem;background:rgba(0,0,0,0.06);"
		>✕</button>

		<h2 class="reserve-modal-title">RESERVE</h2>
		<p class="reserve-modal-subtitle"><?php echo atelier_text_with_breaks( $subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

		<?php if ( '' !== $hotpepper ) : ?>
			<a href="<?php echo esc_url( $hotpepper ); ?>" class="reserve-option" rel="noopener" target="_blank">
				<span class="reserve-option-icon">
					<img
						src="<?php echo esc_url( get_theme_file_uri( '/images/HOT_PEPPER_Beauty.webp' ) ); ?>"
						alt=""
						width="32"
						height="32"
						decoding="async"
					/>
				</span>
				<span>
					<span class="reserve-option-title">HOT PEPPER Beauty</span>
					<span class="reserve-option-sub"><?php esc_html_e( '24時間オンライン予約', 'hair-salon-atelier' ); ?></span>
				</span>
			</a>
		<?php endif; ?>

		<?php if ( '' !== $line ) : ?>
			<a href="<?php echo esc_url( $line ); ?>" class="reserve-option" rel="noopener" target="_blank">
				<span class="reserve-option-icon">
					<img
						src="<?php echo esc_url( get_theme_file_uri( '/images/LINE_Brand_icon.webp' ) ); ?>"
						alt=""
						width="32"
						height="32"
						decoding="async"
					/>
				</span>
				<span>
					<span class="reserve-option-title">LINE<?php esc_html_e( '公式アカウント', 'hair-salon-atelier' ); ?></span>
					<span class="reserve-option-sub"><?php esc_html_e( 'メッセージで簡単予約', 'hair-salon-atelier' ); ?></span>
				</span>
			</a>
		<?php endif; ?>

		<?php if ( '' !== $hotpepper || '' !== $line ) : ?>
			<div class="reserve-divider">OR</div>
		<?php endif; ?>

		<a href="tel:<?php echo esc_attr( atelier_normalize_tel( $phone ) ); ?>" class="tel-link"><?php echo esc_html( $phone ); ?></a>
		<p class="reserve-modal-hours"><?php echo esc_html( $hours ); ?></p>
	</div>
</div>
