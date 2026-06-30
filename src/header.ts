/**
 * スクロール時に #header に .scrolled クラスを付ける。
 * sample-html/index.html のヘッダー挙動の TS 版。
 */
export function initHeader(): void {
  const header = document.getElementById('header');
  if (!header) return;

  const SCROLL_THRESHOLD = 60;
  let ticking = false;

  const update = (): void => {
    if (window.scrollY > SCROLL_THRESHOLD) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
    ticking = false;
  };

  update();

  window.addEventListener(
    'scroll',
    () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(update);
    },
    { passive: true }
  );
}
