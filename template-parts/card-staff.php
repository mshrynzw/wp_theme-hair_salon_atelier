<?php
/**
 * STAFF カード
 *
 * @package hair-salon-atelier
 *
 * @var array{
 *   staff?: array<string, mixed>,
 *   delay?: float,
 *   sizes?: string,
 *   hide_sns?: bool
 * } $args
 */

defined( 'ABSPATH' ) || exit;

$staff = isset( $args['staff'] ) && is_array( $args['staff'] ) ? $args['staff'] : null;
if ( ! $staff || ! isset( $staff['name_ja'] ) ) {
	return;
}

$delay     = isset( $args['delay'] ) ? (float) $args['delay'] : 0.0;
$sizes     = isset( $args['sizes'] ) ? (string) $args['sizes'] : '(max-width: 1024px) calc(100vw - 3rem), calc((100vw - 6rem) / 3)';
$style     = $delay > 0 ? sprintf( 'transition-delay: %.2fs;', $delay ) : '';
$photo_cls = 'staff-photo';
if ( 'full' === (string) $staff['photo_align'] ) {
	$photo_cls .= ' staff-photo--full';
}
$skills = is_array( $staff['skills'] ) ? $staff['skills'] : array();
$stylist_id = isset( $staff['id'] ) ? (int) $staff['id'] : 0;
$gallery_url = $stylist_id > 0
	? atelier_get_gallery_filter_url( array( 'stylist_id' => $stylist_id ) )
	: atelier_get_gallery_archive_url();
?>
<article
	class="staff-card fade-up"
	role="listitem"
	<?php if ( '' !== $style ) : ?>style="<?php echo esc_attr( $style ); ?>"<?php endif; ?>
>
	<a class="staff-card-main" href="<?php echo esc_url( $gallery_url ); ?>">
		<div class="<?php echo esc_attr( $photo_cls ); ?>">
			<img
				src="<?php echo esc_url( (string) $staff['photo_url'] ); ?>"
				alt="<?php echo esc_attr( sprintf( '%s（%s）', (string) $staff['name_ja'], (string) $staff['role'] ) ); ?>"
				loading="lazy"
				decoding="async"
				sizes="<?php echo esc_attr( $sizes ); ?>"
			/>
		</div>
		<p class="staff-role"><?php echo esc_html( (string) $staff['role'] ); ?></p>
		<?php if ( '' !== (string) $staff['name_en'] ) : ?>
			<p class="staff-name-en"><?php echo esc_html( (string) $staff['name_en'] ); ?></p>
		<?php endif; ?>
		<p class="staff-name-ja"><?php echo esc_html( (string) $staff['name_ja'] ); ?></p>
		<?php if ( '' !== (string) $staff['comment'] ) : ?>
			<p class="staff-comment"><?php echo esc_html( (string) $staff['comment'] ); ?></p>
		<?php endif; ?>
	</a>
	<?php if ( ! empty( $skills ) ) : ?>
		<div class="staff-skills">
			<?php foreach ( $skills as $skill ) :
				$skill_url = $stylist_id > 0
					? atelier_get_gallery_filter_url(
						array(
							'stylist_id' => $stylist_id,
							'tag'        => atelier_gallery_tag_token_for_label( (string) $skill ),
						)
					)
					: atelier_get_gallery_archive_url();
				?>
				<a class="skill-tag" href="<?php echo esc_url( $skill_url ); ?>"><?php echo esc_html( (string) $skill ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( '' !== (string) $staff['instagram'] && empty( $args['hide_sns'] ) ) : ?>
		<div class="staff-sns">
			<a class="sns-link" href="<?php echo esc_url( (string) $staff['instagram'] ); ?>" rel="noopener" target="_blank">Instagram</a>
		</div>
	<?php endif; ?>
</article>
