/**
 * GALLERY モーダル。
 *
 * `.gallery-item[data-gallery-id]` と、同 ID の
 * `script[type="application/json"][data-gallery-detail="<id>"]` を組み合わせて表示する。
 * JSON 形は { category, title, stylist, menu, imageSrc, imageAlt, imageObjectPosition?, html }。
 */

type GalleryDetail = {
  category: string;
  title: string;
  stylist: string;
  menu: string;
  imageSrc: string;
  imageAlt: string;
  imageObjectPosition?: string;
  html: string;
};

function loadDetail(id: string): GalleryDetail | null {
  const tpl = document.querySelector<HTMLScriptElement>(
    `script[type="application/json"][data-gallery-detail="${CSS.escape(id)}"]`
  );
  if (!tpl?.textContent) return null;

  try {
    const parsed = JSON.parse(tpl.textContent) as GalleryDetail;
    if (!parsed || typeof parsed.title !== 'string') return null;
    return parsed;
  } catch {
    return null;
  }
}

export function initGalleryModal(): void {
  const overlay = document.getElementById('modal-overlay');
  if (!overlay) return;

  const categoryEl = document.getElementById('modal-category');
  const titleEl = document.getElementById('modal-title');
  const descEl = document.getElementById('modal-desc');
  const staffEl = document.getElementById('modal-staff');
  const menuEl = document.getElementById('modal-menu');
  const bodyEl = overlay.querySelector<HTMLElement>('.modal-body');
  const imgEl = document.getElementById('modal-photo-img') as HTMLImageElement | null;

  if (!categoryEl || !titleEl || !descEl || !staffEl || !menuEl || !imgEl || !bodyEl) {
    return;
  }

  let lastFocus: HTMLElement | null = null;

  const open = (trigger: HTMLElement): void => {
    const galleryId = trigger.dataset.galleryId;
    if (!galleryId) return;

    const data = loadDetail(galleryId);
    if (!data) return;

    lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;

    categoryEl.textContent = data.category;
    titleEl.textContent = data.title;
    descEl.innerHTML = data.html;
    staffEl.textContent = data.stylist;
    menuEl.textContent = data.menu;
    bodyEl.scrollTop = 0;

    if (data.imageSrc) {
      imgEl.src = data.imageSrc;
      imgEl.alt = data.imageAlt || `「${data.title}」の作品イメージ`;
      imgEl.style.objectPosition = data.imageObjectPosition ?? 'center 40%';
    }

    overlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
      requestAnimationFrame(() => overlay.classList.add('active'));
    });

    window.setTimeout(() => {
      const closeBtn = overlay.querySelector<HTMLButtonElement>('.modal-close');
      closeBtn?.focus();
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
      descEl.innerHTML = '';
      lastFocus?.focus();
      lastFocus = null;
    }, 300);
  };

  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const item = target.closest<HTMLElement>('[data-gallery-item]');
    if (item) {
      event.preventDefault();
      open(item);
      return;
    }

    if (target.closest('[data-gallery-close]')) {
      event.preventDefault();
      close();
      return;
    }

    if (target === overlay) {
      close();
    }
  });

  document.querySelectorAll<HTMLElement>('[data-gallery-item]').forEach((el) => {
    el.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        open(el);
      }
    });
  });

  document.addEventListener('atelier:close-overlays', close);
}
