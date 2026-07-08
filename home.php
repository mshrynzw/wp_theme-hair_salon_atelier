<?php
/**
 * NEWS（投稿）一覧テンプレート（sample-html/news.html 相当）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_for_posts = (int) get_option( 'page_for_posts' );
$intro = '';
if ( $page_for_posts > 0 ) {
	$blog_page = get_post( $page_for_posts );
	if ( $blog_page instanceof WP_Post ) {
		$intro = trim( wp_strip_all_tags( (string) $blog_page->post_content ) );
	}
}
if ( '' === $intro ) {
	$intro = __( 'サロンからのお知らせ、季節のスタイル、イベント情報などを掲載しています。', 'hair-salon-atelier' );
}
?>

<main>
	<?php
	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'News', 'hair-salon-atelier' ) ),
			),
		)
	);
	?>

	<section id="news" class="news-archive" aria-label="<?php esc_attr_e( 'ニュース一覧', 'hair-salon-atelier' ); ?>">
		<div class="fade-up section-head">
			<div>
				<p class="section-eyebrow">Stories &amp; updates</p>
				<h1 class="section-title"><?php esc_html_e( '最新情報', 'hair-salon-atelier' ); ?> <em>— News</em></h1>
				<p class="news-archive-intro"><?php echo esc_html( $intro ); ?></p>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<?php
			$news_categories = get_categories(
				array(
					'taxonomy'   => 'category',
					'hide_empty' => true,
					'orderby'    => 'name',
				)
			);
			$news_tags = get_terms(
				array(
					'taxonomy'   => 'post_tag',
					'hide_empty' => true,
					'orderby'    => 'name',
				)
			);
			$news_categories = is_wp_error( $news_categories ) ? array() : $news_categories;
			$news_tags       = is_wp_error( $news_tags ) ? array() : $news_tags;
			?>

			<?php if ( ! empty( $news_categories ) || ! empty( $news_tags ) ) : ?>
				<div class="fade-up news-filter" role="group" aria-label="<?php esc_attr_e( '記事の絞り込み', 'hair-salon-atelier' ); ?>">
					<?php if ( ! empty( $news_categories ) ) : ?>
						<div class="news-filter-row">
							<p class="news-filter-label"><?php esc_html_e( 'カテゴリー', 'hair-salon-atelier' ); ?></p>
							<div class="news-filter-chips">
								<button type="button" class="news-filter-chip active" data-filter-category="*" aria-pressed="true">
									<?php esc_html_e( 'すべて', 'hair-salon-atelier' ); ?>
								</button>
								<?php foreach ( $news_categories as $term ) : ?>
									<button
										type="button"
										class="news-filter-chip"
										data-filter-category="<?php echo esc_attr( 'category:' . $term->slug ); ?>"
										aria-pressed="false"
									>
										<?php echo esc_html( $term->name ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $news_tags ) ) : ?>
						<div class="news-filter-row">
							<p class="news-filter-label"><?php esc_html_e( 'タグ', 'hair-salon-atelier' ); ?></p>
							<div class="news-filter-chips">
								<button type="button" class="news-filter-chip active" data-filter-tag="*" aria-pressed="true">
									<?php esc_html_e( 'すべて', 'hair-salon-atelier' ); ?>
								</button>
								<?php foreach ( $news_tags as $term ) : ?>
									<button
										type="button"
										class="news-filter-chip is-tag"
										data-filter-tag="<?php echo esc_attr( 'post_tag:' . $term->slug ); ?>"
										aria-pressed="false"
									>
										<?php echo esc_html( $term->name ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="news-grid" data-news-grid>
				<?php
				$i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/card-news',
						null,
						array(
							'post'  => get_post(),
							'delay' => 0.05 + 0.03 * $i,
						)
					);
					$i++;
				endwhile;
				?>
			</div>

			<p class="news-filter-empty" data-news-empty hidden>
				<?php esc_html_e( 'この絞り込みに該当する記事はありません。', 'hair-salon-atelier' ); ?>
			</p>
		<?php else : ?>
			<p style="margin-top:3rem;color:var(--color-gray);"><?php esc_html_e( '記事がまだ投稿されていません。', 'hair-salon-atelier' ); ?></p>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
