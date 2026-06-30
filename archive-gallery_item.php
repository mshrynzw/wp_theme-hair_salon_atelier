<?php
/**
 * GALLERY 全件アーカイブ（/works/）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$items_raw = atelier_get_gallery_items_all();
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

	<section id="gallery" aria-label="<?php esc_attr_e( '作品ギャラリー', 'hair-salon-atelier' ); ?>" style="padding:0 3rem 8rem;background:var(--color-cream);">
		<div class="fade-up">
			<p class="section-eyebrow">Where hair becomes art</p>
			<h1 class="section-title"><?php esc_html_e( '作品ギャラリー', 'hair-salon-atelier' ); ?> <em>— Gallery</em></h1>
		</div>

		<?php if ( ! empty( $items_raw ) ) : ?>
			<div class="gallery-archive-grid" role="list">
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
