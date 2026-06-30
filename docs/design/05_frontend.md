# 05. フロントエンド設計（TypeScript / ビルド / デザイントークン）

> 出典: `src/*.ts` / `src/styles/theme.css` / `vite.config.ts` / `tsconfig.json` / `package.json`

## 5.1 ビルド構成

| 項目 | 値 |
|---|---|
| バンドラ | Vite 6（`@tailwindcss/vite`） |
| 言語 | TypeScript 5（strict、noUnusedLocals/Parameters 等を有効） |
| エントリ | `src/main.ts` |
| 出力 JS | `dist/js/theme.js`（ESM, `entryFileNames`） |
| 出力 CSS | `dist/css/app.css`（`cssCodeSplit: false`、`.css` を `app.css` に固定） |
| `emptyOutDir` | true |

- 読み込みは `inc/enqueue.php` が `dist/` の存在を確認して `wp_enqueue_*`。
- JS は `script_loader_tag` フィルタで `type="module"` を付与（footer 読込）。
- CSS は `atelier-google-fonts` に依存させ、フォント定義を先に読ませる。

## 5.2 初期化フロー（`main.ts`）

```14:33:src/main.ts
const ready = (cb: () => void): void => {
  if (document.readyState !== 'loading') { cb(); return; }
  document.addEventListener('DOMContentLoaded', cb, { once: true });
};

ready(() => {
  initHeader();
  initMobileMenu();
  initFadeUp();
  initGalleryModal();
  initNewsDetailModal();
  initNewsFilter();
  initReserveModal();
  initMenuTabs();
  initAccordion();
  initEscapeKey();
});
```

- 各 `init*` は対象 DOM が無ければ早期 return する（ページに依存せず安全に全呼び出し）。
- `import './styles/theme.css'` により CSS もバンドル対象。

## 5.3 モジュール仕様

| モジュール | 対象 DOM | 役割 | 主な状態クラス/イベント |
|---|---|---|---|
| `header.ts` | `#header` | スクロール 60px 超で `.scrolled`（rAF スロットル、passive） | `.scrolled` |
| `mobile-menu.ts` | `#mobile-menu` | 開閉。リンクタップで自動クローズ。body スクロールロック | `.visible`→`.active`（開）/ 300ms 後解除 |
| `fade-up.ts` | `.fade-up` `.fade-in` | IntersectionObserver で `.in-view` 付与（一度きり）。reduce-motion / 非対応は即時表示 | threshold 0.12, rootMargin `0 0 -40px 0` |
| `gallery-modal.ts` | `#modal-overlay` + `[data-gallery-item]` | カードの `data-*` を読みモーダル表示。Enter/Space 対応 | `.visible`/`.active`、focus 復帰 |
| `news-detail-modal.ts` | `#news-detail-modal-overlay` + `.news-card[data-news-id]` | 同 ID の JSON `script` を `JSON.parse` して表示（`html` は `innerHTML`） | 同上 |
| `news-filter.ts` | `.news-filter [data-filter]` + `.news-card[data-terms]` | クライアント絞り込み。`*` は全件 | `.is-filtered-out` / `.in-view`、空件で `[data-news-empty]` 表示 |
| `menu-tabs.ts` | `.menu-tab[data-menu-tab]` / `.menu-panel#panel-<id>` | タブ ↔ パネルの active 切替 | `.active`、`aria-selected` |
| `accordion.ts` | `.accordion-header`（委譲） | 親 `.accordion-item` に `.open` トグル | `.open` |
| `escape-key.ts` | document | Esc で `atelier:close-overlays` を dispatch | CustomEvent |

### オーバーレイ共通の閉じ方

`mobile-menu` / `gallery-modal` / `news-detail-modal` / `reserve-modal` は
`document.addEventListener('atelier:close-overlays', close)` を登録。Esc で一括クローズ。

### モーダル開閉の共通パターン（テスト観点）

1. `lastFocus` に直前のフォーカス要素を保持
2. `.visible` 付与 → body `overflow:hidden` → rAF×2 で `.active`
3. 閉じる時 `.active` 除去 → 300ms 後 `.visible` 除去・body 復帰・`lastFocus.focus()`
4. 背景（overlay 自身）クリックでクローズ

## 5.4 データ受け渡し（PHP → JS）

| 経路 | 内容 |
|---|---|
| `[data-gallery-*]`（card-gallery.php） | category / title / desc / staff / menu / img / object-position |
| `script[type=application/json][data-news-detail=news-<ID>]`（card-news.php） | `{tag,title,date,imageSrc,imageAlt,imageObjectPosition,html}` |
| `[data-terms]`（card-news.php） | `"category:slug post_tag:slug ..."`（フィルタ用） |
| `[data-menu-tab]` / `#panel-cat-<term_id>` | タブ ↔ パネル対応 |

> NEWS 詳細モーダルの `html` は PHP 側で `wp_strip_all_tags`+`esc_html`+`<p>` 済みのため、`innerHTML` 代入でも生 HTML は注入されない設計。

## 5.5 デザイントークン（`src/styles/theme.css` の `@theme`）

| 種別 | トークン | 値（抜粋） |
|---|---|---|
| 色 | `--color-salon-black` … `--color-salon-white` | `#0a0a0a`〜`#fefefe`（9 段） |
| フォント | `--font-display` | `Cormorant Garamond, Zen Old Mincho, serif` |
|  | `--font-body` | `Zen Kaku Gothic New, sans-serif` |
|  | `--font-serif-jp` | `Zen Old Mincho, serif` |
|  | `--font-garamond` | `EB Garamond, Cormorant Garamond, serif` |
| 字間 | `--tracking-widest` / `--tracking-ultra` | `0.3em` / `0.5em` |

- 既存コンポーネント用に `:root` 側でも `--color-charcoal` などのエイリアスを定義。
- `--site-header-height: 5.75rem`（固定ヘッダー分のオフセット）。
- Google Fonts は `inc/enqueue.php` で 4 書体を登録（`Cormorant Garamond` / `Zen Old Mincho` / `Zen Kaku Gothic New` / `EB Garamond`）+ preconnect。

## 5.6 フロントエンドのテスト観点

- **単体**: 各 `init*` を対象 DOM 無しで呼んでも例外が出ない（早期 return）。
- **単体**: `news-filter` のトークン一致ロジック（`*`、`category:x`、複数 terms）。
- **単体**: `news-detail-modal` の JSON パース失敗時 `null` 返却で何もしない。
- **結合**: スクロールで `.scrolled` 付与、フェードインの `.in-view` 付与。
- **結合**: 各モーダルの開閉・フォーカス復帰・body スクロールロック・背景/Esc クローズ。
- **結合**: メニュータブ切替、アコーディオン開閉、モバイルメニューのリンククローズ。
- **総合**: アクセシビリティ（`aria-*`、キーボード操作、reduce-motion）。
- **ビルド**: `pnpm run build` で `dist/css/app.css` と `dist/js/theme.js` が生成される。
