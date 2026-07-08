/**
 * NEWS 一覧のカテゴリー / タグ絞り込み（クライアントサイド）。
 *
 * `.news-filter` のチップと `.news-card[data-terms]` を組み合わせて AND 条件で絞り込む。
 * 各カードの `data-terms` は `"category:slug post_tag:slug ..."` 形式。
 */

export type NewsFilterState = {
  category: string;
  tag: string;
};

const WILDCARD = '*';

export function newsCardMatchesFilter(terms: string[], state: NewsFilterState): boolean {
  const categoryOk = state.category === WILDCARD || terms.includes(state.category);
  const tagOk = state.tag === WILDCARD || terms.includes(state.tag);
  return categoryOk && tagOk;
}

export function initNewsFilter(): void {
  const filterBar = document.querySelector<HTMLElement>('.news-filter');
  if (!filterBar) return;

  const categoryChips = Array.from(
    filterBar.querySelectorAll<HTMLButtonElement>('.news-filter-chip[data-filter-category]')
  );
  const tagChips = Array.from(
    filterBar.querySelectorAll<HTMLButtonElement>('.news-filter-chip[data-filter-tag]')
  );
  const cards = Array.from(
    document.querySelectorAll<HTMLElement>('.news-card[data-terms]')
  );
  if (cards.length === 0) return;
  if (categoryChips.length === 0 && tagChips.length === 0) return;

  const emptyMessage = document.querySelector<HTMLElement>('[data-news-empty]');

  let state: NewsFilterState = {
    category: WILDCARD,
    tag: WILDCARD,
  };

  const setChipGroupActive = (
    chips: HTMLButtonElement[],
    attr: 'data-filter-category' | 'data-filter-tag',
    value: string
  ): void => {
    chips.forEach((chip) => {
      const chipValue = chip.getAttribute(attr) ?? WILDCARD;
      const isActive = chipValue === value;
      chip.classList.toggle('active', isActive);
      chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
  };

  const apply = (): void => {
    let visibleCount = 0;

    cards.forEach((card) => {
      const terms = (card.dataset.terms ?? '').split(' ').filter(Boolean);
      const show = newsCardMatchesFilter(terms, state);

      card.classList.toggle('is-filtered-out', !show);
      if (show) {
        card.classList.add('in-view');
        visibleCount += 1;
      }
    });

    if (emptyMessage) {
      emptyMessage.hidden = visibleCount > 0;
    }

    setChipGroupActive(categoryChips, 'data-filter-category', state.category);
    setChipGroupActive(tagChips, 'data-filter-tag', state.tag);
  };

  categoryChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      state = {
        ...state,
        category: chip.dataset.filterCategory ?? WILDCARD,
      };
      apply();
    });
  });

  tagChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      state = {
        ...state,
        tag: chip.dataset.filterTag ?? WILDCARD,
      };
      apply();
    });
  });

  apply();
}
