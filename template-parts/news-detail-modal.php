<?php
/**
 * NEWS 詳細モーダル（DOM は 1 つ、内容は JS で差し替え）
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;
?>
<div
	id="news-detail-modal-overlay"
	role="dialog"
	aria-modal="true"
	aria-labelledby="news-detail-modal-title"
>
	<div class="news-detail-modal-card" role="document">
		<button
			type="button"
			class="news-detail-modal-close"
			data-news-close
			aria-label="<?php esc_attr_e( 'ニュース詳細を閉じる', 'hair-salon-atelier' ); ?>"
		>✕</button>
		<div class="news-detail-modal-photo">
			<img id="news-detail-modal-img" alt="" decoding="async" />
		</div>
		<div class="news-detail-modal-body">
			<p class="modal-category" id="news-detail-modal-tag"></p>
			<p class="news-detail-modal-tags" id="news-detail-modal-tags" hidden></p>
			<p class="news-detail-modal-date" id="news-detail-modal-date"></p>
			<h2 class="modal-title" id="news-detail-modal-title"></h2>
			<div class="news-detail-modal-article atelier-entry-content atelier-modal-scroll" id="news-detail-modal-article"></div>
		</div>
	</div>
</div>
