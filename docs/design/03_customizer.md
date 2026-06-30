# 03. カスタマイザー設計（外観 > カスタマイズ）

> 出典: `inc/customizer.php`（基本セクション）/ `inc/menu.php`（メニューページ）/ `inc/helpers.php`（デフォルト値の唯一の定義元 `atelier_default()`）

## 3.1 設計方針

- 店名以外でも運用者が変える可能性のある値はテンプレートにハードコードせず、すべてカスタマイザーで管理。
- `add_setting` には **必ず `sanitize_callback`** を指定（`atelier_customize_add()` ヘルパーが既定 `sanitize_text_field`）。
- テンプレート側は `get_theme_mod( 'atelier_xxx', atelier_default('atelier_xxx') )` で取得。**デフォルトは `atelier_default()` を唯一の定義元**にし、登録側と取得側の食い違いを防ぐ。
- 画像は `WP_Customize_Media_Control` + `absint`、表示時は `wp_get_attachment_image_url( $id, 'full' )`（`atelier_get_image_attrs()` 経由）。

## 3.2 セクション一覧

| セクション ID | タイトル | priority | 登録元 |
|---|---|---|---|
| （標準）`title_tagline` | サイトのタイトル=店名 / キャッチフレーズ | - | WP 標準 |
| `atelier_hero` | フロント: ヒーロー | 35 | customizer.php |
| `atelier_statement` | フロント: Philosophy | 36 | customizer.php |
| `atelier_shop` | 店舗情報 | 37 | customizer.php |
| `atelier_sns` | SNS | 38 | customizer.php |
| `atelier_reserve` | 予約 / Booking | 39 | customizer.php |
| `atelier_footer` | フッター | 40 | customizer.php |
| `atelier_menu_archive` | メニューページ | 41 | menu.php（`customize_register` priority 20） |

## 3.3 設定一覧（設定キー・型・sanitize・デフォルト）

> Control type は管理画面の入力 UI。sanitize は `add_setting` の `sanitize_callback`。

### ヒーロー（`atelier_hero`）

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `atelier_hero_eyebrow` | text | `sanitize_text_field` | `Hair Atelier — Tokyo` |
| `atelier_hero_title_html` | textarea | `atelier_sanitize_inline_html` | `The Art\nof <em>Beautiful</em>\nHair` |
| `atelier_hero_subtitle` | textarea | `sanitize_textarea_field` | 髪という素材を通じて…（複数行） |
| `atelier_hero_cta_primary_label` | text | `sanitize_text_field` | `RESERVE` |
| `atelier_hero_cta_secondary_label` | text | `sanitize_text_field` | `GALLERY を見る` |
| `atelier_hero_image` | media（画像） | `absint` | `0`（未設定 → `images/hero-default.webp`） |

### Philosophy / Statement（`atelier_statement`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_statement_eyebrow` | text | `sanitize_text_field` | `Our Philosophy` |
| `atelier_statement_title_html` | textarea | `atelier_sanitize_inline_html` | `髪を切ることは、\n<em>物語を編むこと</em>` |
| `atelier_statement_body` | textarea | `sanitize_textarea_field` | 段落本文（空行=段落、改行=`<br>`） |

### 店舗情報（`atelier_shop`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_shop_zip` | text | `sanitize_text_field` | `000-0000` |
| `atelier_shop_address` | textarea | `sanitize_textarea_field` | 東京都〇〇区…（複数行） |
| `atelier_shop_phone` | text | `sanitize_text_field` | `03-0000-0000` |
| `atelier_shop_email` | email | `sanitize_email` | `salon@atelier.jp` |
| `atelier_shop_hours` | textarea | `sanitize_textarea_field` | `10:00 — 19:00\n不定休` |
| `atelier_shop_hours_short` | text | `sanitize_text_field` | `受付時間：10:00 — 19:00（不定休）` |
| `atelier_shop_owner` | text | `sanitize_text_field` | `店主 山田 太郎` |
| `atelier_shop_access` | textarea | `sanitize_textarea_field` | 〇〇線「〇〇駅」から徒歩5分 |
| `atelier_shop_tagline` | textarea | `sanitize_textarea_field` | 技術と感性が交わる場所で… |
| `atelier_shop_map_embed_url` | url | `esc_url_raw` | `atelier_get_default_map_embed_url()` |

### SNS（`atelier_sns`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_sns_instagram_url` | url | `esc_url_raw` | `''` |
| `atelier_sns_twitter_url` | url | `esc_url_raw` | `''` |
| `atelier_sns_youtube_url` | url | `esc_url_raw` | `''` |
| `atelier_sns_line_url` | url | `esc_url_raw` | `''` |

> 空のときは出力側でリンクを描画しない（footer.php / reserve-modal.php で `'' !== $url` を判定）。

### 予約 / Booking（`atelier_reserve`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_reserve_hotpepper_url` | url | `esc_url_raw` | `''` |
| `atelier_reserve_subtitle` | textarea | `sanitize_textarea_field` | ご予約は以下の方法から… |
| `atelier_reserve_cta_lead` | textarea | `sanitize_textarea_field` | はじめての方も… |

### フッター（`atelier_footer`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_footer_copyright` | text | `sanitize_text_field` | `© <現在年> ATELIER Hair Salon. All rights reserved.` |
| `atelier_footer_privacy_url` | url | `esc_url_raw` | `''` |

### メニューページ（`atelier_menu_archive`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `atelier_menu_hero_eyebrow` | text | `sanitize_text_field` | `Services & pricing` |
| `atelier_menu_hero_title_html` | text | `atelier_sanitize_inline_html` | `メニュー <em>— Menu</em>` |
| `atelier_menu_hero_intro` | textarea | `sanitize_textarea_field` | 料金は税込表示です… |
| `atelier_menu_footnote` | textarea | `sanitize_textarea_field` | ※ 表示価格はすべて税込です…（複数行） |

## 3.4 サニタイズ関数とフォーマット用ヘルパー

| 関数 | 役割 | テスト観点 |
|---|---|---|
| `atelier_sanitize_inline_html($v)` | `<em>` `<br>` のみ許可（`wp_kses`） | スクリプト・他タグ混入の除去 |
| `atelier_get_hero_title_html()` | ヒーロー見出し: `inline_html` + `nl2br` | 改行 → `<br>` 変換 |
| `atelier_get_statement_title_html()` | Statement 見出し: 同上 | 同上 |
| `atelier_get_statement_body_html()` | 空行で段落分割 → `<p>nl2br(esc_html())</p>` | 空入力で空文字、空段落スキップ |
| `atelier_get_hero_image_attrs()` | 画像属性（未設定でデフォルト webp） | id 不正で既定 URL |
| `atelier_get_shop_address_html()` | 郵便番号 + 住所を `<br>` 整形 | zip 空で `〒` 行を出さない |
| `atelier_text_with_breaks($v)` | `nl2br(esc_html())` | XSS エスケープ |
| `atelier_normalize_tel($v)` | 数字と `+` のみ抽出（tel: 用） | ハイフン除去 |
| `atelier_get_shop_map_embed_url()` | 地図 URL（未設定で共通デフォルト） | - |

## 3.5 デフォルト値の一元管理（`atelier_default`）

```259:304:inc/helpers.php
function atelier_default( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array(
			// ヒーロー / Statement / 店舗 / メニュー / SNS / 予約 / フッター ...
		);
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}
```

- **登録側（`add_setting` の `default`）と取得側（`get_theme_mod` 第2引数）の両方がこの関数を参照。**
- 未定義キーは空文字を返す。
- 地図 URL は `atelier_get_default_map_embed_url()` を `atelier_default()` 内からも参照（二重定義回避）。

## 3.6 カスタマイザーのテスト観点

- **単体**: 各 sanitize_callback に異常値（HTML タグ、改行、空文字、不正 URL/メール）を渡したときの出力。
- **単体**: `atelier_default()` の全キーが想定どおり返るか／未定義キーで空文字。
- **結合**: カスタマイザーで保存 → フロント（front-page / footer / reserve-modal / reserve-cta / menu archive）に反映。
- **結合**: 未保存状態でもデフォルトが表示される（「プレビューには出るがフロントで空」の回帰防止）。
- **結合**: SNS/予約 URL を空にしたとき該当リンク・区切り（`OR`）が描画されない条件分岐。
