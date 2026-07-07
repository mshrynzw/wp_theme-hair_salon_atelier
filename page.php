<?php
/**
 * 固定ページ（page-staff.php 以外のテンプレ未指定ページ）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		get_template_part(
			'template-parts/breadcrumb',
			null,
			array(
				'trail' => array(
					array( 'label' => get_the_title() ),
				),
			)
		);
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
			<div class="single-post-inner">
				<h1 class="single-post-title"><?php the_title(); ?></h1>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>

				<div class="single-post-content atelier-entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
