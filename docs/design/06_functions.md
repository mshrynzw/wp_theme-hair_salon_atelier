# 06. PHP 関数・フック仕様（単体テスト基準）

> 出典: `functions.php` / `inc/*.php`。各関数の入出力・副作用・依存を整理。
> 命名はすべて `atelier_` プレフィックス。

## 6.1 初期化・セットアップ（`functions.php`）

| 関数 | フック | 役割 | 副作用 |
|---|---|---|---|
| `atelier_setup()` | `after_setup_theme` | テーマサポート、テキストドメイン、ナビメニュー、画像サイズ登録 | `title-tag` / `post-thumbnails` / `custom-logo` / html5 / custom-background、`add_image_size` ×3 |
| `atelier_set_posts_per_page($query)` | `pre_get_posts` | 投稿ページのメインクエリを全件（-1） | クエリ変更（管理画面・サブクエリは除外） |
| `atelier_body_class($classes)` | `body_class` | 文脈クラス付与 | `is-menu/news/staff-context` |

require 順: `helpers → enqueue → customizer → menu → gallery → staff → setup-pages`。

### 登録ナビメニュー位置

`primary`（メインメニュー/ヘッダー）、`footer`（フッターナビ）。
※ 実装上の表示は `atelier_get_nav_items()` を主に使用。

## 6.2 アセット（`inc/enqueue.php`）

| 関数 | フック（priority） | 役割 |
|---|---|---|
| `atelier_register_google_fonts()` | `wp_enqueue_scripts`(5) | 4 書体を `wp_register_style`（`atelier-google-fonts`） |
| `atelier_resource_hints($urls,$rel)` | `wp_resource_hints` | フォント用 preconnect 追加（enqueue 済みのとき） |
| `atelier_enqueue_assets()` | `wp_enqueue_scripts`(20) | `dist/css/app.css`・`dist/js/theme.js` を存在チェック後 enqueue。`filemtime` でバージョン |
| `atelier_script_loader_tag($tag,$handle)` | `script_loader_tag` | `atelier-main` に `type="module"` 付与 |

- CSS が無い場合はフォントのみ読む fallback ハンドルを enqueue。

## 6.3 ヘルパー（`inc/helpers.php`）

| 関数 | 入力 | 出力 | 主ロジック |
|---|---|---|---|
| `atelier_get_nav_items()` | - | `array<{url,label,active,anchor?}>` | NEWS/STAFF/MENU/GALLERY のリンクと active |
| `atelier_is_news_context()` | - | bool | `is_singular(post)` / `is_home && !front` / category/tag/date/author |
| `atelier_is_menu_context()` | - | bool | `menu_item` archive/single / `tax(menu_category)` |
| `atelier_is_staff_context()` | - | bool | `page-staff.php` テンプレ or queried の `post_name==staff` |
| `atelier_get_image_attrs($id,$defUrl,$defAlt)` | attachment ID | `{url,alt}` | 画像なら full URL + alt、無ければデフォルト |
| `atelier_normalize_tel($raw)` | string | string | 数字と `+` のみ |
| `atelier_format_post_date($post)` | post | `Y.m.d` | - |
| `atelier_get_post_primary_tag($post)` | post | string | カテゴリ→タグ→`お知らせ` |
| `atelier_get_post_thumbnail_attrs($post)` | post | `{url,alt}` | アイキャッチ or `news-default.svg` |
| `atelier_text_with_breaks($raw)` | string | HTML | `nl2br(esc_html())` |
| `atelier_get_default_map_embed_url()` | - | string | 地図 URL の唯一の定義元 |
| `atelier_get_shop_map_embed_url()` | - | string | mod or 共通デフォルト |
| `atelier_default($key)` | string | string | 全カスタマイザー既定値（static キャッシュ） |

## 6.4 カスタマイザー（`inc/customizer.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `atelier_customize_register($wp_customize)` | `customize_register` | hero/statement/shop/sns/reserve/footer セクション・設定登録 |
| `atelier_customize_add($wp_customize,$section,$id,$cfg)` | - | setting+control を一括登録（既定 sanitize=`sanitize_text_field`） |
| `atelier_sanitize_inline_html($v)` | - | `<em>`/`<br>` のみ許可 |
| `atelier_get_hero_title_html()` | - | hero 見出し HTML（inline+nl2br） |
| `atelier_get_statement_title_html()` | - | statement 見出し HTML |
| `atelier_get_statement_body_html()` | - | 段落分割 HTML |
| `atelier_get_hero_image_attrs()` | - | hero 画像属性 |
| `atelier_get_shop_address_html()` | - | 郵便番号+住所 HTML |

> 設定キー・型・デフォルトの一覧は `03_customizer.md` 参照。

## 6.5 MENU（`inc/menu.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `atelier_register_menu_item_cpt()` | `init`(0) | CPT `menu_item` + tax `menu_category` |
| `atelier_register_menu_item_post_meta()` | `init` | 価格 / 末尾記号メタ登録 |
| `atelier_menu_item_price_meta_box()` | `add_meta_boxes` | 価格メタボックス（side） |
| `atelier_menu_item_price_meta_box_render($post)` | - | 入力欄 + nonce |
| `atelier_menu_item_price_save($post_id)` | `save_post_menu_item` | nonce/autosave/権限/型ガード後保存 |
| `atelier_get_menu_archive_url()` | - | アーカイブ URL（fallback `/menu/`） |
| `atelier_menu_customize_register($wp_customize)` | `customize_register`(20) | メニューページ用ヒーロー文言 |
| `atelier_seed_menu_categories()` | （after_switch/init から呼出） | 初期カテゴリ 6 件（冪等） |
| `atelier_register_menu_category_term_meta()` | `init` | 表示順タームメタ |
| `atelier_menu_category_add_fields($tax)` | `menu_category_add_form_fields` | 追加画面の表示順欄 |
| `atelier_menu_category_edit_fields($term)` | `menu_category_edit_form_fields` | 編集画面の表示順欄 |
| `atelier_menu_category_save_fields($term_id)` | `created/edited_menu_category` | 表示順保存（nonce/権限） |
| `atelier_get_menu_categories_sorted()` | - | 投稿ありカテゴリを表示順ソート |
| `atelier_get_menu_items_in_category($term_id)` | - | カテゴリ内 `menu_item`（menu_order ASC） |
| `atelier_menu_on_switch_theme()` | `after_switch_theme` | シード + リライト flush |
| `atelier_menu_maybe_flush_rewrite_once()` | `init`(99) | 初回のみ flush（option `atelier_menu_rewrite_v1`） |

## 6.6 GALLERY（`inc/gallery.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `atelier_register_gallery_item_cpt()` | `init`(0) | CPT `gallery_item`（slug `works`） |
| `atelier_register_gallery_item_post_meta()` | `init` | 作品メタ 5 種登録 |
| `atelier_gallery_item_meta_box()` | `add_meta_boxes` | 作品情報メタボックス（normal/high） |
| `atelier_gallery_item_meta_box_render($post)` | - | 5 フィールド入力 + nonce |
| `atelier_gallery_item_meta_save($post_id)` | `save_post_gallery_item` | nonce/autosave/権限/型ガード後保存 |
| `atelier_get_gallery_items_front()` | - | 先頭 6 件 |
| `atelier_get_gallery_items_all()` | - | 全件 |
| `atelier_format_gallery_item($post)` | post | 表示用配列（説明は抜粋→本文、画像 fallback） |

## 6.7 STAFF（`inc/staff.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `atelier_render_staff_user_fields($user)` | `show_user_profile` / `edit_user_profile` | スタッフ情報入力欄（`edit_user` 権限時のみ） |
| `atelier_admin_enqueue_user_media($hook)` | `admin_enqueue_scripts` | profile/user-edit で `wp_enqueue_media` + 写真選択 JS |
| `atelier_save_staff_user_fields($user_id)` | `personal_options_update` / `edit_user_profile_update` | user_meta 保存（nonce/権限/型・許可値ガード） |
| `atelier_get_public_staff()` | - | 公開フラグ ON のユーザーを表示順ソート |
| `atelier_format_staff($user)` | user | 表示用配列（名前/役職の既定値、skills 配列化、写真 fallback） |

定数: `ATELIER_STAFF_META_KEYS`（メタキー一覧）。

## 6.8 セットアップページ（`inc/setup-pages.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `atelier_setup_default_pages()` | `after_switch_theme` | Home/News/Staff 固定ページを用意し表示設定を構成、flush |
| `atelier_ensure_page($slug,$title)` | - | 指定スラッグの固定ページを取得/作成して ID 返却 |

- `show_on_front=page` / `page_on_front=Home` / `page_for_posts=News` を更新。

## 6.9 フック一覧（実行順の概観）

| フック | priority | 関数 |
|---|---|---|
| `after_setup_theme` | 既定 | `atelier_setup` |
| `init` | 0 | `atelier_register_menu_item_cpt`, `atelier_register_gallery_item_cpt` |
| `init` | 既定 | post_meta / term_meta 登録 |
| `init` | 99 | `atelier_menu_maybe_flush_rewrite_once` |
| `wp_enqueue_scripts` | 5 / 20 | フォント登録 / アセット |
| `customize_register` | 既定 / 20 | 基本 / メニューページ |
| `pre_get_posts` | 既定 | 投稿ページ全件 |
| `after_switch_theme` | 既定 | `atelier_setup_default_pages`, `atelier_menu_on_switch_theme` |
| `save_post_menu_item` / `save_post_gallery_item` | 既定 | メタ保存 |
| `created/edited_menu_category` | 既定 | タームメタ保存 |
| `show/edit_user_profile`, `personal_options_update`, `edit_user_profile_update` | 既定 | スタッフ欄 |

## 6.10 単体テスト観点（共通）

- **保存ガード**: 全保存関数で「nonce 不正 / autosave / 権限不足 / 投稿タイプ不一致」のとき保存されないこと。
- **冪等性**: `atelier_seed_menu_categories`（option ガード）、`atelier_ensure_page`（既存検出）、リライト flush（option ガード）。
- **既定値**: `atelier_default` / `atelier_format_staff` / `atelier_format_gallery_item` の空・未設定時の挙動。
- **エスケープ系**: `atelier_sanitize_inline_html`、`atelier_text_with_breaks`、`atelier_normalize_tel` の境界値。
- **判定関数**: `atelier_is_*_context()` を各テンプレート条件でモックし true/false を検証。
