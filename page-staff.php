<?php
/**
 * Template Name: スタッフ一覧
 *
 * `/staff/` 固定ページに割り当てて使う。WordPress ユーザーから
 * 「公開」フラグを立てたスタッフを表示順で並べる。
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$users = atelier_get_public_staff();
?>

<main>
	<?php
	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'Staff', 'hair-salon-atelier' ) ),
			),
		)
	);
	?>

	<?php while ( have_posts() ) : the_post(); ?>
		<section id="staff" class="staff-sub" aria-label="<?php esc_attr_e( 'スタッフ紹介', 'hair-salon-atelier' ); ?>">
			<div class="fade-up section-head">
				<div>
					<p class="section-eyebrow">Meet our artists</p>
					<h1 class="section-title"><?php esc_html_e( 'スタッフ', 'hair-salon-atelier' ); ?> <em>— Staff</em></h1>
					<?php
					$page_intro = trim( wp_strip_all_tags( get_the_content() ) );
					if ( '' === $page_intro ) {
						$page_intro = __( 'ATELIER を支えるディレクターとスタイリストをご紹介します。お悩みやご希望を丁寧に伺い、一人ひとりに似合うデザインをご提案いたします。', 'hair-salon-atelier' );
					}
					?>
					<p class="news-archive-intro"><?php echo esc_html( $page_intro ); ?></p>
				</div>
			</div>

			<?php if ( ! empty( $users ) ) : ?>
				<div class="staff-grid" role="list">
					<?php foreach ( $users as $i => $u ) :
						$staff = atelier_format_staff( $u );
						get_template_part(
							'template-parts/card-staff',
							null,
							array(
								'staff' => $staff,
								'delay' => 0.05 + 0.05 * $i,
							)
						);
					endforeach; ?>
				</div>
			<?php else : ?>
				<p style="margin-top:3rem;color:var(--color-gray);">
					<?php esc_html_e( '公開中のスタッフがまだ登録されていません。', 'hair-salon-atelier' ); ?>
					<br />
					<?php esc_html_e( '「ユーザー」一覧から各スタッフを編集し、プロフィールの「スタッフ情報」で「公開する」にチェックしてください。', 'hair-salon-atelier' ); ?>
				</p>
			<?php endif; ?>
		</section>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
