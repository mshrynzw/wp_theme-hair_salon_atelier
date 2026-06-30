/**
 * メニュー画面のタブ切り替え。
 * `.menu-tab[data-menu-tab="<id>"]` と `.menu-panel#panel-<id>` を対応付ける。
 */
export function initMenuTabs(): void {
  const tabs = document.querySelectorAll<HTMLButtonElement>('.menu-tab[data-menu-tab]');
  if (tabs.length === 0) return;

  const panels = document.querySelectorAll<HTMLElement>('.menu-panel');

  const activate = (key: string): void => {
    tabs.forEach((tab) => {
      const isActive = tab.dataset.menuTab === key;
      tab.classList.toggle('active', isActive);
      tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
    panels.forEach((panel) => {
      panel.classList.toggle('active', panel.id === `panel-${key}`);
    });
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const key = tab.dataset.menuTab;
      if (!key) return;
      activate(key);
    });
  });
}
