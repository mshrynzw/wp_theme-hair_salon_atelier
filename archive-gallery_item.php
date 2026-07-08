<?php
/**
 * GALLERY 全件アーカイブ（/gallery/）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$items_raw      = atelier_get_gallery_items_all();
$intro          = (string) get_theme_mod( 'atelier_gallery_archive_intro', atelier_default( 'atelier_gallery_archive_intro' ) );
$initial_filter = atelier_parse_gallery_filter_query();
$gallery_tags   = get_terms(
	array(
		'taxonomy'   => 'gallery_tag',
		'hide_empty' => true,
		'orderby'    => 'name',
	)
);
$gallery_tags = is_wp_error( $gallery_tags ) ? array() : $gallery_tags;

$filter_stylists = array();
foreach ( atelier_get_public_staff() as $user ) {
	$staff = atelier_format_staff( $user );
	$filter_stylists[] = array(
		'id'    => (int) $user->ID,
		'label' => (string) $staff['name_ja'],
	);
}
?>

<main>
	<?php
	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'Gallery', 'hair-salon-atelier' ) ),
			),
		)
	);
	?>

	<section id="gallery" class="gallery-archive" aria-label="<?php esc_attr_e( '作品ギャラリー', 'hair-salon-atelier' ); ?>">
		<div class="fade-up section-head">
			<div>
				<p class="section-eyebrow">Where hair becomes art</p>
				<h1 class="section-title"><?php esc_html_e( '作品', 'hair-salon-atelier' ); ?> <em>— Gallery</em></h1>
				<?php if ( '' !== trim( $intro ) ) : ?>
					<p class="gallery-archive-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( ! empty( $items_raw ) ) : ?>
			<?php if ( ! empty( $filter_stylists ) || ! empty( $gallery_tags ) ) : ?>
				<div
					class="fade-up gallery-filter"
					role="group"
					aria-label="<?php esc_attr_e( '作品の絞り込み', 'hair-salon-atelier' ); ?>"
					data-initial-stylist="<?php echo esc_attr( $initial_filter['stylist_id'] > 0 ? (string) $initial_filter['stylist_id'] : '*' ); ?>"
					data-initial-tag="<?php echo esc_attr( '' !== $initial_filter['tag'] ? (string) $initial_filter['tag'] : '*' ); ?>"
				>
					<div class="gallery-filter-row">
						<p class="gallery-filter-label"><?php esc_html_e( 'スタイリスト', 'hair-salon-atelier' ); ?></p>
						<div class="gallery-filter-chips">
							<button type="button" class="gallery-filter-chip active" data-filter-stylist="*" aria-pressed="true">
								<?php esc_html_e( 'すべて', 'hair-salon-atelier' ); ?>
							</button>
							<?php foreach ( $filter_stylists as $stylist ) : ?>
								<button
									type="button"
									class="gallery-filter-chip"
									data-filter-stylist="<?php echo esc_attr( (string) $stylist['id'] ); ?>"
									aria-pressed="false"
								>
									<?php echo esc_html( (string) $stylist['label'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<?php if ( ! empty( $gallery_tags ) ) : ?>
						<div class="gallery-filter-row">
							<p class="gallery-filter-label"><?php esc_html_e( 'タグ', 'hair-salon-atelier' ); ?></p>
							<div class="gallery-filter-chips">
								<button type="button" class="gallery-filter-chip active" data-filter-tag="*" aria-pressed="true">
									<?php esc_html_e( 'すべて', 'hair-salon-atelier' ); ?>
								</button>
								<?php foreach ( $gallery_tags as $term ) : ?>
									<button
										type="button"
										class="gallery-filter-chip is-tag"
										data-filter-tag="<?php echo esc_attr( (string) $term->slug ); ?>"
										aria-pressed="false"
									>
										<?php echo esc_html( (string) $term->name ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<p class="gallery-filter-summary fade-up" data-gallery-filter-summary hidden></p>
			<?php endif; ?>

			<div class="gallery-archive-grid" data-gallery-grid role="list">
				<?php foreach ( $items_raw as $i => $gp ) :
					$item = atelier_format_gallery_item( $gp );
					get_template_part(
						'template-parts/card-gallery',
						null,
						array(
							'item'  => $item,
							'index' => $i,
							'delay' => 0.04 * ( ( $i % 6 ) + 1 ),
							'sizes' => '(max-width: 768px) 50vw, 33vw',
						)
					);
				endforeach; ?>
			</div>

			<p class="gallery-filter-empty" data-gallery-empty hidden>
				<?php esc_html_e( 'この絞り込みに該当する作品はありません。', 'hair-salon-atelier' ); ?>
			</p>
		<?php else : ?>
			<p style="margin-top:3rem;color:var(--color-gray);">
				<?php esc_html_e( 'まだ作品が登録されていません。', 'hair-salon-atelier' ); ?>
			</p>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
