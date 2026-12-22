# wp_theme-hair_salon_website_art_technic_clean

`wp_theme-hair_salon_website_art_technic_clean` は、ヘアサロン ATELIER のデモサイト用 **WordPress テーマ** です。
`sample-html/` の静的デザイン（NEWS / MENU / STAFF / GALLERY）を WordPress 化したもので、
フロントエンドビルドには Vite + TypeScript + Tailwind CSS v4 を使用します。

<img width="1200" height="824" alt="image" src="https://github.com/user-attachments/assets/079cc73d-77f0-4fe7-bc77-f6c3b797c88a" />

## 前提環境

- WordPress: 6.9 系（Local by Flywheel を想定）
- PHP: 8.2.x ~
- Node.js: v20+ / npm 10+ または pnpm 9+
- 開発環境: VSCode または Cursor

## インストール / 有効化

1. このテーマディレクトリを以下に配置
   - `wp-content/themes/wp_theme-hair_salon_website_art_technic_clean`
2. ターミナルでテーマディレクトリへ移動し、依存をインストール → ビルド

   ```bash
   pnpm install
   pnpm run build   # 初回は本番ビルドで dist/ を生成
   ```

3. WordPress 管理画面 `外観 > テーマ` から `Hair Salon Atelier` を有効化
4. `外観 > カスタマイズ` で以下を設定
   - **サイト基本情報**: サイトのタイトル（店名）／キャッチフレーズ／サイトアイコン
   - **ヒーロー (Atelier)**: Eyebrow・見出し・サブ・CTA ラベル・ヒーロー画像
   - **Philosophy**: Statement の文言
   - **店舗情報**: 住所・電話・営業時間・定休日・店主・アクセス・Google マップ埋め込み URL
   - **SNS**: Instagram / X / YouTube / LINE URL
   - **予約**: WEB 予約 URL（ホットペッパー等）・LINE 予約 URL
5. `固定ページ` を以下の内容で2つ作成
   - トップ用
     - タイトル: `Home`（任意）／本文は空でOK／公開
   - ニュース一覧用
     - タイトル: `News`／スラッグ: `news`／本文は空でOK／公開
6. `設定 > 表示設定` で以下を設定
   - ホームページの表示: 固定ページ
   - ホームページ: `Home`
   - 投稿ページ: `News`
7. `スタッフ` ページを表示したいので、固定ページをもう1つ作成
   - タイトル: `Staff`／スラッグ: `staff`／本文は空でOK
   - **ページ属性 > テンプレート** で「スタッフ一覧」を選択／公開
8. コンテンツを追加
   - `メニュー` → `レストランメニュー` のヘアサロン版「サロンメニュー」 (`menu_item`) で料金を登録
   - `ギャラリー` → 「ギャラリー」(`gallery_item`) で作品6枚を登録（並び順は **メニュー順** で制御）
   - `投稿` → ニュース記事を投稿
   - `ユーザー` → スタッフを追加し、プロフィール画面の「スタッフ情報」欄を入力

## 開発時の使い方

```bash
pnpm install   # 初回のみ
pnpm dev       # src/ を保存するたびに dist/ へ自動ビルド
```

- PHP だけの編集はビルド不要、ブラウザを更新すれば反映されます。
- VSCode / Cursor から `Tasks: Run Task` →「Vite: ウォッチ（src 変更で自動ビルド）」でも起動できます。

本番リリース時は:

```bash
pnpm run build
```

## テスト

このテーマには単体・結合テストがあります。**ロジックを追加・変更したら、テストも追加してください。**

| 種別 | コマンド | 前提 |
|------|----------|------|
| PHP 単体 | `composer test:unit` | `composer install` |
| PHP 結合 | `composer test:integration` | `composer install` + テスト用 DB + `tests/integration/.env` |
| TS 単体 | `pnpm test` | `pnpm install` |

PHP テストには Composer の依存が必要なので、初回は `composer install` を実行してください。

結合テストを実行する場合は、自分の Local 環境に合わせて DB 接続情報を設定します。

```bash
composer install
# .env を作成（Windows / PowerShell）
Copy-Item tests/integration/.env.example tests/integration/.env
# macOS / Linux の場合
# cp tests/integration/.env.example tests/integration/.env
# tests/integration/.env の DB ホスト/ポートを Local の値に書き換える
composer test:integration
```

- 単体テスト: `tests/unit/`（`php` / `js`）
- 結合テスト: `tests/integration/php/`
- 総合テスト: `tests/system/`（Excel・手動テスト資料）

## 主なファイル構成

- `functions.php` ─ 各機能ファイルを require し、テーマセットアップを行う薄いエントリ
- `inc/`
  - `enqueue.php` ─ CSS/JS/Google Fonts の読み込み
  - `customizer.php` ─ 外観 > カスタマイズ（店舗情報・ヒーロー・SNS・予約 URL など）
  - `menu.php` ─ CPT `menu_item` + タクソノミー `menu_category`
  - `gallery.php` ─ CPT `gallery_item`（hero/grid 用の `gallery_position` メタ）
  - `staff.php` ─ WordPress ユーザーをスタッフとして扱う（user_meta 拡張）
  - `helpers.php` ─ ヘッダーナビ・店舗情報の取得ヘルパー
- `template-parts/` ─ ヘッダーナビ・モバイルメニュー・モーダルなど再利用テンプレ
- `src/` ─ TypeScript と Tailwind v4（CSS-first）ソース
- `dist/` ─ ビルド成果物（コミット対象）
- `tests/` ─ 単体（unit）・結合（integration）・総合（system）テスト
- `sample-html/` ─ 元デザインの参照用（編集禁止）
- `.cursor/rules/` ─ Cursor 用のコーディング規約

## トラブルシューティング

- **CSS/JS が反映されない**: `pnpm run build` 実行 → `dist/css/app.css` と `dist/js/theme.js` が存在するか確認
- **/news/ や /menu/ が 404**: `設定 > パーマリンク` で **保存** ボタンを押してリライトルール再生成
- **STAFF ページが空**: ユーザーのプロフィールで「公開する」にチェック + 「スタッフ写真」を設定

## ライセンス

GNU General Public License v3
