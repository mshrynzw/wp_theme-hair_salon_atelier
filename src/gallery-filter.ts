/**
 * GALLERY 一覧のスタイリスト / タグ絞り込み（クライアントサイド）。
 *
 * `.gallery-filter` のチップと `.gallery-item[data-filter-stylist]` /
 * `[data-filter-tags]` を組み合わせて AND 条件で絞り込む。
 * 初期状態は `data-initial-stylist` / `data-initial-tag` または URL クエリから読み取る。
 */

export type GalleryFilterState = {
  stylist: string;
  tag: string;
};

const WILDCARD = '*';
const TAG_QUERY_PARAM = 'filter_tag';
const LEGACY_TAG_QUERY_PARAMS = ['gallery_tag', 'tag'] as const;

function readTagFromUrl(params: URLSearchParams): string | null {
  const primary = params.get(TAG_QUERY_PARAM)?.trim();
  if (primary) {
    return primary;
  }
  for (const legacyKey of LEGACY_TAG_QUERY_PARAMS) {
    const legacy = params.get(legacyKey)?.trim();
    if (legacy) {
      return legacy;
    }
  }
  return null;
}

function decodeTokenCandidates(raw: string): string[] {
  const candidates = new Set<string>();
  const queue = [raw.trim()];

  while (queue.length > 0) {
    const current = queue.shift() ?? '';
    if (current === '' || candidates.has(current)) {
      continue;
    }
    candidates.add(current);
    try {
      const decoded = decodeURIComponent(current);
      if (decoded !== current) {
        queue.push(decoded);
      }
    } catch {
      // Keep the raw token when it is not URI-encoded.
    }
  }

  return Array.from(candidates);
}

function resolveTagToken(raw: string, chips: HTMLButtonElement[]): string {
  if (raw === WILDCARD || raw === '') {
    return WILDCARD;
  }

  const candidates = decodeTokenCandidates(raw);

  for (const chip of chips) {
    const slug = chip.getAttribute('data-filter-tag') ?? '';
    if (slug === '' || slug === WILDCARD) {
      continue;
    }

    const slugCandidates = decodeTokenCandidates(slug);
    const label = chip.textContent?.trim() ?? '';

    for (const candidate of candidates) {
      if (slugCandidates.includes(candidate)) {
        return slug;
      }
      if (label !== '' && label === candidate) {
        return slug;
      }
    }
  }

  return raw;
}

function parseUrlState(tagChips: HTMLButtonElement[]): GalleryFilterState {
  const params = new URLSearchParams(window.location.search);
  const stylist = params.get('stylist')?.trim() ?? WILDCARD;
  const rawTag = readTagFromUrl(params) ?? WILDCARD;
  const tag = rawTag === '' ? WILDCARD : resolveTagToken(rawTag, tagChips);

  return {
    stylist: stylist !== '' ? stylist : WILDCARD,
    tag,
  };
}

function readInitialState(
  filterBar: HTMLElement,
  tagChips: HTMLButtonElement[]
): GalleryFilterState {
  const fromUrl = parseUrlState(tagChips);
  const hasUrlFilter = fromUrl.stylist !== WILDCARD || fromUrl.tag !== WILDCARD;
  if (hasUrlFilter) {
    return fromUrl;
  }

  const stylist = filterBar.dataset.initialStylist?.trim() ?? WILDCARD;
  const rawTag = filterBar.dataset.initialTag?.trim() ?? WILDCARD;
  const tag = rawTag === '' || rawTag === WILDCARD ? WILDCARD : resolveTagToken(rawTag, tagChips);

  return {
    stylist: stylist !== '' ? stylist : WILDCARD,
    tag,
  };
}

function syncUrl(state: GalleryFilterState): void {
  const params = new URLSearchParams();
  if (state.stylist !== WILDCARD) {
    params.set('stylist', state.stylist);
  }
  if (state.tag !== WILDCARD) {
    params.set(TAG_QUERY_PARAM, state.tag);
  }

  const query = params.toString();
  const nextUrl = query
    ? `${window.location.pathname}?${query}`
    : window.location.pathname;
  window.history.replaceState(null, '', nextUrl);
}

function getChipLabel(
  filterBar: HTMLElement,
  kind: 'stylist' | 'tag',
  value: string
): string {
  const attr = kind === 'stylist' ? 'data-filter-stylist' : 'data-filter-tag';
  const chip = filterBar.querySelector<HTMLElement>(`[${attr}="${CSS.escape(value)}"]`);
  return chip?.textContent?.trim() ?? value;
}

export function initGalleryFilter(): void {
  const filterBar = document.querySelector<HTMLElement>('.gallery-filter');
  if (!filterBar) return;

  const stylistChips = Array.from(
    filterBar.querySelectorAll<HTMLButtonElement>('.gallery-filter-chip[data-filter-stylist]')
  );
  const tagChips = Array.from(
    filterBar.querySelectorAll<HTMLButtonElement>('.gallery-filter-chip[data-filter-tag]')
  );
  const cards = Array.from(
    document.querySelectorAll<HTMLElement>('.gallery-item[data-gallery-item]')
  );
  if (cards.length === 0) return;

  const emptyMessage = document.querySelector<HTMLElement>('[data-gallery-empty]');
  const summary = document.querySelector<HTMLElement>('[data-gallery-filter-summary]');

  let state = readInitialState(filterBar, tagChips);

  const setChipGroupActive = (
    chips: HTMLButtonElement[],
    attr: 'data-filter-stylist' | 'data-filter-tag',
    value: string
  ): void => {
    chips.forEach((chip) => {
      const chipValue = chip.getAttribute(attr) ?? WILDCARD;
      const isActive = chipValue === value;
      chip.classList.toggle('active', isActive);
      chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
  };

  const updateSummary = (): void => {
    if (!summary) return;

    const parts: string[] = [];
    if (state.stylist !== WILDCARD) {
      parts.push(getChipLabel(filterBar, 'stylist', state.stylist));
    }
    if (state.tag !== WILDCARD) {
      parts.push(getChipLabel(filterBar, 'tag', state.tag));
    }

    if (parts.length === 0) {
      summary.hidden = true;
      summary.textContent = '';
      return;
    }

    summary.hidden = false;
    summary.textContent = parts.join(' × ');
  };

  const apply = (): void => {
    let visibleCount = 0;

    cards.forEach((card) => {
      const cardStylist = card.dataset.filterStylist ?? '';
      const cardTags = (card.dataset.filterTags ?? '').split(' ').filter(Boolean);
      const stylistOk = state.stylist === WILDCARD || cardStylist === state.stylist;
      const tagOk = state.tag === WILDCARD || cardTags.includes(state.tag);
      const show = stylistOk && tagOk;

      card.classList.toggle('is-filtered-out', !show);
      if (show) {
        card.classList.add('in-view');
        visibleCount += 1;
      }
    });

    if (emptyMessage) {
      emptyMessage.hidden = visibleCount > 0;
    }

    setChipGroupActive(stylistChips, 'data-filter-stylist', state.stylist);
    setChipGroupActive(tagChips, 'data-filter-tag', state.tag);
    updateSummary();
    syncUrl(state);
  };

  stylistChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      state = {
        ...state,
        stylist: chip.dataset.filterStylist ?? WILDCARD,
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
