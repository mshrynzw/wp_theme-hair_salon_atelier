/**
 * 予約モーダル。
 * - [data-reserve-open] でモーダルを開く
 * - [data-reserve-close] or 背景クリックで閉じる
 */
export function initReserveModal(): void {
  const overlay = document.getElementById('reserve-modal-overlay');
  if (!overlay) return;

  let lastFocus: HTMLElement | null = null;

  const open = (): void => {
    lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
    overlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
      requestAnimationFrame(() => overlay.classList.add('active'));
    });
    window.setTimeout(() => {
      overlay.querySelector<HTMLButtonElement>('.modal-close')?.focus();
    }, 60);
  };

  const close = (): void => {
    if (!overlay.classList.contains('visible')) return;
    overlay.classList.remove('active');
    window.setTimeout(() => {
      overlay.classList.remove('visible');
      document.body.style.overflow = '';
      lastFocus?.focus();
      lastFocus = null;
    }, 300);
  };

  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    if (target.closest('[data-reserve-open]')) {
      event.preventDefault();
      open();
      return;
    }
    if (target.closest('[data-reserve-close]')) {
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
