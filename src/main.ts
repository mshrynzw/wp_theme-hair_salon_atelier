import './styles/theme.css';

import { initHeader } from './header';
import { initMobileMenu } from './mobile-menu';
import { initFadeUp } from './fade-up';
import { initGalleryModal } from './gallery-modal';
import { initNewsDetailModal } from './news-detail-modal';
import { initNewsFilter } from './news-filter';
import { initGalleryFilter } from './gallery-filter';
import { initReserveModal } from './reserve-modal';
import { initMenuTabs } from './menu-tabs';
import { initAccordion } from './accordion';
import { initEscapeKey } from './escape-key';

const ready = (cb: () => void): void => {
  if (document.readyState !== 'loading') {
    cb();
    return;
  }
  document.addEventListener('DOMContentLoaded', cb, { once: true });
};

ready(() => {
  void import('./water-background')
    .then(({ initWaterBackground, resolveWaterThemeColors }) => {
      try {
        const themeColors = resolveWaterThemeColors();
        initWaterBackground({
          waterColor: themeColors.water,
          seabedColor: themeColors.seabed,
        });
      } catch (error) {
        console.warn('[atelier] water background failed to init', error);
      }
    })
    .catch((error: unknown) => {
      console.warn('[atelier] water background failed to load', error);
    });
  initHeader();
  initMobileMenu();
  initFadeUp();
  initGalleryModal();
  initNewsDetailModal();
  initNewsFilter();
  initGalleryFilter();
  initReserveModal();
  initMenuTabs();
  initAccordion();
  initEscapeKey();
});
