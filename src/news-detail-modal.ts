/**
 * NEWS 詳細モーダル。
 *
 * NEWS カード (`.news-card[data-news-id]`) と、テンプレ内に隠し配置した
 * `script[type="application/json"][data-news-detail="<id>"]` を組み合わせて表示する。
 * JSON 形は { tag, tags?, title, date, imageSrc, imageAlt, imageObjectPosition?, html }。
 */

type NewsDetail = {
  tag: string;
  tags?: string[];
  title: string;
  date: string;
  imageSrc: string;
  imageAlt: string;
  imageObjectPosition?: string;
  html: string;
};

export function renderNewsDetailTags(container: HTMLElement, tags: string[] | undefined): void {
  container.replaceChildren();

  if (!tags?.length) {
    container.hidden = true;
    return;
  }

  container.hidden = false;
  tags.forEach((name, index) => {
    if (index > 0) {
      container.appendChild(document.createTextNode(' '));
    }
    const item = document.createElement('span');
    item.className = 'news-detail-modal-tag-item';
    item.textContent = `#${name}`;
    container.appendChild(item);
  });
}

function loadDetail(id: string): NewsDetail | null {
  const tpl = document.querySelector<HTMLScriptElement>(
    `script[type="application/json"][data-news-detail="${CSS.escape(id)}"]`
  );
  if (!tpl?.textContent) return null;

  try {
    const parsed = JSON.parse(tpl.textContent) as NewsDetail;
    if (!parsed || typeof parsed.title !== 'string') return null;
    return parsed;
  } catch {
    return null;
  }
}

export function initNewsDetailModal(): void {
  const overlay = document.getElementById('news-detail-modal-overlay');
  if (!overlay) return;

  const tagEl = document.getElementById('news-detail-modal-tag');
  const tagsEl = document.getElementById('news-detail-modal-tags');
  const dateEl = document.getElementById('news-detail-modal-date');
  const titleEl = document.getElementById('news-detail-modal-title');
  const articleEl = document.getElementById('news-detail-modal-article');
  const imgEl = document.getElementById('news-detail-modal-img') as HTMLImageElement | null;

  if (!tagEl || !tagsEl || !dateEl || !titleEl || !articleEl || !imgEl) return;

  let lastFocus: HTMLElement | null = null;

  const open = (id: string): void => {
    const data = loadDetail(id);
    if (!data) return;

    lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;

    tagEl.textContent = data.tag;
    renderNewsDetailTags(tagsEl, data.tags);
    dateEl.textContent = data.date;
    titleEl.textContent = data.title;
    articleEl.innerHTML = data.html;
    articleEl.scrollTop = 0;

    imgEl.src = data.imageSrc;
    imgEl.alt = data.imageAlt;
    imgEl.style.objectPosition = data.imageObjectPosition ?? 'center center';

    overlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
      requestAnimationFrame(() => overlay.classList.add('active'));
    });

    window.setTimeout(() => {
      overlay.querySelector<HTMLButtonElement>('.news-detail-modal-close')?.focus();
    }, 60);
  };

  const close = (): void => {
    if (!overlay.classList.contains('visible')) return;
    overlay.classList.remove('active');
    window.setTimeout(() => {
      overlay.classList.remove('visible');
      document.body.style.overflow = '';
      imgEl.removeAttribute('src');
      imgEl.alt = '';
      imgEl.style.objectPosition = '';
      articleEl.innerHTML = '';
      renderNewsDetailTags(tagsEl, undefined);
      lastFocus?.focus();
      lastFocus = null;
    }, 300);
  };

  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const card = target.closest<HTMLElement>('.news-card[data-news-id]');
    if (card?.dataset.newsId) {
      event.preventDefault();
      open(card.dataset.newsId);
      return;
    }

    if (target.closest('[data-news-close]')) {
      event.preventDefault();
      close();
      return;
    }

    if (target === overlay) {
      close();
    }
  });

  document.addEventListener('atelier:close-overlays', close);
}
