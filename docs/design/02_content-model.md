# 02. コンテンツモデル設計（データ設計）

> 出典: `inc/menu.php` / `inc/gallery.php` / `inc/staff.php` / `inc/helpers.php` / `functions.php`

## 2.1 NEWS（標準投稿 `post`）

NEWS は WordPress 標準の投稿（`post`）をそのまま使う。専用 CPT は作らない。

| 項目 | 実装 | 備考 |
|---|---|---|
| 投稿タイプ | `post` | 標準 |
| 分類 | `category` / `post_tag` | 標準。フロントの絞り込みに使用 |
| 一覧 | `home.php`（投稿ページ） | `posts_per_page = -1`（全件） |
| 詳細 | `single.php` | モーダルではなく専用ページ |
| アイキャッチ | `post-thumbnail` / `add_image_size('atelier-news-card', 1200x750, crop)` | 未設定時は `images/news-default.svg` |

### 一覧件数の制御（テスト観点）

```67:75:functions.php
function atelier_set_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', -1 );
	}
}
```

- **`is_home()`（投稿ページ）のメインクエリのみ全件**。管理画面・サブクエリは対象外。
- トップ（`front-page.php`）の NEWS は別途 `get_posts( posts_per_page = 3 )` で最新 3 件。

### タグ表示ロジック（`atelier_get_post_primary_tag`）

1. カテゴリ先頭 1 件の名前 → 2. なければタグ先頭 1 件 → 3. どちらも無ければ `お知らせ`。

### NEWS 詳細モーダル用 JSON（`template-parts/card-news.php`）

各カードは `<script type="application/json" data-news-detail="news-<ID>">` を出力。
本文は段落（空行区切り）ごとに `wp_strip_all_tags` + `esc_html` して `<p>` 化。本文が空なら抜粋を使用。
カードの `data-terms` に `"category:slug post_tag:slug ..."` を埋め、クライアント絞り込みに使う。

## 2.2 MENU（CPT `menu_item` + タクソノミー `menu_category`）

### 投稿タイプ `menu_item`

| 設定 | 値 |
|---|---|
| `public` / `has_archive` | true / true |
| `show_in_rest` | true（ブロックエディタ対応） |
| `rewrite.slug` | `menu`（`with_front=false`） |
| `supports` | title, editor, excerpt, thumbnail, page-attributes |
| `menu_icon` | `dashicons-cut` |
| 登録フック | `init`（priority 0） |

### タクソノミー `menu_category`

| 設定 | 値 |
|---|---|
| 対象 | `menu_item` |
| `hierarchical` | true |
| `show_admin_column` | true |
| `rewrite.slug` | `menu-category` |

#### 初期カテゴリ（シード `atelier_seed_menu_categories`）

`option: atelier_menu_categories_seeded` が未設定のときのみ作成（冪等）。

| name | slug | 表示順メタ |
|---|---|---|
| カット | cut | 10 |
| カラー | color | 20 |
| パーマ | perm | 30 |
| トリートメント | treatment | 40 |
| コース | course | 50 |
| その他 | other | 60 |

### 投稿メタ（`register_post_meta`）

| メタキー | 型 | デフォルト | sanitize | 用途 |
|---|---|---|---|---|
| `atelier_menu_item_price` | string | `''` | `sanitize_text_field` | 価格表示（例 `¥6,600`） |
| `atelier_menu_item_price_suffix` | string | `〜` | `sanitize_text_field` | 価格末尾記号 |

- `auth_callback`: `current_user_can('edit_posts')`
- メタボックス（`side`）+ nonce `atelier_menu_item_price_save` で保存。
- 保存ガード: nonce 検証 → autosave 除外 → `edit_post` 権限 → 投稿タイプ一致。

### タームメタ

| メタキー | 型 | デフォルト | sanitize | auth |
|---|---|---|---|---|
| `atelier_menu_category_order` | integer | 0 | `absint` | `manage_categories` |

カテゴリ追加/編集画面に「表示順」入力欄を表示（nonce `atelier_menu_category_meta_save`）。

### MENU の取得・並び順（テスト観点）

| 関数 | 並び順 | 件数 |
|---|---|---|
| `atelier_get_menu_categories_sorted()` | `atelier_menu_category_order` 昇順 → 同値は `term_id` 昇順。`hide_empty=true`（投稿のあるカテゴリのみ） | 全件 |
| `atelier_get_menu_items_in_category($term_id)` | `menu_order` ASC → `date` DESC | 全件（-1） |

## 2.3 STAFF（WordPress ユーザー + `user_meta`）

**専用 CPT は作らない。** WP ユーザーアカウントをスタッフとして扱う。

### user_meta 一覧（`ATELIER_STAFF_META_KEYS`）

| メタキー | 入力欄 | 型/sanitize | 表示・用途 |
|---|---|---|---|
| `atelier_staff_is_public` | チェックボックス | `'1'` / `''` | 公開フラグ。一覧の抽出条件 |
| `atelier_staff_order` | number | `absint` | 表示順（小さいほど上） |
| `atelier_staff_role_label` | text | `sanitize_text_field` | 役職（既定 `STYLIST`） |
| `atelier_staff_name_en` | text | `sanitize_text_field` | 英字名 |
| `atelier_staff_name_ja` | text | `sanitize_text_field` | 日本語名（空なら `display_name`） |
| `atelier_staff_catchphrase` | textarea | `sanitize_textarea_field` | 紹介文 |
| `atelier_staff_skills` | text | `sanitize_text_field` | 得意分野（`,` `、` 区切り → 配列化） |
| `atelier_staff_instagram_url` | url | `esc_url_raw` | Instagram |
| `atelier_staff_photo_id` | hidden（メディア選択） | `absint` | 写真の attachment ID |
| `atelier_staff_photo_align` | select | `''` or `full` のみ許可 | トリミング位置 |

- 入力欄表示: `show_user_profile` / `edit_user_profile`
- 保存: `personal_options_update` / `edit_user_profile_update`、nonce `atelier_staff_user_save`、権限 `edit_user`
- 写真選択: `profile.php` / `user-edit.php` で `wp_enqueue_media()` + インライン JS（`media-editor` に追加）

### 公開スタッフ取得（`atelier_get_public_staff`）

```264:286:inc/staff.php
function atelier_get_public_staff() {
	$users = get_users( array(
		'meta_key'   => 'atelier_staff_is_public',
		'meta_value' => '1',
		'fields'     => 'all',
	) );
	usort( $users, /* atelier_staff_order 昇順、同値は ID 昇順 */ );
	return $users;
}
```

### 整形（`atelier_format_staff`）— テスト観点の既定値

- `name_ja` 空 → `display_name`
- `role` 空 → `STYLIST`
- `skills` → `,` または `、` で分割しトリム、空要素除去 → `string[]`
- 写真 → `atelier_get_image_attrs(photo_id, images/staff-default.svg, name_ja)`

## 2.4 GALLERY（CPT `gallery_item`）

### 投稿タイプ `gallery_item`

| 設定 | 値 |
|---|---|
| `public` / `has_archive` | true / true |
| `rewrite.slug` | `works` |
| `supports` | title, editor, excerpt, thumbnail, page-attributes |
| `menu_icon` | `dashicons-format-gallery` |
| 並び順 | `menu_order`（ページ属性 > 順序）昇順 |

### 投稿メタ（すべて string / `sanitize_text_field` / auth `edit_posts`）

| メタキー | 用途 |
|---|---|
| `atelier_gallery_category` | カテゴリ表記（モーダル小見出し） |
| `atelier_gallery_subtitle` | サブタイトル（カードオーバーレイ） |
| `atelier_gallery_stylist` | 担当スタイリスト（表示用テキスト） |
| `atelier_gallery_menu` | 使用メニュー（表示用テキスト） |
| `atelier_gallery_object_position` | 画像 object-position（例 `center 40%`） |

- メタボックス（`normal`/`high`）、nonce `atelier_gallery_item_meta_save`。
- 本文（エディタ）= モーダル説明文、アイキャッチ = 作品写真。

### 取得関数

| 関数 | 件数 | 用途 |
|---|---|---|
| `atelier_get_gallery_items_front()` | 6 件 | トップ `#gallery`（`g1`〜`g6` クラス付与） |
| `atelier_get_gallery_items_all()` | 全件（-1） | `/works/` アーカイブ |

### 整形（`atelier_format_gallery_item`）

- `description`: 抜粋優先、空なら本文を `wp_strip_all_tags`。
- 画像: アイキャッチ → なければ `images/gallery-default.svg`、alt は投稿タイトル。

## 2.5 画像サイズ定義（`functions.php` / `atelier_setup`）

| サイズ名 | 寸法 | crop | 用途 |
|---|---|---|---|
| `atelier-gallery` | 1200×1600 | true | ギャラリー（縦長 3:4） |
| `atelier-news-card` | 1200×750 | true | NEWS カード |
| `atelier-staff` | 900×1200 | true | スタッフ写真 |

## 2.6 オプション・フラグ（テストでのリセット対象）

| option キー | 設定タイミング | 役割 |
|---|---|---|
| `atelier_menu_categories_seeded` | シード後 | 初期カテゴリ再作成防止 |
| `atelier_menu_rewrite_v1` | `init`（priority 99）一度のみ | 初回リライト flush 防止 |
| `show_on_front` / `page_on_front` / `page_for_posts` | 有効化時 | 表示設定（Home/News 固定ページ） |

## 2.7 データモデル別テスト観点まとめ

- 単体: 各取得・整形関数の入力（メタ未設定・空文字・不正値）に対する既定値返却。
- 結合: メタボックス保存 → 取得関数 → テンプレート表示の一気通貫（nonce/権限/autosave ガード含む）。
- 並び順: `menu_order` / `atelier_*_order` を変えたときの順序変化。
- 抽出条件: `is_public` 切替でのスタッフ一覧反映、`hide_empty` によるメニューカテゴリ非表示。
