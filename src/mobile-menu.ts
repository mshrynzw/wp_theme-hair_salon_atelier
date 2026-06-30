/**
 * モバイルメニューの開閉。
 * - [data-mobile-menu-open] でハンバーガー
 * - [data-mobile-menu-close] で閉じる
 * - #mobile-menu 内のリンクをタップしても閉じる
 */
export function initMobileMenu(): void {
  const menu = document.getElementById('mobile-menu');
  if (!menu) return;

  const open = (): void => {
    menu.classList.add('visible');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
      requestAnimationFrame(() => menu.classList.add('active'));
    });
  };

  const close = (): void => {
    menu.classList.remove('active');
    window.setTimeout(() => {
      menu.classList.remove('visible');
      document.body.style.overflow = '';
    }, 300);
  };

  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    if (target.closest('[data-mobile-menu-open]')) {
      event.preventDefault();
      open();
      return;
    }
    if (target.closest('[data-mobile-menu-close]')) {
      event.preventDefault();
      close();
      return;
    }
    if (
      menu.classList.contains('visible') &&
      target.closest('#mobile-menu a:not([data-mobile-menu-close])')
    ) {
      close();
    }
  });

  document.addEventListener('atelier:close-overlays', close);
}
