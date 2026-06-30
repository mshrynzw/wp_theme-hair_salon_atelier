<?php
/**
 * 404
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<section class="single-post-article" aria-label="<?php esc_attr_e( 'ページが見つかりません', 'hair-salon-atelier' ); ?>">
		<div class="single-post-inner" style="text-align:center;">
			<p class="section-eyebrow" style="justify-content:center;">404 — Not Found</p>
			<h1 class="single-post-title"><?php esc_html_e( 'ページが見つかりませんでした', 'hair-salon-atelier' ); ?></h1>
			<p class="single-post-content" style="margin-top:1.5rem;">
				<?php esc_html_e( 'お探しのページは移動または削除された可能性があります。', 'hair-salon-atelier' ); ?>
			</p>
			<p style="margin-top:2.5rem;">
				<a class="btn-large" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'トップへ戻る', 'hair-salon-atelier' ); ?></a>
			</p>
		</div>
	</section>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
