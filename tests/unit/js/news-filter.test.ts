import { describe, expect, it } from 'vitest';

import { initNewsFilter } from '../../../src/news-filter';

const setupNewsFilterDom = (): void => {
  document.body.innerHTML = `
    <div class="news-filter">
      <button class="news-filter-chip active" data-filter="*" aria-pressed="true">すべて</button>
      <button class="news-filter-chip" data-filter="category:salon" aria-pressed="false">Salon</button>
      <button class="news-filter-chip" data-filter="post_tag:campaign" aria-pressed="false">Campaign</button>
      <button class="news-filter-chip" data-filter="category:missing" aria-pressed="false">Missing</button>
    </div>
    <div data-news-grid>
      <button class="news-card" data-terms="category:salon post_tag:campaign"></button>
      <button class="news-card" data-terms="category:style"></button>
      <button class="news-card" data-terms=""></button>
    </div>
    <p data-news-empty hidden>該当なし</p>
  `;
};

describe('initNewsFilter', () => {
  it('filters news cards by category token', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter="category:salon"]')
      ?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('.news-card'));
    expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
    expect(cards[0].classList.contains('in-view')).toBe(true);
    expect(cards[1].classList.contains('is-filtered-out')).toBe(true);
    expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(true);
  });

  it('shows all cards when wildcard chip is clicked', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter="category:salon"]')
      ?.click();
    document.querySelector<HTMLButtonElement>('[data-filter="*"]')?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('.news-card'));
    expect(cards.every((card) => !card.classList.contains('is-filtered-out'))).toBe(true);
    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(true);
  });

  it('shows empty message when no card matches', () => {
    setupNewsFilterDom();
    initNewsFilter();

    document
      .querySelector<HTMLButtonElement>('[data-filter="category:missing"]')
      ?.click();

    expect(document.querySelector<HTMLElement>('[data-news-empty]')?.hidden).toBe(false);
  });
});
