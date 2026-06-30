/**
 * Escape キーで全てのオーバーレイ系を閉じるイベントを発火する。
 * 各モーダル側で `atelier:close-overlays` を listen している。
 */
export function initEscapeKey(): void {
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.dispatchEvent(new CustomEvent('atelier:close-overlays'));
  });
}
