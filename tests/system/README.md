# 総合テスト

このフォルダには、手動で実施する総合テストの資料を配置します。

## 配置するもの

- Excel 形式の総合テスト仕様書
- 手動確認用のチェックリスト
- テスト実施時の補足資料

## テストシートの列構成（推奨）

Excel の各行を1テストケースにする。最低限、次の列を用意する。

| 列              | 内容                                     |
| --------------- | ---------------------------------------- |
| No.             | 連番                                     |
| 大分類 / 中分類 | 例: コンテンツ表示 / MENU                |
| 対象画面・URL   | `/`、`/news/`、`/menu/` など             |
| テスト観点      | 何を確認するか                           |
| 前提条件        | データ投入状態、ログイン有無、画面幅など |
| 手順            | 操作ステップ                             |
| 期待結果        | 合格条件                                 |
| 環境            | ブラウザ / 端末幅                        |
| 優先度          | 高 / 中 / 低                             |
| 結果            | OK / NG                                  |
| 実施日・実施者  |                                          |
| 備考・不具合    |                                          |

シートは観点ごとにタブ分けすると再テスト時に管理しやすい
（例: ①ページ表示 / ②コンテンツ / ③カスタマイザー / ④操作・モーダル / ⑤レスポンシブ・A11y / ⑥異常系 / 環境マトリクス）。

## テスト観点

### A. ページ表示

- トップ（`front-page.php`）、NEWS 一覧（`home.php`）、NEWS 詳細（`single.php`）、
  MENU 一覧/詳細（`archive-menu_item.php` / `single-menu_item.php`）、
  GALLERY 一覧（`archive-gallery_item.php`）、STAFF（`page-staff.php`）、404（`404.php`）が
  正しいテンプレートで表示される
- パーマリンク設定後に `/news/` `/menu/` `/works/` などが 404 にならない
- ヘッダー / フッターが全ページで共通表示される

### B. コンテンツ表示

- 投稿・CPT・ユーザーで登録した内容が一覧/詳細に正しく出る
- 並び順（GALLERY・MENU はメニュー順、STAFF は `atelier_staff_order`）が意図通り
- 非公開スタッフ（`atelier_staff_is_public` 未チェック）が一覧に出ない
- 価格・カテゴリ・写真など各メタが表示に反映される
- 画像未設定時にデフォルト画像（例 `staff-default.svg`）になる

### C. カスタマイザー

- ヒーロー、Philosophy、店舗情報、SNS、予約 URL の各設定が、変更後にフロントへ反映される
- 未入力時にデフォルト値で破綻しない（空欄でレイアウト崩れ・空リンクが出ない）
- 電話番号が `tel:` リンクとして正しく機能する

### D. インタラクション

- ギャラリーモーダル（`gallery-modal`）: 開閉、内容差し替え、背景スクロール固定
- 予約モーダル（`reserve-modal`）: 開閉、予約 URL への遷移
- NEWS フィルタ（`news-filter`）: カテゴリ絞り込み、該当なし表示、「すべて」で復帰
- NEWS 詳細モーダル（`news-detail-modal`）: 本文・画像・日付表示、不正 JSON で開かない
- MENU タブ（`menu-tabs`）／アコーディオン（`accordion`）の切り替え
- モバイルメニュー（`mobile-menu`）: ハンバーガー開閉
- ヘッダー（`header`）: スクロールで `scrolled` クラス付与
- ESC キー（`escape-key`）: モーダルが閉じる
- フェードイン（`fade-up`）: スクロールで要素が表示される

### E. 外部導線リンク

- 予約ボタン（WEB 予約 / LINE）が正しい URL へ遷移する
- SNS（Instagram / X / YouTube / LINE）リンク先が正しい
- Google マップ埋め込みが表示される
- 未設定の SNS はボタン自体が出ない（空リンクにならない）

### F. アクセシビリティ

- モーダルの `role` / `aria-modal` / フォーカス移動、ESC・閉じるボタンで閉じる
- 画像の `alt`、ボタンの `aria-label` が適切
- キーボードのみで主要操作（ナビ、モーダル開閉、フィルタ）が可能

### G. 異常系

- データ 0 件（NEWS / MENU / STAFF / GALLERY が空）のときの表示
- 長文・長いスタッフ名・大量カテゴリでのレイアウト
- 画像なし、絵文字や特殊文字、半角/全角混在
- 検索結果なし、存在しない URL → 404

### H. 非機能（必要に応じて）

- 表示速度（特にヒーロー画像の `loading` / `fetchpriority`）
- ページタイトル・メタ説明・OGP（SNS シェア時の見え方）
- コンソールエラー / 404 アセットがないか（CSS/JS が読めているか）

## 単体・結合テストとの役割分担

データ変換・保存・分岐ロジック（`atelier_normalize_tel`、メタ保存、nonce/権限ガード、
フィルタロジックなど）は単体・結合テストで自動検証済み。
総合テストでは、それらが実画面で意図通りに **見える / 操作できる** かという、
表示・導線・レスポンシブ・異常系の視点に重点を置く。

## コード規模の確認（tokei）

総合テストの項目数の目安や、どの言語・フォルダが厚いかを把握するときに、
[tokei](https://github.com/XAMPPRocky/tokei) で行数を集計します。

### インストール

未導入の場合は、いずれかの方法でインストールします。

- Scoop: `scoop install tokei`
- cargo（Rust あり）: `cargo install tokei`
- [Releases](https://github.com/XAMPPRocky/tokei/releases) から Windows 用バイナリを取得

インストール後、テーマのルートで次を実行できることを確認します。

```bash
tokei --version
```

### 集計コマンド（共通）

テーマのルート（`wp_theme-hair_salon_atelier/`）で実行します。
依存パッケージ・ビルド成果物・参照用 HTML は除外し、**自作コード＋テスト** を数えます。

```bash
tokei --exclude node_modules --exclude vendor --exclude dist --exclude .vite --exclude sample-html
```

| 除外対象 | 理由 |
| --- | --- |
| `node_modules/` | npm 依存パッケージ |
| `vendor/` | Composer 依存パッケージ |
| `dist/` | Vite ビルド成果物（`src/` と重複するため） |
| `.vite/` | Vite の中間生成物 |
| `sample-html/` | 参照専用の静的 HTML（編集対象外） |

### 出力の見方

表の **`Code` 列** が実質的なコード行数の目安です。`Total` 行の `Code` が全体規模になります。
言語別・ディレクトリ別の内訳も同じ出力に含まれます。

フォルダだけ絞りたい場合の例:

```bash
tokei src inc tests --exclude node_modules --exclude vendor --exclude dist
```

JSON で保存したい場合:

```bash
tokei --exclude node_modules --exclude vendor --exclude dist --exclude .vite --exclude sample-html -o json
```

> 行数は総合テスト件数と 1:1 にはなりません。あくまで規模把握・重点領域の判断用です。

## 実施前の確認

単体テストと結合テストが通っている状態で、総合テストを実施します。

```bash
composer test:unit
composer test:integration
pnpm test
```
