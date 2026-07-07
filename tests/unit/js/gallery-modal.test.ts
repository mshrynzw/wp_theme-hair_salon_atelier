import { describe, expect, it } from 'vitest';

import { initGalleryModal } from '../../../src/gallery-modal';

const setupModalDom = (detailJson: string): void => {
  document.body.innerHTML = `
    <button type="button" class="gallery-item" data-gallery-item data-gallery-id="gallery-1">Open</button>
    <script type="application/json" data-gallery-detail="gallery-1">${detailJson}</script>
    <div id="modal-overlay" role="dialog" aria-modal="true">
      <div class="modal-card">
        <img id="modal-photo-img" alt="" />
        <div class="modal-body atelier-modal-scroll">
          <p id="modal-category"></p>
          <h2 id="modal-title"></h2>
          <div id="modal-desc"></div>
          <p id="modal-staff"></p>
          <p id="modal-menu"></p>
        </div>
        <button type="button" class="modal-close" data-gallery-close>Close</button>
      </div>
    </div>
  `;
};

describe('initGalleryModal', () => {
  it('opens modal with parsed gallery detail JSON', () => {
    setupModalDom(
      JSON.stringify({
        category: 'カット × カラー',
        title: 'Layer & Shine',
        stylist: '森田 海',
        menu: 'レイヤーカット + グロスカラー',
        imageSrc: 'https://example.test/gallery.jpg',
        imageAlt: 'ギャラリー画像',
        imageObjectPosition: 'center 40%',
        html: '<p><strong>太字</strong>本文</p>',
      })
    );
    initGalleryModal();

    document.querySelector<HTMLButtonElement>('[data-gallery-item]')?.click();

    const overlay = document.getElementById('modal-overlay');
    const image = document.getElementById('modal-photo-img') as HTMLImageElement | null;

    expect(overlay?.classList.contains('visible')).toBe(true);
    expect(document.getElementById('modal-category')?.textContent).toBe('カット × カラー');
    expect(document.getElementById('modal-title')?.textContent).toBe('Layer & Shine');
    expect(document.getElementById('modal-desc')?.innerHTML).toBe('<p><strong>太字</strong>本文</p>');
    expect(document.getElementById('modal-staff')?.textContent).toBe('森田 海');
    expect(document.getElementById('modal-menu')?.textContent).toBe('レイヤーカット + グロスカラー');
    expect(image?.src).toBe('https://example.test/gallery.jpg');
    expect(image?.alt).toBe('ギャラリー画像');
    expect(image?.style.objectPosition).toBe('center 40%');
    expect(document.body.style.overflow).toBe('hidden');
  });

  it('renders rich html in description body', () => {
    const html =
      '<h2>見出し</h2><ul><li>項目</li></ul><blockquote><p>引用</p></blockquote><p><a href="https://example.test">リンク</a></p>';
    setupModalDom(
      JSON.stringify({
        category: 'トリートメント',
        title: 'Pure Texture',
        stylist: '中島 業',
        menu: 'システムトリートメント + カット',
        imageSrc: 'https://example.test/gallery.jpg',
        imageAlt: 'ギャラリー画像',
        html,
      })
    );
    initGalleryModal();

    document.querySelector<HTMLButtonElement>('[data-gallery-item]')?.click();

    const desc = document.getElementById('modal-desc');
    expect(desc?.querySelector('h2')?.textContent).toBe('見出し');
    expect(desc?.querySelector('li')?.textContent).toBe('項目');
    expect(desc?.querySelector('blockquote')).not.toBeNull();
    expect(desc?.querySelector('a')?.getAttribute('href')).toBe('https://example.test');
  });

  it('resets body scroll position when opening modal', () => {
    setupModalDom(
      JSON.stringify({
        category: 'カラー',
        title: 'テスト',
        stylist: '担当',
        menu: 'メニュー',
        imageSrc: 'https://example.test/gallery.jpg',
        imageAlt: 'ギャラリー画像',
        html: '<p>本文</p>',
      })
    );
    initGalleryModal();

    const body = document.querySelector<HTMLElement>('.modal-body');
    expect(body).not.toBeNull();
    if (!body) return;

    body.scrollTop = 120;
    document.querySelector<HTMLButtonElement>('[data-gallery-item]')?.click();

    expect(body.scrollTop).toBe(0);
  });

  it('does not open modal when detail JSON is invalid', () => {
    setupModalDom('{invalid json');
    initGalleryModal();

    document.querySelector<HTMLButtonElement>('[data-gallery-item]')?.click();

    const overlay = document.getElementById('modal-overlay');
    expect(overlay?.classList.contains('visible')).toBe(false);
    expect(document.getElementById('modal-title')?.textContent).toBe('');
  });
});
