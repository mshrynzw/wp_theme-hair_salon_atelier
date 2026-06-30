<?php
/**
 * 汎用フォールバックテンプレート（より具体的なテンプレが無いとき用）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<?php if ( have_posts() ) : ?>
		<?php
		// アーカイブ系（カテゴリ / タグ / 著者 / 日付など）は home.php と同じ NEWS レイアウトを再利用。
		get_template_part( 'home' );
		?>
	<?php else : ?>
		<section class="news-archive" id="news" aria-label="<?php esc_attr_e( 'コンテンツがありません', 'hair-salon-atelier' ); ?>">
			<div class="fade-up">
				<p class="section-eyebrow"><?php esc_html_e( 'Not Found', 'hair-salon-atelier' ); ?></p>
				<h1 class="section-title"><?php esc_html_e( 'コンテンツが見つかりません', 'hair-salon-atelier' ); ?></h1>
				<p class="news-archive-intro">
					<?php esc_html_e( '指定された URL に該当するコンテンツがありません。トップページからお探しください。', 'hair-salon-atelier' ); ?>
				</p>
				<p style="margin-top:2rem;">
					<a class="btn-large" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'トップへ戻る', 'hair-salon-atelier' ); ?></a>
				</p>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
