import { describe, expect, it } from 'vitest';

import { initNewsFilter, newsCardMatchesFilter } from '../../../src/news-filter';

const setupNewsFilterDom = (): void => {
  document.body.innerHTML = `
    <div class="news-filter">
      <div class="news-filter-row">
        <button class="news-filter-chip active" data-filter-category="*" aria-pressed="true">すべて</button>
        <button class="news-filter-chip" data-filter-category="category:salon" aria-pressed="false">Salon</button>
        <button class="news-filter-chip" data-filter-category="category:missing" aria-pressed="false">Missing</button>
        <button class="news-filter-chip" data-filter-category="category:style" aria-pressed="false">Style</button>
      </div>
      <div class="news-filter-row">
        <button class="news-filter-chip active" data-filter-tag="*" aria-pressed="true">すべて</button>
        <button class="news-filter-chip" data-filter-tag="post_tag:campaign" aria-pressed="false">Campaign</button>
      </div>
    </div>
    <div data-news-grid>
      <button class="news-card" data-terms="category:salon post_tag:campaign"></button>
      <button class="news-card" data-terms="category:style"></button>
      <button class="news-card" data-terms=""></button>
    </div>
    <p data-news-empty hidden>該当なし</p>
  `;
};

describe('newsCardMatchesFilter', () => {
  it('matches when both category and tag filters are wildcard', () => {
    expect(
      newsCardMatchesFilter(['category:salon', 'post_tag:campaign'], {
        category: '*',
        tag: '*',
      })
    ).toBe(true);
  });

  it('requires both category and tag when both are selected', () => {
    expect(
      newsCardMatchesFilter(['category:salon', 'post_tag:campaign'], {
        category: 'category:salon',
        tag: 'post_tag:campaign',
      })
    ).toBe(true);
    expect(
      newsCardMatchesFilter(['category:salon'], {
        category: 'category:salon',
        tag: 'post_tag:campaign',
      })
    ).toBe(false);
  });
});

describe('initNewsFilter', () => {
  it('filters news cards by category token', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter-category="category:salon"]')
      ?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('.news-card'));
    expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
    expect(cards[0].classList.contains('in-view')).toBe(true);
    expect(cards[1].classList.contains('is-filtered-out')).toBe(true);
    expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(true);
  });

  it('filters news cards by category and tag together', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter-category="category:salon"]')
      ?.click();
    document
      .querySelector<HTMLButtonElement>('[data-filter-tag="post_tag:campaign"]')
      ?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('.news-card'));
    expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
    expect(cards[1].classList.contains('is-filtered-out')).toBe(true);
    expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
  });

  it('shows all cards when wildcard chips are active', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter-category="category:salon"]')
      ?.click();
    document.querySelector<HTMLButtonElement>('[data-filter-category="*"]')?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('.news-card'));
    expect(cards.every((card) => !card.classList.contains('is-filtered-out'))).toBe(true);
    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(true);
  });

  it('shows empty message when no card matches', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter-category="category:missing"]')
      ?.click();

    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(false);
  });
});
