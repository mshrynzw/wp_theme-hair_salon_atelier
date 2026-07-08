import { describe, expect, it } from 'vitest';

import { initNewsDetailModal, renderNewsDetailTags } from '../../../src/news-detail-modal';

const setupModalDom = (detailJson: string): void => {
  document.body.innerHTML = `
    <button class="news-card" data-news-id="news-1">Open</button>
    <script type="application/json" data-news-detail="news-1">${detailJson}</script>
    <div id="news-detail-modal-overlay" role="dialog" aria-modal="true">
      <div class="news-detail-modal-card">
        <button type="button" class="news-detail-modal-close" data-news-close>Close</button>
        <img id="news-detail-modal-img" alt="" />
        <p id="news-detail-modal-tag"></p>
        <p id="news-detail-modal-tags" hidden></p>
        <p id="news-detail-modal-date"></p>
        <h2 id="news-detail-modal-title"></h2>
        <div id="news-detail-modal-article"></div>
      </div>
    </div>
  `;
};

describe('renderNewsDetailTags', () => {
  it('renders hash-prefixed tag labels', () => {
    const container = document.createElement('p');
    renderNewsDetailTags(container, ['キャンペーン', '春']);

    expect(container.hidden).toBe(false);
    expect(container.textContent).toBe('#キャンペーン #春');
    expect(container.querySelectorAll('.news-detail-modal-tag-item')).toHaveLength(2);
  });

  it('hides container when tags are empty', () => {
    const container = document.createElement('p');
    renderNewsDetailTags(container, []);

    expect(container.hidden).toBe(true);
    expect(container.textContent).toBe('');
  });
});

describe('initNewsDetailModal', () => {
  it('opens modal with parsed news detail JSON', () => {
    setupModalDom(
      JSON.stringify({
        tag: 'お知らせ',
        title: '春のキャンペーン',
        date: '2026.06.14',
        imageSrc: 'https://example.test/news.jpg',
        imageAlt: 'ニュース画像',
        imageObjectPosition: 'center 45%',
        html: '<p>本文です</p>',
      })
    );
    initNewsDetailModal();

    document.querySelector<HTMLButtonElement>('.news-card')?.click();

    const overlay = document.getElementById('news-detail-modal-overlay');
    const image = document.getElementById('news-detail-modal-img') as HTMLImageElement | null;

    expect(overlay?.classList.contains('visible')).toBe(true);
    expect(document.getElementById('news-detail-modal-tag')?.textContent).toBe('お知らせ');
    expect(document.getElementById('news-detail-modal-tags')?.hidden).toBe(true);
    expect(document.getElementById('news-detail-modal-date')?.textContent).toBe('2026.06.14');
    expect(document.getElementById('news-detail-modal-title')?.textContent).toBe('春のキャンペーン');
    expect(document.getElementById('news-detail-modal-article')?.innerHTML).toBe('<p>本文です</p>');
    expect(image?.src).toBe('https://example.test/news.jpg');
    expect(image?.alt).toBe('ニュース画像');
    expect(image?.style.objectPosition).toBe('center 45%');
    expect(document.body.style.overflow).toBe('hidden');
  });

  it('opens modal with post tags between category and date', () => {
    setupModalDom(
      JSON.stringify({
        tag: 'スタイル',
        tags: ['トレンド', '春夏'],
        title: 'トレンド特集',
        date: '2025.11.20',
        imageSrc: 'https://example.test/news.jpg',
        imageAlt: 'ニュース画像',
        html: '<p>本文です</p>',
      })
    );
    initNewsDetailModal();

    document.querySelector<HTMLButtonElement>('.news-card')?.click();

    const tagsEl = document.getElementById('news-detail-modal-tags');
    expect(document.getElementById('news-detail-modal-tag')?.textContent).toBe('スタイル');
    expect(tagsEl?.hidden).toBe(false);
    expect(tagsEl?.textContent).toBe('#トレンド #春夏');
    expect(document.getElementById('news-detail-modal-date')?.textContent).toBe('2025.11.20');
  });

  it('renders inline image html in article body', () => {
    const html =
      '<p>本文です</p><figure class="wp-block-image"><img src="https://example.test/inline.png" alt="inline" /></figure>';
    setupModalDom(
      JSON.stringify({
        tag: 'お知らせ',
        title: '画像付き記事',
        date: '2026.06.14',
        imageSrc: 'https://example.test/news.jpg',
        imageAlt: 'アイキャッチ',
        html,
      })
    );
    initNewsDetailModal();

    document.querySelector<HTMLButtonElement>('.news-card')?.click();

    const article = document.getElementById('news-detail-modal-article');
    expect(article?.querySelector('p')?.textContent).toBe('本文です');
    expect(article?.querySelector('img')?.getAttribute('src')).toBe('https://example.test/inline.png');
    expect(article?.querySelector('img')?.getAttribute('alt')).toBe('inline');
  });

  it('resets article scroll position when opening modal', () => {
    setupModalDom(
      JSON.stringify({
        tag: 'お知らせ',
        title: '長文テスト',
        date: '2026.06.14',
        imageSrc: 'https://example.test/news.jpg',
        imageAlt: 'ニュース画像',
        html: '<p>本文です</p>',
      })
    );
    initNewsDetailModal();

    const article = document.getElementById('news-detail-modal-article') as HTMLDivElement | null;
    expect(article).not.toBeNull();
    if (!article) return;

    article.scrollTop = 120;
    document.querySelector<HTMLButtonElement>('.news-card')?.click();

    expect(article.scrollTop).toBe(0);
  });

  it('does not open modal when detail JSON is invalid', () => {
    setupModalDom('{invalid json');
    initNewsDetailModal();

    document.querySelector<HTMLButtonElement>('.news-card')?.click();

    const overlay = document.getElementById('news-detail-modal-overlay');
    expect(overlay?.classList.contains('visible')).toBe(false);
    expect(document.getElementById('news-detail-modal-title')?.textContent).toBe('');
  });
});
