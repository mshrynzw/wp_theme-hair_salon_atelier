import { describe, expect, it } from 'vitest';

import {
  DEFAULT_SEABED_COLOR,
  DEFAULT_WATER_COLOR,
  WATER_CANVAS_ID,
  ensureWaterCanvas,
  initWaterBackground,
  isWaterGuiEnabled,
  normalizeCssHexColor,
  resolveWaterThemeColors,
  sampleInRange,
} from '../../../src/water-background';

describe('isWaterGuiEnabled', () => {
  it('returns true for water-gui=1', () => {
    expect(isWaterGuiEnabled('?water-gui=1')).toBe(true);
    expect(isWaterGuiEnabled('water-gui=true')).toBe(true);
  });

  it('returns false when query is absent or other values', () => {
    expect(isWaterGuiEnabled('')).toBe(false);
    expect(isWaterGuiEnabled('?water-gui=0')).toBe(false);
    expect(isWaterGuiEnabled('?foo=1')).toBe(false);
  });
});

describe('sampleInRange', () => {
  it('returns values within 0.5–3 when sampling lifespan range', () => {
    expect(sampleInRange(0.5, 3, () => 0)).toBe(0.5);
    expect(sampleInRange(0.5, 3, () => 1)).toBe(3);
    expect(sampleInRange(0.5, 3, () => 0.5)).toBe(1.75);
  });

  it('handles reversed min/max', () => {
    expect(sampleInRange(3, 0.5, () => 0)).toBe(0.5);
    expect(sampleInRange(3, 0.5, () => 1)).toBe(3);
  });

  it('returns values within water opacity range 0.0625–0.125', () => {
    expect(sampleInRange(0.0625, 0.125, () => 0)).toBe(0.0625);
    expect(sampleInRange(0.0625, 0.125, () => 1)).toBe(0.125);
    expect(sampleInRange(0.0625, 0.125, () => 0.5)).toBeCloseTo(0.09375);
  });
});

describe('ensureWaterCanvas', () => {
  it('creates a canvas when missing', () => {
    document.body.innerHTML = '<main>content</main>';
    const canvas = ensureWaterCanvas();

    expect(canvas.id).toBe(WATER_CANVAS_ID);
    expect(canvas.getAttribute('aria-hidden')).toBe('true');
    expect(canvas.classList.contains('water-bg-canvas')).toBe(true);
    expect(document.body.firstElementChild).toBe(canvas);
  });

  it('reuses an existing canvas', () => {
    document.body.innerHTML = `<canvas id="${WATER_CANVAS_ID}" class="water-bg-canvas" aria-hidden="true"></canvas>`;
    const existing = document.getElementById(WATER_CANVAS_ID);
    const canvas = ensureWaterCanvas();

    expect(canvas).toBe(existing);
    expect(document.querySelectorAll(`#${WATER_CANVAS_ID}`).length).toBe(1);
  });
});

describe('initWaterBackground', () => {
  it('skips initialization when reduced motion is preferred', () => {
    document.body.innerHTML = '';
    const cleanup = initWaterBackground({ reducedMotion: true });

    expect(cleanup).toBeNull();
    expect(document.getElementById(WATER_CANVAS_ID)).toBeNull();
  });
});

describe('normalizeCssHexColor', () => {
  it('normalizes short and long hex', () => {
    expect(normalizeCssHexColor('#abc', DEFAULT_WATER_COLOR)).toBe('#aabbcc');
    expect(normalizeCssHexColor('#ABCDEF', DEFAULT_WATER_COLOR)).toBe('#abcdef');
  });

  it('falls back when invalid', () => {
    expect(normalizeCssHexColor('nope', DEFAULT_SEABED_COLOR)).toBe(
      DEFAULT_SEABED_COLOR,
    );
  });
});

describe('resolveWaterThemeColors', () => {
  it('prefers options over localized values', () => {
    const colors = resolveWaterThemeColors(
      { waterColor: '#112233', seabedColor: '#445566' },
      { water: '#aaaaaa', seabed: '#bbbbbb' },
    );

    expect(colors).toEqual({ water: '#112233', seabed: '#445566' });
  });

  it('uses localized values then defaults', () => {
    expect(resolveWaterThemeColors({}, { water: '#fedcba' })).toEqual({
      water: '#fedcba',
      seabed: DEFAULT_SEABED_COLOR,
    });
    expect(resolveWaterThemeColors({}, undefined)).toEqual({
      water: DEFAULT_WATER_COLOR,
      seabed: DEFAULT_SEABED_COLOR,
    });
  });
});
