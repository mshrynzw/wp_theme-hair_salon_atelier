<?php
/**
 * 予約 CTA セクション（フロント・NEWS / MENU / STAFF 各ページ末尾で再利用）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

$phone = (string) get_theme_mod( 'atelier_shop_phone', atelier_default( 'atelier_shop_phone' ) );
$hours = (string) get_theme_mod( 'atelier_shop_hours_short', atelier_default( 'atelier_shop_hours_short' ) );
$lead  = (string) get_theme_mod( 'atelier_reserve_cta_lead', atelier_default( 'atelier_reserve_cta_lead' ) );
?>

<section id="reserve-cta" aria-label="<?php esc_attr_e( 'ご予約', 'hair-salon-atelier' ); ?>">
	<div class="fade-up">
		<p class="section-eyebrow">Reserve your moment</p>
		<h2 class="section-title" style="margin-bottom:1rem;"><?php esc_html_e( 'ご予約', 'hair-salon-atelier' ); ?> <em>— Reserve</em></h2>
		<p class="reserve-lead"><?php echo atelier_text_with_breaks( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<span class="reserve-label">TEL</span>
		<span class="reserve-number"><?php echo esc_html( $phone ); ?></span>
		<p class="reserve-hours"><?php echo esc_html( $hours ); ?></p>
		<a href="#" class="btn-large" data-reserve-open><?php esc_html_e( 'WEB予約はこちら', 'hair-salon-atelier' ); ?></a>
	</div>
</section>
