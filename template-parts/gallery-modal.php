<?php
/**
 * ギャラリー詳細モーダル（DOM は 1 つ、内容は JS で差し替え）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;
?>
<div
	id="modal-overlay"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'ギャラリー詳細', 'hair-salon-atelier' ); ?>"
>
	<div class="modal-card">
		<div class="modal-photo" id="modal-photo">
			<img id="modal-photo-img" alt="" decoding="async" />
		</div>
		<div class="modal-body atelier-modal-scroll">
			<p class="modal-category" id="modal-category"></p>
			<h2 class="modal-title" id="modal-title"></h2>
			<div class="modal-description atelier-entry-content" id="modal-desc"></div>
			<div class="modal-meta">
				<div>
					<p class="modal-meta-label">STYLIST</p>
					<p class="modal-meta-value" id="modal-staff"></p>
				</div>
				<div>
					<p class="modal-meta-label">MENU</p>
					<p class="modal-meta-value" id="modal-menu"></p>
				</div>
			</div>
		</div>
		<button
			type="button"
			class="modal-close"
			data-gallery-close
			aria-label="<?php esc_attr_e( '閉じる', 'hair-salon-atelier' ); ?>"
		>✕</button>
	</div>
</div>
