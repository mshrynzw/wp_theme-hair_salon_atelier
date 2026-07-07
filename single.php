<?php
/**
 * 投稿（NEWS）詳細
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<?php
	$blog_url = '';
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts > 0 ) {
		$blog_url = (string) get_permalink( $page_for_posts );
	}
	if ( '' === $blog_url ) {
		$blog_url = home_url( '/news/' );
	}

	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'News', 'hair-salon-atelier' ), 'url' => $blog_url ),
				array( 'label' => get_the_title() ),
			),
		)
	);
	?>

	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
			<div class="single-post-inner">
				<p class="news-tag"><?php echo esc_html( atelier_get_post_primary_tag() ); ?></p>
				<h1 class="single-post-title"><?php the_title(); ?></h1>
				<p class="single-post-meta">
					<?php echo esc_html( atelier_format_post_date() ); ?>
					<?php
					$author_id = (int) get_the_author_meta( 'ID' );
					if ( $author_id > 0 ) :
						$author = get_user_by( 'id', $author_id );
						if ( $author instanceof WP_User ) :
							?>
							 &nbsp;/&nbsp; <?php echo esc_html( (string) $author->display_name ); ?>
							<?php
						endif;
					endif;
					?>
				</p>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-post-thumb">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'decoding' => 'async' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="single-post-content atelier-entry-content">
					<?php the_content(); ?>
				</div>

				<a class="single-post-back" href="<?php echo esc_url( $blog_url ); ?>">
					<span class="hr" style="display:inline-block;width:1.5rem;height:0.5px;background:currentColor;"></span>
					<?php esc_html_e( '一覧に戻る', 'hair-salon-atelier' ); ?>
				</a>
			</div>
		</article>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
