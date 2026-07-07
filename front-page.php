<?php
/**
 * フロントページ（sample-html/index.html 相当）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_image    = atelier_get_hero_image_attrs();
$hero_eyebrow  = (string) get_theme_mod( 'atelier_hero_eyebrow', atelier_default( 'atelier_hero_eyebrow' ) );
$hero_title    = atelier_get_hero_title_html();
$hero_subtitle = (string) get_theme_mod( 'atelier_hero_subtitle', atelier_default( 'atelier_hero_subtitle' ) );
$cta_primary   = (string) get_theme_mod( 'atelier_hero_cta_primary_label', atelier_default( 'atelier_hero_cta_primary_label' ) );
$cta_secondary = (string) get_theme_mod( 'atelier_hero_cta_secondary_label', atelier_default( 'atelier_hero_cta_secondary_label' ) );

$statement_eyebrow = (string) get_theme_mod( 'atelier_statement_eyebrow', atelier_default( 'atelier_statement_eyebrow' ) );
$statement_title   = atelier_get_statement_title_html();
$statement_body    = atelier_get_statement_body_html();

$gallery_posts = atelier_get_gallery_items_front();
?>

<main>

	<!-- HERO -->
	<section id="hero" aria-label="<?php esc_attr_e( 'ヒーロービジュアル', 'hair-salon-atelier' ); ?>">
		<div class="hero-bg"></div>
		<div class="hero-grid-overlay"></div>

		<div class="hero-photo-main">
			<img
				class="hero-photo"
				src="<?php echo esc_url( $hero_image['url'] ); ?>"
				alt="<?php echo esc_attr( $hero_image['alt'] ); ?>"
				decoding="async"
				fetchpriority="high"
				loading="eager"
			/>
		</div>

		<div class="hero-content">
			<p class="hero-eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
			<h1 class="hero-title"><?php echo $hero_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper returns sanitized HTML with only <em>/<br> ?></h1>
			<?php if ( '' !== $hero_subtitle ) : ?>
				<p class="hero-subtitle"><?php echo atelier_text_with_breaks( $hero_subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<div class="hero-cta-group">
				<a href="#" class="hero-cta-primary" data-reserve-open><?php echo esc_html( $cta_primary ); ?></a>
				<a href="#gallery" class="hero-cta-secondary">
					<span class="hr"></span>
					<?php echo esc_html( $cta_secondary ); ?>
				</a>
			</div>
		</div>

		<div class="hero-scroll-indicator">
			<div class="scroll-line"></div>
			<span class="scroll-text">SCROLL</span>
		</div>
	</section>

	<!-- STATEMENT -->
	<section id="statement">
		<div class="fade-up">
			<p class="section-eyebrow"><?php echo esc_html( $statement_eyebrow ); ?></p>
			<h2 class="statement-text"><?php echo $statement_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<div class="statement-divider"></div>
		</div>
		<div class="fade-up" style="transition-delay:0.15s;">
			<div class="statement-body"><?php echo $statement_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<a href="#gallery" class="section-link" style="margin-top:2rem;">
				<span><?php esc_html_e( 'GALLERY を見る', 'hair-salon-atelier' ); ?></span>
				<span class="hr"></span>
			</a>
		</div>
	</section>

	<!-- GALLERY -->
	<section id="gallery" aria-label="<?php esc_attr_e( 'ギャラリー', 'hair-salon-atelier' ); ?>">
		<div class="section-head">
			<div class="fade-up">
				<p class="section-eyebrow">Where hair becomes art</p>
				<h2 class="section-title"><?php esc_html_e( '作品', 'hair-salon-atelier' ); ?> <em>— Gallery</em></h2>
			</div>
			<?php
			$gallery_url = atelier_get_gallery_archive_url();
			?>
			<a href="<?php echo esc_url( (string) $gallery_url ); ?>" class="section-link fade-up" style="transition-delay:0.1s;">
				ALL GALLERY
				<span class="hr"></span>
			</a>
		</div>

		<?php if ( ! empty( $gallery_posts ) ) : ?>
			<div class="gallery-grid" role="list">
				<?php foreach ( $gallery_posts as $i => $gp ) :
					$item = atelier_format_gallery_item( $gp );
					get_template_part(
						'template-parts/card-gallery',
						null,
						array(
							'item'       => $item,
							'index'      => $i,
							'delay'      => 0.05 * ( $i + 1 ),
							'grid_class' => 'g' . ( $i + 1 ),
							'sizes'      => '(max-width: 768px) 50vw, (max-width: 1024px) 50vw, 30vw',
						)
					);
				endforeach; ?>
			</div>
		<?php else : ?>
			<p style="margin-top:3rem;color:var(--color-gray);">
				<?php esc_html_e( 'まだ作品が登録されていません。管理画面 > ギャラリー から作品を追加してください（推奨 6 件）。', 'hair-salon-atelier' ); ?>
			</p>
		<?php endif; ?>
	</section>

	<!-- NEWS -->
	<?php
	$news_posts = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
		)
	);
	?>
	<?php if ( ! empty( $news_posts ) ) : ?>
		<section id="news" aria-label="<?php esc_attr_e( 'ニュース', 'hair-salon-atelier' ); ?>">
			<div class="section-head">
				<div class="fade-up">
					<p class="section-eyebrow">Stories &amp; updates</p>
					<h2 class="section-title"><?php esc_html_e( '最新情報', 'hair-salon-atelier' ); ?> <em>— News</em></h2>
				</div>
				<?php
				$page_for_posts = (int) get_option( 'page_for_posts' );
				$news_url       = $page_for_posts > 0 ? get_permalink( $page_for_posts ) : home_url( '/news/' );
				?>
				<a href="<?php echo esc_url( (string) $news_url ); ?>" class="section-link">
					ALL NEWS
					<span class="hr"></span>
				</a>
			</div>

			<div class="news-grid">
				<?php foreach ( $news_posts as $i => $np ) :
					get_template_part(
						'template-parts/card-news',
						null,
						array(
							'post'  => $np,
							'delay' => 0.05 + 0.05 * $i,
						)
					);
				endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>

</main>

<?php
get_footer();
