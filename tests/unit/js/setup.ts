import { afterEach } from 'vitest';

if (!window.requestAnimationFrame) {
  window.requestAnimationFrame = (callback: FrameRequestCallback): number =>
    window.setTimeout(() => callback(performance.now()), 0);
}

if (!window.cancelAnimationFrame) {
  window.cancelAnimationFrame = (handle: number): void => {
    window.clearTimeout(handle);
  };
}

if (!window.CSS) {
  Object.defineProperty(window, 'CSS', {
    value: {},
    configurable: true,
  });
}

if (!window.CSS.escape) {
  window.CSS.escape = (value: string): string =>
    value.replace(/[^a-zA-Z0-9_-]/g, (char) => `\\${char}`);
}

afterEach(() => {
  document.body.innerHTML = '';
  document.body.style.overflow = '';
});
