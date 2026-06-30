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
?>
<article
	class="staff-card fade-up"
	role="listitem"
	<?php if ( '' !== $style ) : ?>style="<?php echo esc_attr( $style ); ?>"<?php endif; ?>
>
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
	<?php if ( ! empty( $skills ) ) : ?>
		<div class="staff-skills">
			<?php foreach ( $skills as $skill ) : ?>
				<span class="skill-tag"><?php echo esc_html( (string) $skill ); ?></span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( '' !== (string) $staff['instagram'] && empty( $args['hide_sns'] ) ) : ?>
		<div class="staff-sns">
			<a class="sns-link" href="<?php echo esc_url( (string) $staff['instagram'] ); ?>" rel="noopener" target="_blank">Instagram</a>
		</div>
	<?php endif; ?>
</article>
