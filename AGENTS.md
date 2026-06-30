# wp_theme-hair_salon_website_art_technic_clean

ATELIER（ヘアサロン）デモサイト用の WordPress テーマ。
`sample-html/` の静的 HTML を WordPress 化したもの。

このファイルは Cursor / OpenAI Codex / Claude Code など、AGENTS.md 規約に
対応した AI コーディングアシスタントに対する **プロジェクト共通の指示書** です。
人間の開発者向けの README は `README.md` を参照してください。

---

## 1. プロジェクト概要

- **テーマ ID（ディレクトリ名）**: `wp_theme-hair_salon_website_art_technic_clean`
- **テキストドメイン**: `hair-salon-atelier`
- **関数プレフィックス**: `atelier_`（グローバル汚染防止のため必ず付ける）
- **想定 WordPress**: 6.9 系 / PHP 8.2 系（参考: 兄弟テーマ `wp_theme-demo_site_design_restaurant`）
- **想定ローカル環境**: Local by Flywheel

### フロントエンドビルド

- Vite 6 + TypeScript 5 + Tailwind CSS 4（CSS-first 設定）
- パッケージマネージャ: pnpm（npm でも可）
- 開発: `pnpm dev`（= `vite build --watch`） / 本番: `pnpm run build`
- 出力先は固定:
  - JS → `dist/js/theme.js`
  - CSS → `dist/css/app.css`

---

## 2. ディレクトリ構成（追加時はこの場所に）

```
.
├── AGENTS.md                  ← このファイル
├── README.md                  ← 人間向け
├── style.css                  ← テーマヘッダー（必須）
├── functions.php              ← 初期化・アセット読込・カスタマイザー入口
├── header.php / footer.php / index.php
├── front-page.php             ← トップ（sample-html/index.html 相当）
├── home.php / single.php / archive.php  ← NEWS（標準 post）
├── archive-staff.php          ← STAFF 一覧（WP ユーザー由来）
├── archive-menu_item.php      ← MENU 一覧
├── single-menu_item.php       ← MENU 詳細
├── archive-gallery_item.php   ← GALLERY 一覧
├── single-gallery_item.php    ← GALLERY 詳細
├── inc/                       ← 機能別 PHP モジュール
│   ├── customizer.php         ← 外観 > カスタマイズ
│   ├── menu.php               ← CPT: menu_item + tax: menu_category
│   ├── gallery.php            ← CPT: gallery_item
│   ├── staff.php              ← WP ユーザー拡張（CPT は作らない）
│   └── enqueue.php            ← wp_enqueue_* 集約
├── template-parts/            ← 再利用テンプレート
│   ├── header-nav.php
│   ├── hero.php
│   ├── card-news.php
│   ├── card-staff.php
│   ├── card-menu.php
│   └── card-gallery.php
├── images/                    ← テーマ同梱の固定画像（logo など）
├── src/                       ← Vite ソース
│   ├── main.ts
│   ├── styles/theme.css       ← Tailwind v4 の `@theme` 定義
│   ├── header.ts              ← scrolled クラス付与・モバイルメニュー
│   ├── gallery-modal.ts       ← ギャラリーモーダル
│   ├── reserve-modal.ts       ← 予約モーダル
│   └── fade-up.ts             ← .fade-up の IntersectionObserver
├── dist/                      ← Vite 出力（コミット対象）
├── sample-html/               ← 元デザイン（参照専用・編集禁止）
├── tests/                     ← 単体・結合・総合テスト
│   ├── unit/                  ← 単体テスト（php / js）
│   ├── integration/           ← 結合テスト（WP_UnitTestCase）
│   └── system/                ← 総合テスト（Excel・手動）
├── .cursor/rules/             ← Cursor 用ルール
├── .cursorignore
├── .editorconfig
├── .gitignore
├── .vscode/
├── package.json / pnpm-lock.yaml
├── tsconfig.json
└── vite.config.ts
```

---

## 3. コンテンツモデル（必ずこの方針で）

| 画面 | 実装 | 備考 |
|---|---|---|
| **NEWS** | 標準「投稿（`post`）」 | 一覧は `home.php`（固定ページ Blog）/ 詳細は `single.php` |
| **MENU** | CPT `menu_item` + タクソノミー `menu_category` | 価格はポストメタ `atelier_menu_item_price`（文字列） |
| **STAFF** | **WordPress ユーザー** と紐付け | CPT を作らない。`get_users()` で取得し、追加情報は `user_meta` |
| **GALLERY** | CPT `gallery_item` | `menu_category` を関連タクソノミーに含めるかは未定 |

### STAFF の詳細仕様

- スタッフは **WordPress のユーザーアカウント** とする
- 表示対象: `role__in = ['administrator','editor','author']` から選別、または独自ロール `stylist`
- 追加プロフィール項目（`user_meta`）:
  - `atelier_staff_position` … 役職（例: Stylist / Owner）
  - `atelier_staff_catchphrase` … キャッチコピー
  - `atelier_staff_message` … 紹介文（長文）
  - `atelier_staff_instagram_url`
  - `atelier_staff_order` … 表示順（数値、小さいほど上）
  - `atelier_staff_is_public` … 公開フラグ（'1' / ''）
- 顔写真は WordPress 標準のプロフィール画像ではなく、`atelier_staff_photo_id`（attachment ID）で **メディアライブラリから選択** できるようにする（restaurant テーマの `WP_Customize_Media_Control` 流儀を `show_user_profile` / `edit_user_profile` で再現）
- 入力欄は `show_user_profile` / `edit_user_profile` / `personal_options_update` / `edit_user_profile_update` で実装

---

## 4. サイト情報は「外観 > カスタマイズ」で一元管理

店名・店舗情報・SNS リンク・ヒーロー文言など、**コンテンツ以外で運用者が変えうるものはすべて
カスタマイザー**（`customize_register`）に集約する。テンプレートにハードコードしない。

### セクション設計（最低限）

- **サイト基本情報**（WordPress 標準を流用）
  - サイトのタイトル … 店名
  - キャッチフレーズ … サブコピー
  - サイトアイコン
- **`atelier_hero`** … ヒーロー
  - 画像、Eyebrow、見出し、サブ、CTA ラベル
- **`atelier_about`** … Philosophy / Statement
- **`atelier_shop`** … 店舗情報
  - 住所、電話、メール、営業時間（複数行）、定休日、地図埋め込み URL
- **`atelier_sns`** … Instagram / X / LINE URL
- **`atelier_reserve`** … 予約ボタンの遷移先 URL（外部予約システム）

### テスト実装ルール

- `add_setting` には **必ず `sanitize_callback`** を渡す
- テンプレートでは `get_theme_mod( 'atelier_xxx', 'デフォルト' )` で取得し、第2引数のデフォルトを必ず指定
- 画像は `WP_Customize_Media_Control` + `absint`、表示時は `wp_get_attachment_image_url( $id, 'full' )`
- ヘルパー関数（例: `atelier_get_hero_image_attrs()`）を `inc/customizer.php` か専用ヘルパーに集約

---

## 5. コーディング規約（短縮版・詳細は `.cursor/rules/` を参照）

### 共通

- 文字コード: UTF-8（BOM なし） / 改行: LF / 末尾改行: あり / 末尾空白なし
- インデント: PHP = タブ、それ以外（TS/CSS/JSON/MD）= スペース2
- 翻訳: テキストドメイン `'hair-salon-atelier'`

### PHP（WordPress）

- WordPress Coding Standards 準拠
- 出力は必ずエスケープ（`esc_html` / `esc_attr` / `esc_url` / `wp_kses_post`）
- 機能ファイル冒頭に `defined( 'ABSPATH' ) || exit;`
- 直書きの `<script>` / `<link>` は禁止。`wp_enqueue_script/style` 経由
- `functions.php` は薄く保ち、機能は `inc/` に分割して `require_once`

### TS / CSS（フロント）

- `src/main.ts` をエントリにして、機能ごとに `src/<feature>.ts` を `import`
- DOM 取得は `querySelector` で **必ず null チェック**
- jQuery は使わない
- Tailwind v4 の `@theme` で `sample-html` のデザイントークン
  （`salon.*` カラー、`Cormorant Garamond` / `Zen Old Mincho` / `Zen Kaku Gothic New` / `EB Garamond`）を定義
- 出力ファイル名は `dist/js/theme.js`・`dist/css/app.css` 固定（`functions.php` がこのパスを参照）

---

## 6. テスト方針

ロジックを追加・変更するときは、原則として同じ変更内で **単体テストと結合テストのコードも書く**。
UI 表示や手動確認が主目的の変更でも、テストコードで検証できる分岐・変換・保存処理があれば追加する。

### 配置

- 単体 PHP: `tests/unit/php/*Test.php`
- 単体 TS: `tests/unit/js/*.test.ts`
- 結合 PHP: `tests/integration/php/*Test.php`
- 総合: `tests/system/`（Excel・手動テスト資料。自動テストコードは置かない）

### 実装ルール

- PHP 単体テストは WordPress 非依存のロジックを対象にし、`tests/unit/php/bootstrap.php` のスタブを使う
- PHP 結合テストは `WP_UnitTestCase` を使い、CPT / タクソノミー / メタ保存 / nonce / 権限など WordPress 連携を検証する
- TS 単体テストは Vitest + jsdom を使い、DOM を組み立てて `src/<feature>.ts` の公開関数を検証する
- 既存挙動を変更する場合は、先に失敗するテストを追加し、その後に実装を直す
- テストを書けない場合は、理由と手動確認観点を作業報告に明記する

### 実行コマンド

```bash
# PHP 単体
composer test:unit

# PHP 結合（必要に応じて tests/integration/.env を作成）
composer test:integration

# TS 単体
pnpm test
```

---

## 7. よく使うコマンド

```bash
# 初回
pnpm install

# 開発（src/ を保存するたび dist/ に自動ビルド）
pnpm dev

# 本番ビルド
pnpm run build
```

PHP だけの編集はビルド不要、ブラウザ更新で反映。

---

## 8. 参考プロジェクト

兄弟テーマ `wp_theme-demo_site_design_restaurant`（パス例:
`C:/Users/.../wp-content/themes/wp_theme-demo_site_design_restaurant`）が
本テーマと同じ Vite + Tailwind + TS + WordPress 構成。

- `functions.php` … カスタマイザー登録パターン
- `inc/restaurant-menu.php` … CPT + タクソノミー + タームメタ + シード
- `vite.config.ts` / `package.json` / `.vscode/tasks.json` … そのまま流用可

新規ファイルを書く前にこのテーマの実装を確認すること。

---

## 9. やってはいけないこと

- ❌ `sample-html/` の編集
- ❌ `dist/` の手動編集（Vite から再生成される）
- ❌ ロジック変更をテストなしで完了扱いにすること（不可の場合は理由と手動確認観点を書く）
- ❌ ハードコードの店名・電話・住所・SNS リンク（カスタマイザー化）
- ❌ STAFF を CPT として実装すること（**ユーザーで実装**）
- ❌ jQuery への依存追加
- ❌ `header.php` への `<script>` / `<link>` 直書き
- ❌ プレフィックスなしのグローバル関数定義
