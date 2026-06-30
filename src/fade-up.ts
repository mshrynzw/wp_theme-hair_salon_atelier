/**
 * .fade-up / .fade-in の要素をビューポートに入ったときに .in-view を付与する。
 * reduce-motion ユーザーには即時表示する。
 */
export function initFadeUp(): void {
  const targets = document.querySelectorAll<HTMLElement>('.fade-up, .fade-in');
  if (targets.length === 0) return;

  const prefersReducedMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
  ).matches;

  if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
    targets.forEach((el) => el.classList.add('in-view'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  targets.forEach((el) => observer.observe(el));
}
