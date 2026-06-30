/**
 * GALLERY モーダル。
 * `.gallery-item` の data-* 属性から内容を取り出して #modal-overlay に表示する。
 *
 * 必須 data 属性:
 *   data-gallery-category, data-gallery-title, data-gallery-desc,
 *   data-gallery-staff, data-gallery-menu, data-gallery-img,
 *   data-gallery-object-position（任意）
 */
export function initGalleryModal(): void {
  const overlay = document.getElementById('modal-overlay');
  if (!overlay) return;

  const categoryEl = document.getElementById('modal-category');
  const titleEl = document.getElementById('modal-title');
  const descEl = document.getElementById('modal-desc');
  const staffEl = document.getElementById('modal-staff');
  const menuEl = document.getElementById('modal-menu');
  const imgEl = document.getElementById('modal-photo-img') as HTMLImageElement | null;

  if (!categoryEl || !titleEl || !descEl || !staffEl || !menuEl || !imgEl) {
    return;
  }

  let lastFocus: HTMLElement | null = null;

  const open = (trigger: HTMLElement): void => {
    const data = trigger.dataset;
    if (!data.galleryTitle) return;

    lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;

    categoryEl.textContent = data.galleryCategory ?? '';
    titleEl.textContent = data.galleryTitle;
    descEl.textContent = data.galleryDesc ?? '';
    staffEl.textContent = data.galleryStaff ?? '';
    menuEl.textContent = data.galleryMenu ?? '';

    if (data.galleryImg) {
      imgEl.src = data.galleryImg;
      imgEl.alt = `「${data.galleryTitle}」の作品イメージ`;
      imgEl.style.objectPosition = data.galleryObjectPosition ?? 'center 40%';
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
