# 04. テンプレート設計（テンプレート階層・画面遷移）

> 出典: ルート直下の各テンプレート / `header.php` / `footer.php` / `template-parts/*`

## 4.1 テンプレート階層と対応画面

| 表示条件 | 使用テンプレート | 画面 | 末尾 CTA |
|---|---|---|---|
| フロントページ（固定ページ Home） | `front-page.php` | トップ | あり |
| 投稿ページ（News） | `home.php` | NEWS 一覧 | あり |
| 投稿詳細 `post` | `single.php` | NEWS 詳細 | あり |
| `menu_item` アーカイブ | `archive-menu_item.php` | MENU 一覧 | あり |
| `menu_item` 詳細 | `single-menu_item.php` | MENU 詳細 | あり |
| `gallery_item` アーカイブ（/works/） | `archive-gallery_item.php` | GALLERY 一覧 | あり |
| 固定ページ（テンプレート「スタッフ一覧」） | `page-staff.php` | STAFF 一覧 | あり |
| その他固定ページ | `page.php` | 汎用ページ | あり |
| カテゴリ/タグ/著者/日付アーカイブ | `index.php` → `get_template_part('home')` | NEWS レイアウト再利用 | あり |
| 404 | `404.php` | Not Found | あり |

> `index.php` は投稿があれば `home.php` のレイアウトを再利用、無ければ Not Found 表示。

## 4.2 共通レイアウト

### `header.php`

- `<head>`: `wp_head()` のみ（`<script>`/`<link>` 直書きなし）。
- ロゴ: サイト名（`bloginfo('name')`）+ キャッチフレーズ（`description`）。
- グローバルナビ: `atelier_get_nav_items()` をループ。`active` で `aria-current="page"`。
- アクション: `RESERVE`ボタン（`data-reserve-open`）+ ハンバーガー（`data-mobile-menu-open`）。
- 末尾で `template-parts/mobile-menu` を読み込む。

### ナビゲーション項目（`atelier_get_nav_items`）

| ラベル | URL | active 判定 |
|---|---|---|
| NEWS | 投稿ページ permalink（無ければ `/news/`） | `atelier_is_news_context()` |
| STAFF | 固定ページ `staff` permalink（無ければ `/staff/`） | `atelier_is_staff_context()` |
| MENU | `menu_item` アーカイブ（無ければ `/menu/`） | `atelier_is_menu_context()` |
| GALLERY | フロントなら `#gallery`、他は `/#gallery` | 常に false（アンカー） |

### `footer.php`

- 店舗情報（OWNER / TEL / MAIL / HOURS / ADDRESS / ACCESS）= カスタマイザー値。
- SNS（Instagram / X / YouTube）= URL が空でない項目のみ描画。
- フッターナビ = Home + `atelier_get_nav_items()` + Reserve。
- Google マップ iframe（URL があれば）。
- 末尾で共通モーダル 3 種を読み込み: `reserve-modal` / `gallery-modal` / `news-detail-modal`、その後 `wp_footer()`。

### `<body>` クラス（`atelier_body_class`）

文脈に応じて `is-menu-context` / `is-news-context` / `is-staff-context` を付与（CSS フック）。

## 4.3 テンプレートパーツ仕様（入力 `$args`）

| パーツ | 主な `$args` | ガード（return 条件） | 出力概要 |
|---|---|---|---|
| `breadcrumb.php` | `trail: [{label, url?}]` | trail 空で return | Home + パンくず |
| `mobile-menu.php` | なし | - | モバイルナビ（`#mobile-menu`） |
| `reserve-cta.php` | なし（カスタマイザー値） | - | 予約 CTA セクション |
| `reserve-modal.php` | なし | - | `#reserve-modal-overlay`（HOT PEPPER/LINE/TEL） |
| `gallery-modal.php` | なし | - | `#modal-overlay`（中身は JS で差替） |
| `news-detail-modal.php` | なし | - | `#news-detail-modal-overlay`（中身は JS） |
| `card-news.php` | `post: WP_Post`, `delay` | post 不正で return | NEWS カード + 詳細 JSON |
| `card-staff.php` | `staff: array`, `delay`, `sizes`, `hide_sns` | `name_ja` 無しで return | スタッフカード |
| `card-menu.php` | `post: WP_Post` | post 無しで return | アコーディオン 1 行 |
| `card-gallery.php` | `item: array`, `index`, `delay`, `grid_class`, `sizes` | `title` 無しで return | ギャラリーカード（ボタン + data-*） |

> `get_template_part(..., null, $args)`（WP 5.5+ の第3引数）で値を渡す。各パーツは型チェックして安全に return。

## 4.4 画面別の構成

### front-page.php（トップ）

`#hero`（カスタマイザー: 画像/eyebrow/title/subtitle/CTA）
→ `#statement`（Philosophy）
→ `#gallery`（`atelier_get_gallery_items_front()` を `g1`〜`g6` で配置、0 件ならメッセージ）
→ `#news`（最新 3 件。0 件ならセクションごと非表示）
→ `reserve-cta`。

### home.php（NEWS 一覧）

パンくず → セクション見出し（投稿ページ本文を intro に流用）
→ フィルタ（`category` / `post_tag` の `hide_empty` ターム）→ NEWS グリッド（全件）
→ 空フィルタ用メッセージ（`data-news-empty` hidden）。
投稿 0 件なら「記事がまだ投稿されていません」。

### archive-menu_item.php（MENU 一覧）

パンくず → ヒーロー（カスタマイザー）
→ タブ（`atelier_get_menu_categories_sorted()`、先頭タブが active）
→ 各カテゴリのパネル（`card-menu` をループ、`atelier_get_menu_items_in_category()`）
→ 注記（footnote）。カテゴリ 0 件 / 項目 0 件はそれぞれメッセージ。

### page-staff.php（STAFF 一覧）

パンくず → 見出し（固定ページ本文を intro に流用）
→ `atelier_get_public_staff()` を `card-staff` でループ。公開スタッフ 0 件は案内メッセージ。

### single.php / single-menu_item.php（詳細）

パンくず（一覧へのリンク付き）→ タイトル・メタ（NEWS は日付/著者、MENU は価格）
→ アイキャッチ → `the_content()` → 一覧へ戻るリンク。

### archive-gallery_item.php（/works/）

パンくず → 見出し → 全作品を `card-gallery` でループ（`delay` は 6 件周期）。

## 4.5 画面遷移・オーバーレイ

```
[全ページ共通ヘッダー]
  RESERVE / ハンバーガー
      │ data-reserve-open          │ data-mobile-menu-open
      ▼                            ▼
  予約モーダル                  モバイルメニュー
  (#reserve-modal-overlay)      (#mobile-menu)

[トップ #gallery] / [/works/]
  ギャラリーカード ─ click ─▶ ギャラリーモーダル (#modal-overlay)

[NEWS 一覧/トップ]
  NEWS カード ─ click ─▶ NEWS 詳細モーダル (#news-detail-modal-overlay)
  ※ NEWS 詳細「ページ」(single.php) はカードからではなく直 URL でアクセス

[Esc キー] ─▶ すべてのオーバーレイを閉じる（atelier:close-overlays）
```

> 詳細な JS 挙動は `05_frontend.md` を参照。

## 4.6 エスケープ方針（出力セキュリティ）

| 出力先 | 関数 |
|---|---|
| テキスト | `esc_html` / `esc_html_e` |
| 属性 | `esc_attr` / `esc_attr_e` |
| URL | `esc_url` |
| 改行付き HTML | `atelier_text_with_breaks`（`nl2br(esc_html())`） |
| `<em>`/`<br>` 限定 HTML | `atelier_sanitize_inline_html` + `nl2br` |

`phpcs:ignore WordPress.Security.EscapeOutput` は、ヘルパーが既にサニタイズ済み HTML を返す箇所のみに限定して付与。

## 4.7 テンプレートのテスト観点

- **結合**: 各 URL が正しいテンプレートにルーティングされる（パーマリンク設定後）。
- **結合**: コンテンツ 0 件時の空状態メッセージ（NEWS/MENU/GALLERY/STAFF）。
- **結合**: パンくず・「一覧へ戻る」リンク先の正しさ。
- **総合**: ナビ active 状態（`aria-current`）が現在ページと一致。
- **総合**: モーダル/モバイルメニューの開閉・フォーカス遷移・Esc 閉じ。
- **セキュリティ**: 各フィールドに HTML/スクリプトを入れても出力がエスケープされる。
