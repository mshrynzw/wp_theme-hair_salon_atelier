<?php
/**
 * STAFF: WordPress ユーザーをスタッフとして扱う拡張
 *
 * - スタッフ専用 CPT は作らない
 * - 追加情報は user_meta（atelier_staff_*）に保存
 * - プロフィール画像はメディアライブラリの attachment ID で持つ
 * - 公開フラグ + 表示順 + 役職 + キャッチコピー + スキル + Instagram など
 *
 * @package hair-salon-atelier
 */

defined( 'ABSPATH' ) || exit;

const ATELIER_STAFF_META_KEYS = array(
	'atelier_staff_is_public',
	'atelier_staff_order',
	'atelier_staff_role_label',
	'atelier_staff_name_en',
	'atelier_staff_name_ja',
	'atelier_staff_catchphrase',
	'atelier_staff_skills',
	'atelier_staff_instagram_url',
	'atelier_staff_photo_id',
	'atelier_staff_photo_align',
);

/**
 * ユーザー編集画面に「スタッフ情報」セクションを追加。
 *
 * @param WP_User $user 編集対象ユーザー。
 */
function atelier_render_staff_user_fields( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}

	wp_nonce_field( 'atelier_staff_user_save', 'atelier_staff_user_nonce' );

	$is_public   = (string) get_user_meta( $user->ID, 'atelier_staff_is_public', true );
	$order       = (int) get_user_meta( $user->ID, 'atelier_staff_order', true );
	$role_label  = (string) get_user_meta( $user->ID, 'atelier_staff_role_label', true );
	$name_en     = (string) get_user_meta( $user->ID, 'atelier_staff_name_en', true );
	$name_ja     = (string) get_user_meta( $user->ID, 'atelier_staff_name_ja', true );
	$catchphrase = (string) get_user_meta( $user->ID, 'atelier_staff_catchphrase', true );
	$skills      = (string) get_user_meta( $user->ID, 'atelier_staff_skills', true );
	$instagram   = (string) get_user_meta( $user->ID, 'atelier_staff_instagram_url', true );
	$photo_id    = (int) get_user_meta( $user->ID, 'atelier_staff_photo_id', true );
	$photo_align = (string) get_user_meta( $user->ID, 'atelier_staff_photo_align', true );
	$photo_url   = $photo_id ? wp_get_attachment_image_url( $photo_id, 'medium' ) : '';
	?>
	<h2><?php esc_html_e( 'スタッフ情報（テーマ拡張）', 'hair-salon-atelier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'STAFF ページに表示する情報です。公開フラグを ON にし、表示順を設定してください。', 'hair-salon-atelier' ); ?>
	</p>
	<table class="form-table" role="presentation"><tbody>

		<tr>
			<th scope="row"><label for="atelier_staff_is_public"><?php esc_html_e( '公開する', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<label>
					<input type="checkbox" id="atelier_staff_is_public" name="atelier_staff_is_public" value="1" <?php checked( $is_public, '1' ); ?> />
					<?php esc_html_e( 'STAFF ページに表示する', 'hair-salon-atelier' ); ?>
				</label>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_order"><?php esc_html_e( '表示順', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<input type="number" id="atelier_staff_order" name="atelier_staff_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" step="1" class="small-text" />
				<p class="description"><?php esc_html_e( '小さい数字ほど上に表示されます。', 'hair-salon-atelier' ); ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_role_label"><?php esc_html_e( '役職（英大文字想定）', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<input type="text" id="atelier_staff_role_label" name="atelier_staff_role_label" value="<?php echo esc_attr( $role_label ); ?>" class="regular-text" placeholder="DIRECTOR / STYLIST" />
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_name_en"><?php esc_html_e( '英字名（大文字）', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<input type="text" id="atelier_staff_name_en" name="atelier_staff_name_en" value="<?php echo esc_attr( $name_en ); ?>" class="regular-text" placeholder="RIN OHHASHI" />
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_name_ja"><?php esc_html_e( '日本語名（漢字 + 余白）', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<input type="text" id="atelier_staff_name_ja" name="atelier_staff_name_ja" value="<?php echo esc_attr( $name_ja ); ?>" class="regular-text" placeholder="大橋 凛" />
				<p class="description"><?php esc_html_e( '未入力なら「ブログ上の表示名」(display_name) を使います。', 'hair-salon-atelier' ); ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_catchphrase"><?php esc_html_e( '紹介文', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<textarea id="atelier_staff_catchphrase" name="atelier_staff_catchphrase" rows="4" class="large-text"><?php echo esc_textarea( $catchphrase ); ?></textarea>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_skills"><?php esc_html_e( '得意分野（カンマ区切り）', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<input type="text" id="atelier_staff_skills" name="atelier_staff_skills" value="<?php echo esc_attr( $skills ); ?>" class="regular-text" placeholder="ハイライト, カット, ブリーチカラー" />
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_instagram_url">Instagram URL</label></th>
			<td>
				<input type="url" id="atelier_staff_instagram_url" name="atelier_staff_instagram_url" value="<?php echo esc_attr( $instagram ); ?>" class="regular-text" placeholder="https://www.instagram.com/..." />
			</td>
		</tr>

		<tr>
			<th scope="row"><?php esc_html_e( 'スタッフ写真', 'hair-salon-atelier' ); ?></th>
			<td>
				<div class="atelier-staff-photo-field" data-photo-input="#atelier_staff_photo_id" data-photo-preview="#atelier_staff_photo_preview">
					<input type="hidden" id="atelier_staff_photo_id" name="atelier_staff_photo_id" value="<?php echo esc_attr( (string) $photo_id ); ?>" />
					<div id="atelier_staff_photo_preview" style="margin-bottom:.75rem;">
						<?php if ( $photo_url ) : ?>
							<img src="<?php echo esc_url( $photo_url ); ?>" alt="" style="max-width:160px;height:auto;display:block;" />
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-action="select-photo"><?php esc_html_e( 'メディアから選択', 'hair-salon-atelier' ); ?></button>
					<button type="button" class="button button-link-delete" data-action="remove-photo"><?php esc_html_e( '解除', 'hair-salon-atelier' ); ?></button>
					<p class="description"><?php esc_html_e( '推奨: 縦長（3:4）/ 長辺 1600px 以上。', 'hair-salon-atelier' ); ?></p>
				</div>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="atelier_staff_photo_align"><?php esc_html_e( '写真トリミング位置', 'hair-salon-atelier' ); ?></label></th>
			<td>
				<select id="atelier_staff_photo_align" name="atelier_staff_photo_align">
					<option value="" <?php selected( $photo_align, '' ); ?>><?php esc_html_e( '標準（上 15%）', 'hair-salon-atelier' ); ?></option>
					<option value="full" <?php selected( $photo_align, 'full' ); ?>><?php esc_html_e( '上寄せ（上 8%）', 'hair-salon-atelier' ); ?></option>
				</select>
			</td>
		</tr>

	</tbody></table>
	<?php
}
add_action( 'show_user_profile', 'atelier_render_staff_user_fields' );
add_action( 'edit_user_profile', 'atelier_render_staff_user_fields' );

/**
 * ユーザー編集画面で wp.media を有効化 + 写真選択の JS。
 *
 * @param string $hook 管理画面のフック名。
 */
function atelier_admin_enqueue_user_media( $hook ) {
	if ( 'profile.php' !== $hook && 'user-edit.php' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	$js = <<<'JS'
(function () {
	function init(root) {
		var inputSel = root.getAttribute('data-photo-input');
		var previewSel = root.getAttribute('data-photo-preview');
		if (!inputSel || !previewSel) return;
		var input = document.querySelector(inputSel);
		var preview = document.querySelector(previewSel);
		if (!input || !preview) return;
		var selectBtn = root.querySelector('[data-action="select-photo"]');
		var removeBtn = root.querySelector('[data-action="remove-photo"]');
		var frame;
		if (selectBtn) {
			selectBtn.addEventListener('click', function (e) {
				e.preventDefault();
				if (frame) { frame.open(); return; }
				frame = wp.media({
					title: 'スタッフ写真を選択',
					button: { text: '使用する' },
					library: { type: 'image' },
					multiple: false
				});
				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();
					input.value = attachment.id;
					var src = (attachment.sizes && attachment.sizes.medium && attachment.sizes.medium.url) || attachment.url;
					preview.innerHTML = '';
					var img = document.createElement('img');
					img.src = src;
					img.alt = '';
					img.style.maxWidth = '160px';
					img.style.height = 'auto';
					img.style.display = 'block';
					preview.appendChild(img);
				});
				frame.open();
			});
		}
		if (removeBtn) {
			removeBtn.addEventListener('click', function (e) {
				e.preventDefault();
				input.value = '';
				preview.innerHTML = '';
			});
		}
	}
	function boot() {
		document.querySelectorAll('.atelier-staff-photo-field').forEach(init);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
JS;
	wp_add_inline_script( 'media-editor', $js );
}
add_action( 'admin_enqueue_scripts', 'atelier_admin_enqueue_user_media' );

/**
 * 保存ハンドラ。
 *
 * @param int $user_id 保存対象のユーザー ID。
 */
function atelier_save_staff_user_fields( $user_id ) {
	if ( ! isset( $_POST['atelier_staff_user_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['atelier_staff_user_nonce'] ) ),
		'atelier_staff_user_save'
	) ) {
		return;
	}
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	update_user_meta( $user_id, 'atelier_staff_is_public', isset( $_POST['atelier_staff_is_public'] ) ? '1' : '' );
	update_user_meta( $user_id, 'atelier_staff_order', isset( $_POST['atelier_staff_order'] ) ? absint( $_POST['atelier_staff_order'] ) : 0 );
	update_user_meta( $user_id, 'atelier_staff_role_label', isset( $_POST['atelier_staff_role_label'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_staff_role_label'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_name_en', isset( $_POST['atelier_staff_name_en'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_staff_name_en'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_name_ja', isset( $_POST['atelier_staff_name_ja'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_staff_name_ja'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_catchphrase', isset( $_POST['atelier_staff_catchphrase'] ) ? sanitize_textarea_field( wp_unslash( $_POST['atelier_staff_catchphrase'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_skills', isset( $_POST['atelier_staff_skills'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_staff_skills'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_instagram_url', isset( $_POST['atelier_staff_instagram_url'] ) ? esc_url_raw( wp_unslash( $_POST['atelier_staff_instagram_url'] ) ) : '' );
	update_user_meta( $user_id, 'atelier_staff_photo_id', isset( $_POST['atelier_staff_photo_id'] ) ? absint( $_POST['atelier_staff_photo_id'] ) : 0 );
	$align = isset( $_POST['atelier_staff_photo_align'] ) ? sanitize_text_field( wp_unslash( $_POST['atelier_staff_photo_align'] ) ) : '';
	if ( ! in_array( $align, array( '', 'full' ), true ) ) {
		$align = '';
	}
	update_user_meta( $user_id, 'atelier_staff_photo_align', $align );
}
add_action( 'personal_options_update', 'atelier_save_staff_user_fields' );
add_action( 'edit_user_profile_update', 'atelier_save_staff_user_fields' );

/**
 * 公開スタッフ一覧を取得。
 *
 * @return WP_User[]
 */
function atelier_get_public_staff() {
	$users = get_users(
		array(
			'meta_key'   => 'atelier_staff_is_public',
			'meta_value' => '1',
			'fields'     => 'all',
		)
	);

	usort(
		$users,
		static function ( $a, $b ) {
			$oa = (int) get_user_meta( $a->ID, 'atelier_staff_order', true );
			$ob = (int) get_user_meta( $b->ID, 'atelier_staff_order', true );
			if ( $oa === $ob ) {
				return $a->ID <=> $b->ID;
			}
			return $oa <=> $ob;
		}
	);

	return $users;
}

/**
 * スタイリストの表示名（日本語名優先）を取得。
 *
 * @param int $user_id ユーザー ID。
 * @return string
 */
function atelier_get_stylist_display_name( $user_id ) {
	$user_id = absint( $user_id );
	if ( $user_id <= 0 ) {
		return '';
	}

	$name_ja = (string) get_user_meta( $user_id, 'atelier_staff_name_ja', true );
	if ( '' !== $name_ja ) {
		return $name_ja;
	}

	$user = get_userdata( $user_id );
	return $user instanceof WP_User ? (string) $user->display_name : '';
}

/**
 * フロントに渡しやすい形に整形。
 *
 * @param WP_User $user ユーザー。
 * @return array{
 *   id:int, role:string, name_en:string, name_ja:string, comment:string,
 *   skills:array<int,string>, instagram:string, photo_url:string, photo_alt:string, photo_align:string
 * }
 */
function atelier_format_staff( $user ) {
	$photo_id    = (int) get_user_meta( $user->ID, 'atelier_staff_photo_id', true );
	$name_ja     = (string) get_user_meta( $user->ID, 'atelier_staff_name_ja', true );
	$name_en     = (string) get_user_meta( $user->ID, 'atelier_staff_name_en', true );
	$role_label  = (string) get_user_meta( $user->ID, 'atelier_staff_role_label', true );
	$catchphrase = (string) get_user_meta( $user->ID, 'atelier_staff_catchphrase', true );
	$skills_raw  = (string) get_user_meta( $user->ID, 'atelier_staff_skills', true );
	$instagram   = (string) get_user_meta( $user->ID, 'atelier_staff_instagram_url', true );
	$align       = (string) get_user_meta( $user->ID, 'atelier_staff_photo_align', true );

	if ( '' === $name_ja ) {
		$name_ja = (string) $user->display_name;
	}
	if ( '' === $name_en ) {
		$name_en = '';
	}
	if ( '' === $role_label ) {
		$role_label = 'STYLIST';
	}

	$skills = array();
	foreach ( preg_split( '/[,、]/u', $skills_raw ) ?: array() as $s ) {
		$s = trim( (string) $s );
		if ( '' !== $s ) {
			$skills[] = $s;
		}
	}

	$default_url = esc_url( get_theme_file_uri( '/images/staff-default.svg' ) );
	$img_attrs = atelier_get_image_attrs( $photo_id, $default_url, $name_ja );

	return array(
		'id'          => (int) $user->ID,
		'role'        => $role_label,
		'name_en'     => $name_en,
		'name_ja'     => $name_ja,
		'comment'     => $catchphrase,
		'skills'      => $skills,
		'instagram'   => $instagram,
		'photo_url'   => (string) $img_attrs['url'],
		'photo_alt'   => (string) $img_attrs['alt'],
		'photo_align' => $align,
	);
}
