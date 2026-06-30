<?php
/**
 * MENU（sample-html/menu.html 相当）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_eyebrow = (string) get_theme_mod( 'atelier_menu_hero_eyebrow', atelier_default( 'atelier_menu_hero_eyebrow' ) );
$hero_title   = atelier_sanitize_inline_html( (string) get_theme_mod( 'atelier_menu_hero_title_html', atelier_default( 'atelier_menu_hero_title_html' ) ) );
$hero_intro   = (string) get_theme_mod( 'atelier_menu_hero_intro', atelier_default( 'atelier_menu_hero_intro' ) );
$footnote     = (string) get_theme_mod( 'atelier_menu_footnote', atelier_default( 'atelier_menu_footnote' ) );

$categories = atelier_get_menu_categories_sorted();
?>

<main>
	<?php
	get_template_part(
		'template-parts/breadcrumb',
		null,
		array(
			'trail' => array(
				array( 'label' => __( 'Menu', 'hair-salon-atelier' ) ),
			),
		)
	);
	?>

	<section id="menu" class="menu-page" aria-label="<?php esc_attr_e( 'メニュー・料金', 'hair-salon-atelier' ); ?>">
		<div class="menu-header">
			<div class="fade-up menu-page-top">
				<div>
					<p class="section-eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
					<h1 class="section-title"><?php echo $hero_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
					<p class="menu-page-intro"><?php echo esc_html( $hero_intro ); ?></p>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $categories ) ) : ?>
			<div class="menu-tabs" role="tablist" aria-label="<?php esc_attr_e( 'メニューカテゴリ', 'hair-salon-atelier' ); ?>">
				<?php foreach ( $categories as $i => $term ) :
					$key   = 'cat-' . (int) $term->term_id;
					$active = 0 === $i;
					?>
					<button
						type="button"
						class="menu-tab<?php echo $active ? ' active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
						data-menu-tab="<?php echo esc_attr( $key ); ?>"
					><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>

			<?php foreach ( $categories as $i => $term ) :
				$key    = 'cat-' . (int) $term->term_id;
				$active = 0 === $i;
				$items  = atelier_get_menu_items_in_category( $term->term_id );
				?>
				<div class="menu-panel<?php echo $active ? ' active' : ''; ?>" id="panel-<?php echo esc_attr( $key ); ?>" role="tabpanel">
					<?php if ( ! empty( $items ) ) : ?>
						<?php foreach ( $items as $mp ) :
							get_template_part(
								'template-parts/card-menu',
								null,
								array( 'post' => $mp )
							);
						endforeach; ?>
					<?php else : ?>
						<p style="color:rgba(255,255,255,0.4);padding:2rem 0;">
							<?php esc_html_e( 'このカテゴリにはまだメニューが登録されていません。', 'hair-salon-atelier' ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<?php if ( '' !== $footnote ) : ?>
				<p class="fade-up menu-footnote"><?php echo atelier_text_with_breaks( $footnote ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		<?php else : ?>
			<p style="color:rgba(255,255,255,0.5);padding:3rem 0;">
				<?php esc_html_e( 'メニューカテゴリがまだ登録されていません。', 'hair-salon-atelier' ); ?>
			</p>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/reserve-cta' ); ?>
</main>

<?php
get_footer();
