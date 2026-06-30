/**
 * NEWS 一覧のカテゴリー / タグ絞り込み（クライアントサイド）。
 *
 * `.news-filter [data-filter]` のチップで `.news-card[data-terms]` を絞り込む。
 * `data-filter="*"` は全件表示。各カードの `data-terms` は
 * `"category:slug post_tag:slug ..."` 形式のスペース区切りトークン。
 */
export function initNewsFilter(): void {
  const filterBar = document.querySelector<HTMLElement>('.news-filter');
  if (!filterBar) return;

  const chips = Array.from(
    filterBar.querySelectorAll<HTMLButtonElement>('.news-filter-chip[data-filter]')
  );
  const cards = Array.from(
    document.querySelectorAll<HTMLElement>('.news-card[data-terms]')
  );
  if (chips.length === 0 || cards.length === 0) return;

  const emptyMessage = document.querySelector<HTMLElement>('[data-news-empty]');

  const apply = (filter: string): void => {
    let visibleCount = 0;
    cards.forEach((card) => {
      const terms = (card.dataset.terms ?? '').split(' ').filter(Boolean);
      const show = filter === '*' || terms.includes(filter);
      card.classList.toggle('is-filtered-out', !show);
      if (show) {
        // 一覧再表示時にフェードが効いていない要素を即時表示する。
        card.classList.add('in-view');
        visibleCount += 1;
      }
    });
    if (emptyMessage) {
      emptyMessage.hidden = visibleCount > 0;
    }
  };

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      const filter = chip.dataset.filter ?? '*';
      chips.forEach((other) => {
        const isActive = other === chip;
        other.classList.toggle('active', isActive);
        other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });
      apply(filter);
    });
  });
}
