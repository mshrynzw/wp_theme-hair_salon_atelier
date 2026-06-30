# 01. システム概要・全体構成

> 本書は `wp_theme-hair_salon_website_art_technic_clean`（ヘアサロン ATELIER テーマ）の
> 設計を、単体・結合・総合テストの基礎資料として整理したものです。
> 設計書一式は `docs/design/` 配下に分割しています。

## 1.1 ドキュメント一覧

| ファイル | 内容 | 主な対象テスト |
|---|---|---|
| `01_overview.md`（本書） | システム概要・全体構成・ディレクトリ・前提環境 | 総合 |
| `02_content-model.md` | NEWS / MENU / STAFF / GALLERY のデータ設計（CPT・メタ・ユーザー） | 単体・結合 |
| `03_customizer.md` | カスタマイザー設定一覧（設定キー・型・sanitize・デフォルト） | 単体・結合 |
| `04_templates.md` | テンプレート階層・テンプレートパーツ・画面遷移 | 結合・総合 |
| `05_frontend.md` | フロントエンド（TypeScript モジュール・ビルド・デザイントークン） | 単体・結合 |
| `06_functions.md` | PHP 関数・フック一覧（入出力・副作用） | 単体 |

## 1.2 プロダクト概要

- **名称**: Hair Salon Atelier（テーマ表示名）
- **テーマ ID（ディレクトリ名）**: `wp_theme-hair_salon_website_art_technic_clean`
- **テキストドメイン**: `hair-salon-atelier`
- **関数・設定・メタのプレフィックス**: `atelier_`
- **バージョン**: 1.0.0（`style.css`）
- **目的**: `sample-html/` の静的デザイン（NEWS / MENU / STAFF / GALLERY）を WordPress テーマ化したヘアサロンのデモサイト。

## 1.3 前提環境

| 項目 | 値 | 出典 |
|---|---|---|
| WordPress | 6.5 以上（Tested up to 6.9） | `style.css` |
| PHP | 8.2.x ~ | `style.css` / README |
| Node.js | v20+ / npm 10+ または pnpm 9+ | README |
| ローカル環境 | Local by Flywheel 想定 | README |
| フロントビルド | Vite 6 + TypeScript 5 + Tailwind CSS 4 | `package.json` |

## 1.4 全体構成図

```
[ブラウザ]
   │  HTTP
   ▼
[WordPress テンプレート階層]
   ├─ front-page.php（トップ）
   ├─ home.php / single.php / index.php（NEWS = 標準投稿）
   ├─ archive-menu_item.php / single-menu_item.php（MENU = CPT）
   ├─ archive-gallery_item.php（GALLERY = CPT）
   ├─ page-staff.php（STAFF = WP ユーザー）
   ├─ page.php / 404.php
   ├─ header.php / footer.php
   └─ template-parts/*（カード・モーダル・CTA など再利用部品）
        │ get_theme_mod / get_post_meta / get_user_meta
        ▼
[データ層]
   ├─ 投稿 post（NEWS）+ category / post_tag
   ├─ CPT menu_item + tax menu_category + postmeta（価格）
   ├─ CPT gallery_item + postmeta（作品情報）
   ├─ ユーザー user + usermeta（atelier_staff_*）= STAFF
   └─ theme_mod（カスタマイザー設定 atelier_*）
        ▲
        │ 登録・保存
[inc/*.php（機能モジュール）]
   ├─ enqueue.php（アセット読込）
   ├─ customizer.php（カスタマイザー）
   ├─ menu.php / gallery.php / staff.php（コンテンツ）
   ├─ setup-pages.php（有効化時の自動構成）
   └─ helpers.php（共通ヘルパー・デフォルト値）

[フロント JS（dist/js/theme.js）]
   └─ ヘッダー / モバイルメニュー / 各モーダル / タブ / アコーディオン
      / NEWS フィルタ / フェードイン / Esc キー
```

## 1.5 ディレクトリ構成（実体）

```
wp_theme-hair_salon_website_art_technic_clean/
├── style.css                  テーマヘッダー（メタ情報のみ）
├── functions.php              初期化エントリ（inc を require）
├── header.php / footer.php
├── front-page.php             トップ
├── home.php                   NEWS 一覧（投稿ページ）
├── single.php                 NEWS 詳細
├── index.php                  フォールバック（アーカイブは home を再利用）
├── page.php                   汎用固定ページ
├── page-staff.php             STAFF 一覧（Template Name: スタッフ一覧）
├── archive-menu_item.php      MENU 一覧
├── single-menu_item.php       MENU 詳細
├── archive-gallery_item.php   GALLERY 一覧（/works/）
├── 404.php
├── inc/
│   ├── helpers.php            ナビ・店舗情報取得・デフォルト値の唯一の定義元
│   ├── enqueue.php            CSS/JS/Google Fonts
│   ├── customizer.php         外観 > カスタマイズ
│   ├── menu.php               CPT menu_item + tax menu_category
│   ├── gallery.php            CPT gallery_item
│   ├── staff.php              WP ユーザー拡張（user_meta）
│   └── setup-pages.php        有効化時に固定ページ自動生成・表示設定
├── template-parts/
│   ├── breadcrumb.php
│   ├── mobile-menu.php
│   ├── reserve-cta.php
│   ├── reserve-modal.php
│   ├── gallery-modal.php
│   ├── news-detail-modal.php
│   ├── card-news.php
│   ├── card-staff.php
│   ├── card-menu.php
│   └── card-gallery.php
├── src/                       Vite ソース（TypeScript + Tailwind v4）
│   ├── main.ts                エントリ（各 init を順次呼ぶ）
│   ├── header.ts / mobile-menu.ts / fade-up.ts / escape-key.ts
│   ├── gallery-modal.ts / news-detail-modal.ts / reserve-modal.ts
│   ├── news-filter.ts / menu-tabs.ts / accordion.ts
│   └── styles/theme.css       デザイントークン + コンポーネント CSS
├── dist/                      ビルド成果物（コミット対象）
│   ├── css/app.css
│   └── js/theme.js
├── images/                    テーマ同梱の固定画像・デフォルト画像
├── sample-html/               元デザイン（参照専用・編集禁止）
├── package.json / pnpm-lock.yaml / tsconfig.json / vite.config.ts
└── docs/design/               本設計書
```

> 注: AGENTS.md には `archive-staff.php` の記載があるが、実装は固定ページ
> テンプレート `page-staff.php`（スラッグ `staff`）で STAFF 一覧を提供する方式。

## 1.6 主要コンテンツモデルの方針（要約）

| 画面 | 実装 | URL 例 | 詳細 |
|---|---|---|---|
| NEWS | 標準投稿 `post` | `/news/`、`/?p=ID` | `02_content-model.md` §2.1 |
| MENU | CPT `menu_item` + tax `menu_category` | `/menu/`、`/menu/<slug>/` | §2.2 |
| STAFF | WP ユーザー + `user_meta` | `/staff/` | §2.3 |
| GALLERY | CPT `gallery_item` | `/works/`、トップ `#gallery` | §2.4 |

詳細なデータ項目・取得関数・整形仕様は各章を参照。

## 1.7 ビルド・デプロイ

| コマンド | 動作 | 出力 |
|---|---|---|
| `pnpm install` | 依存導入 | `node_modules/` |
| `pnpm dev` / `pnpm watch` | `vite build --watch`（保存ごとに再ビルド） | `dist/` |
| `pnpm run build` | 本番ビルド | `dist/css/app.css`, `dist/js/theme.js` |

- 出力パスは固定で、`inc/enqueue.php` がこのパスを参照（存在チェックあり）。
- PHP のみの編集はビルド不要。

## 1.8 セットアップ手順（総合テストの前提条件）

1. テーマ配置 → `pnpm install` → `pnpm run build`
2. `外観 > テーマ` で有効化（→ 有効化フックで固定ページ Home/News/Staff を自動生成し表示設定を構成、初期 menu_category をシード、リライトルール flush）
3. `外観 > カスタマイズ` で店名・ヒーロー・店舗情報・SNS・予約 URL を設定
4. `staff` 固定ページに「スタッフ一覧」テンプレートが自動適用される
5. コンテンツ投入: メニュー（料金）・ギャラリー（6 件）・投稿（NEWS）・ユーザー（スタッフ公開フラグ + 写真）
6. `/news/` `/menu/` が 404 の場合は `設定 > パーマリンク` を保存してリライト再生成

> 詳細手順は `README.md`。テスト時のデータ準備チェックリストとして §1.8 を利用する。
