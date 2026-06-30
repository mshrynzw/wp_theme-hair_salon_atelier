<?php
/**
 * サイト共通フッター + 共通モーダル
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

$copyright = (string) get_theme_mod( 'atelier_footer_copyright', atelier_default( 'atelier_footer_copyright' ) );
$privacy   = (string) get_theme_mod( 'atelier_footer_privacy_url', atelier_default( 'atelier_footer_privacy_url' ) );
$tagline   = (string) get_theme_mod( 'atelier_shop_tagline', atelier_default( 'atelier_shop_tagline' ) );
$map_url   = atelier_get_shop_map_embed_url();
$phone     = (string) get_theme_mod( 'atelier_shop_phone', atelier_default( 'atelier_shop_phone' ) );
$email     = (string) get_theme_mod( 'atelier_shop_email', atelier_default( 'atelier_shop_email' ) );
$hours     = (string) get_theme_mod( 'atelier_shop_hours', atelier_default( 'atelier_shop_hours' ) );
$owner     = (string) get_theme_mod( 'atelier_shop_owner', atelier_default( 'atelier_shop_owner' ) );
$access    = (string) get_theme_mod( 'atelier_shop_access', atelier_default( 'atelier_shop_access' ) );

$sns_links = array(
	'Instagram' => array(
		'icon' => get_theme_file_uri( '/images/instagram-brands-solid-full.svg' ),
		'url'  => (string) get_theme_mod( 'atelier_sns_instagram_url', atelier_default( 'atelier_sns_instagram_url' ) ),
	),
	'X'   => array(
		'icon' => get_theme_file_uri( '/images/x-twitter-brands-solid-full.svg' ),
		'url'  => (string) get_theme_mod( 'atelier_sns_twitter_url', atelier_default( 'atelier_sns_twitter_url' ) ),
	),
	'YouTube'   => array(
		'icon' => get_theme_file_uri( '/images/youtube-brands-solid-full.svg' ),
		'url'  => (string) get_theme_mod( 'atelier_sns_youtube_url', atelier_default( 'atelier_sns_youtube_url' ) ),
	),
);
?>

<footer class="site-footer" aria-label="<?php esc_attr_e( 'フッター', 'hair-salon-atelier' ); ?>">
	<div class="footer-grid">

		<div class="footer-grid-mid">
			<div>
				<p class="footer-logo"><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></p>
				<?php
				$footer_eyebrow = get_bloginfo( 'description', 'display' );
				if ( '' !== $footer_eyebrow ) :
					?>
					<p class="footer-tagline"><?php echo esc_html( $footer_eyebrow ); ?></p>
				<?php endif; ?>
				<p class="footer-tagline" style="line-height:2;"><?php echo atelier_text_with_breaks( $tagline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

				<p class="footer-info-label"><?php esc_html_e( 'OWNER', 'hair-salon-atelier' ); ?></p>
				<p class="footer-info-value"><?php echo atelier_text_with_breaks( $owner ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

				<div class="footer-sns">
					<?php foreach ( $sns_links as $label => $data ) : ?>
						<?php if ( '' === $data['url'] ) { continue; } ?>
						<a href="<?php echo esc_url( $data['url'] ); ?>" rel="noopener" target="_blank">
							<span
								class="sns-icon"
								style="mask-image: url('<?php echo esc_url( $data['icon'] ); ?>'); -webkit-mask-image: url('<?php echo esc_url( $data['icon'] ); ?>');"
								aria-hidden="true"
							></span>
							<span><?php echo esc_html( $label ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div>
				<p class="footer-nav-title"><?php esc_html_e( 'NAVIGATION', 'hair-salon-atelier' ); ?></p>
				<nav class="footer-nav" aria-label="<?php esc_attr_e( 'フッターナビゲーション', 'hair-salon-atelier' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Top', 'hair-salon-atelier' ); ?></a>
					<?php foreach ( atelier_get_nav_items() as $item ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( ucfirst( strtolower( $item['label'] ) ) ); ?></a>
					<?php endforeach; ?>
					<a href="#" data-reserve-open><?php esc_html_e( 'Reserve', 'hair-salon-atelier' ); ?></a>
				</nav>
			</div>
		</div>

		<div>
			<p class="footer-info-label"><?php esc_html_e( 'TEL', 'hair-salon-atelier' ); ?></p>
			<p class="footer-info-value">
				<a href="tel:<?php echo esc_attr( atelier_normalize_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
			</p>

			<?php if ( '' !== $email ) : ?>
				<p class="footer-info-label"><?php esc_html_e( 'MAIL', 'hair-salon-atelier' ); ?></p>
				<p class="footer-info-value">
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</p>
			<?php endif; ?>

			<p class="footer-info-label"><?php esc_html_e( 'HOURS', 'hair-salon-atelier' ); ?></p>
			<p class="footer-info-value"><?php echo atelier_text_with_breaks( $hours ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html + nl2br ?></p>

			<p class="footer-info-label"><?php esc_html_e( 'ADDRESS', 'hair-salon-atelier' ); ?></p>
			<p class="footer-info-value"><?php echo atelier_get_shop_address_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper returns sanitized HTML ?></p>

			<p class="footer-info-label"><?php esc_html_e( 'ACCESS', 'hair-salon-atelier' ); ?></p>
			<p class="footer-info-value"><?php echo atelier_text_with_breaks( $access ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		</div>

		<div>
			<?php if ( '' !== $map_url ) : ?>
				<div class="footer-map-embed" aria-label="<?php esc_attr_e( '店舗周辺の地図', 'hair-salon-atelier' ); ?>">
					<iframe
						src="<?php echo esc_url( $map_url ); ?>"
						title="<?php esc_attr_e( '店舗周辺の地図（Google マップ）', 'hair-salon-atelier' ); ?>"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						allowfullscreen
					></iframe>
				</div>
			<?php endif; ?>
		</div>

	</div>

	<div class="footer-bottom">
		<p class="footer-copy"><?php echo esc_html( $copyright ); ?></p>
		<?php if ( '' !== $privacy ) : ?>
			<div class="footer-policy">
				<a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'プライバシーポリシー', 'hair-salon-atelier' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</footer>

<?php
get_template_part( 'template-parts/reserve-modal' );
get_template_part( 'template-parts/gallery-modal' );
get_template_part( 'template-parts/news-detail-modal' );
wp_footer();
?>
</body>
</html>
