<?php
/**
 * MENU 1 アイテム詳細
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<?php
	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'Menu', 'hair-salon-atelier' ), 'url' => atelier_get_menu_archive_url() ),
				array( 'label' => get_the_title() ),
			),
		)
	);
	?>

	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
			<div class="single-post-inner">
				<p class="news-tag"><?php esc_html_e( 'MENU', 'hair-salon-atelier' ); ?></p>
				<h1 class="single-post-title"><?php the_title(); ?></h1>
				<?php
				$price  = (string) get_post_meta( get_the_ID(), 'atelier_menu_item_price', true );
				$suffix = (string) get_post_meta( get_the_ID(), 'atelier_menu_item_price_suffix', true );
				if ( '' !== $price ) :
					?>
					<p class="single-post-meta" style="font-size:1rem;letter-spacing:0.06em;color:var(--color-charcoal);">
						<?php echo esc_html( $price ); ?>
						<?php if ( '' !== $suffix ) : ?><span style="opacity:0.6;font-size:0.75em;"><?php echo esc_html( $suffix ); ?></span><?php endif; ?>
					</p>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-post-thumb">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'decoding' => 'async' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="single-post-content atelier-entry-content">
					<?php the_content(); ?>
				</div>

				<a class="single-post-back" href="<?php echo esc_url( atelier_get_menu_archive_url() ); ?>">
					<span class="hr" style="display:inline-block;width:1.5rem;height:0.5px;background:currentColor;"></span>
					<?php esc_html_e( 'メニュー一覧に戻る', 'hair-salon-atelier' ); ?>
				</a>
			</div>
		</article>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
