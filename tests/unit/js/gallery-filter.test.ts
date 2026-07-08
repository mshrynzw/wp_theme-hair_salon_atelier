import { describe, expect, it, vi, beforeEach, afterEach } from 'vitest';

import { initGalleryFilter } from '../../../src/gallery-filter';

const setupGalleryFilterDom = (initial?: { stylist?: string; tag?: string }): void => {
  const stylist = initial?.stylist ?? '*';
  const tag = initial?.tag ?? '*';

  document.body.innerHTML = `
    <div
      class="gallery-filter"
      data-initial-stylist="${stylist}"
      data-initial-tag="${tag}"
    >
      <button class="gallery-filter-chip active" data-filter-stylist="*" aria-pressed="true">すべて</button>
      <button class="gallery-filter-chip" data-filter-stylist="3" aria-pressed="false">Rin</button>
      <button class="gallery-filter-chip" data-filter-stylist="5" aria-pressed="false">You</button>
      <button class="gallery-filter-chip active" data-filter-tag="*" aria-pressed="true">すべて</button>
      <button class="gallery-filter-chip" data-filter-tag="highlight" aria-pressed="false">Highlight</button>
      <button class="gallery-filter-chip" data-filter-tag="%e3%83%9c%e3%83%96" aria-pressed="false">ボブ</button>
    </div>
    <p data-gallery-filter-summary hidden></p>
    <div data-gallery-grid>
      <button class="gallery-item" data-gallery-item data-filter-stylist="3" data-filter-tags="highlight %e3%83%9c%e3%83%96"></button>
      <button class="gallery-item" data-gallery-item data-filter-stylist="3" data-filter-tags="%e3%83%9c%e3%83%96"></button>
      <button class="gallery-item" data-gallery-item data-filter-stylist="5" data-filter-tags="highlight"></button>
    </div>
    <p data-gallery-empty hidden>該当なし</p>
  `;
};

describe('initGalleryFilter', () => {
	beforeEach(() => {
		window.history.replaceState(null, '', '/gallery/');
	});

	afterEach(() => {
		vi.restoreAllMocks();
	});

	it('filters gallery cards by stylist and tag with AND logic', () => {
		setupGalleryFilterDom();
		initGalleryFilter();

		document.querySelector<HTMLButtonElement>('.gallery-filter [data-filter-stylist="3"]')?.click();
		document.querySelector<HTMLButtonElement>('.gallery-filter [data-filter-tag="highlight"]')?.click();

		const cards = Array.from(document.querySelectorAll<HTMLElement>('.gallery-item'));
		expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
		expect(cards[1].classList.contains('is-filtered-out')).toBe(true);
		expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
		expect(document.querySelector<HTMLElement>('[data-gallery-empty]')?.hidden).toBe(true);
		expect(document.querySelector<HTMLElement>('[data-gallery-filter-summary]')?.textContent).toBe(
			'Rin × Highlight'
		);
	});

	it('reads initial filter from URL query', () => {
		window.history.replaceState(null, '', '/gallery/?stylist=3&filter_tag=%e3%83%9c%e3%83%96');
		setupGalleryFilterDom();
		initGalleryFilter();

		const cards = Array.from(document.querySelectorAll<HTMLElement>('.gallery-item'));
		expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
		expect(cards[1].classList.contains('is-filtered-out')).toBe(false);
		expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
	});

	it('shows empty message when no card matches', () => {
		setupGalleryFilterDom();
		initGalleryFilter();

		document.querySelector<HTMLButtonElement>('.gallery-filter [data-filter-stylist="5"]')?.click();
		document.querySelector<HTMLButtonElement>('.gallery-filter [data-filter-tag="%e3%83%9c%e3%83%96"]')?.click();

		const cards = Array.from(document.querySelectorAll<HTMLElement>('.gallery-item'));
		expect(cards.every((card) => card.classList.contains('is-filtered-out'))).toBe(true);
		expect(document.querySelector<HTMLElement>('[data-gallery-empty]')?.hidden).toBe(false);
	});

	it('reads legacy gallery_tag query from URL', () => {
		window.history.replaceState(null, '', '/gallery/?stylist=3&gallery_tag=ボブ');
		setupGalleryFilterDom();
		initGalleryFilter();

		const cards = Array.from(document.querySelectorAll<HTMLElement>('.gallery-item'));
		expect(cards[0].classList.contains('is-filtered-out')).toBe(false);
		expect(cards[1].classList.contains('is-filtered-out')).toBe(false);
		expect(cards[2].classList.contains('is-filtered-out')).toBe(true);
	});

	it('resolves Japanese tag label from filter_tag URL', () => {
		window.history.replaceState(null, '', '/gallery/?stylist=3&filter_tag=ボブ');
		setupGalleryFilterDom();
		initGalleryFilter();

		expect(
			document
				.querySelector<HTMLButtonElement>('.gallery-filter [data-filter-tag="%e3%83%9c%e3%83%96"]')
				?.classList.contains('active')
		).toBe(true);
	});

	it('shows empty message for unmatched filter tag from URL', () => {
		window.history.replaceState(null, '', '/gallery/?stylist=5&filter_tag=ショート');
		setupGalleryFilterDom();
		initGalleryFilter();

		const cards = Array.from(document.querySelectorAll<HTMLElement>('.gallery-item'));
		expect(cards.every((card) => card.classList.contains('is-filtered-out'))).toBe(true);
		expect(document.querySelector<HTMLElement>('[data-gallery-empty]')?.hidden).toBe(false);
	});
});
