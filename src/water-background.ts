import * as THREE from "three";
import GUI from "lil-gui";

import vertexShader from "./shaders/vertexShader.glsl?raw";
import fragmentShader from "./shaders/fragmentShader.glsl?raw";

const MAX_DROPS = 8;
const DROP_INACTIVE = -1e9;
export const WATER_CANVAS_ID = "water-bg";
export const WATER_GUI_QUERY = "water-gui";

/** 範囲内の一様乱数（min/max の大小は問わない） */
export function sampleInRange(
  min: number,
  max: number,
  random: () => number = Math.random,
): number {
  const lo = Math.min(min, max);
  const hi = Math.max(min, max);
  return lo + random() * Math.max(hi - lo, 1e-6);
}

export type WaterBackgroundOptions = {
  /** URL 検索文字列（テスト用）。省略時は location.search */
  search?: string;
  /** reduced-motion 判定（テスト用） */
  reducedMotion?: boolean;
  /** GUI を強制表示（テスト・デバッグ用） */
  forceGui?: boolean;
  /** 水面ティント（#rrggbb）。省略時はテーマ既定または localize */
  waterColor?: string;
  /** 海底色（#rrggbb）。省略時はテーマ既定または localize */
  seabedColor?: string;
};

export type WaterThemeColors = {
  water: string;
  seabed: string;
};

export const DEFAULT_WATER_COLOR = "#ffffff";
export const DEFAULT_SEABED_COLOR = "#ededed";

export type AtelierWaterApi = {
  setColors: (colors: Partial<WaterThemeColors>) => void;
  getColors: () => WaterThemeColors;
};

declare global {
  interface Window {
    atelierThemeColors?: Partial<WaterThemeColors>;
    __atelierWater?: AtelierWaterApi;
  }
}

/** #rgb / #rrggbb を小文字 #rrggbb に正規化。失敗時は fallback → 最終既定。 */
export function normalizeCssHexColor(
  value: string | undefined | null,
  fallback: string,
): string {
  const candidates = [value ?? "", fallback, DEFAULT_WATER_COLOR];
  for (const candidate of candidates) {
    const raw = candidate.trim();
    const short = raw.match(/^#([0-9a-fA-F]{3})$/);
    if (short) {
      const h = short[1];
      return `#${h[0]}${h[0]}${h[1]}${h[1]}${h[2]}${h[2]}`.toLowerCase();
    }
    const long = raw.match(/^#([0-9a-fA-F]{6})$/);
    if (long) {
      return `#${long[1]}`.toLowerCase();
    }
  }
  return DEFAULT_WATER_COLOR;
}

/**
 * options / window.atelierThemeColors / 既定値から水面・海底色を解決する。
 */
export function resolveWaterThemeColors(
  options: Pick<WaterBackgroundOptions, "waterColor" | "seabedColor"> = {},
  localized: Partial<WaterThemeColors> | undefined =
    typeof window !== "undefined" ? window.atelierThemeColors : undefined,
): WaterThemeColors {
  return {
    water: normalizeCssHexColor(
      options.waterColor ?? localized?.water,
      DEFAULT_WATER_COLOR,
    ),
    seabed: normalizeCssHexColor(
      options.seabedColor ?? localized?.seabed,
      DEFAULT_SEABED_COLOR,
    ),
  };
}

/**
 * `?water-gui=1` があるとき lil-gui を表示する。
 * Ctrl+Shift+G でもトグル可能（init 内で登録）。
 */
export function isWaterGuiEnabled(
  search = typeof window !== "undefined" ? window.location.search : "",
): boolean {
  const params = new URLSearchParams(
    search.startsWith("?") ? search : `?${search}`,
  );
  const raw = params.get(WATER_GUI_QUERY);
  return raw === "1" || raw === "true";
}

export function prefersReducedMotion(): boolean {
  return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

/** 既存 canvas を返すか、なければ生成して body 先頭へ挿入する。 */
export function ensureWaterCanvas(doc: Document = document): HTMLCanvasElement {
  const existing = doc.getElementById(WATER_CANVAS_ID);
  if (existing instanceof HTMLCanvasElement) {
    return existing;
  }

  const canvas = doc.createElement("canvas");
  canvas.id = WATER_CANVAS_ID;
  canvas.setAttribute("aria-hidden", "true");
  canvas.className = "water-bg-canvas";
  doc.body.prepend(canvas);
  return canvas;
}

/**
 * 全画面 WebGL 波紋背景を初期化する。
 * @returns クリーンアップ関数。初期化しなかった場合は null。
 */
export function initWaterBackground(
  options: WaterBackgroundOptions = {},
): (() => void) | null {
  if (typeof window === "undefined" || typeof document === "undefined") {
    return null;
  }

  const reducedMotion = options.reducedMotion ?? prefersReducedMotion();
  if (reducedMotion) {
    return null;
  }

  const canvas = ensureWaterCanvas();
  const search = options.search ?? window.location.search;
  let guiVisible = options.forceGui ?? isWaterGuiEnabled(search);

  const gui = new GUI({ width: 300, title: "Water Background" });
  gui.show(guiVisible);

  let renderer: THREE.WebGLRenderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: true,
      alpha: true,
    });
  } catch {
    gui.destroy();
    return null;
  }

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(
    75,
    window.innerWidth / window.innerHeight,
    0.1,
    100,
  );
  camera.position.set(0, 0, 0.5);
  scene.add(camera);

  renderer.setSize(window.innerWidth, window.innerHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setClearColor(0x000000, 0);

  const geometry = new THREE.PlaneGeometry(2, 2);

  const seabedMaterial = new THREE.MeshBasicMaterial({
    color: new THREE.Color("#ffffff"),
  });
  const seabedMesh = new THREE.Mesh(geometry, seabedMaterial);
  seabedMesh.position.z = -0.06;
  seabedMesh.renderOrder = 0;
  scene.add(seabedMesh);

  const clock = new THREE.Clock();
  const dropUvs = Array.from(
    { length: MAX_DROPS },
    () => new THREE.Vector2(0.5, 0.5),
  );
  const dropStarts = new Float32Array(MAX_DROPS);
  dropStarts.fill(DROP_INACTIVE);
  const dropWaveScales = new Float32Array(MAX_DROPS);
  dropWaveScales.fill(0.55);
  const dropLifeSpans = new Float32Array(MAX_DROPS);
  dropLifeSpans.fill(1.5);
  const rippleScaleRange = { min: 0.5, max: 1.5 };
  const rippleLifeSpanRange = { min: 1.0, max: 3.0 };
  let ringWrite = 0;

  const registerDrop = (uv: THREE.Vector2): void => {
    dropUvs[ringWrite].copy(uv);
    dropStarts[ringWrite] = clock.getElapsedTime();
    dropWaveScales[ringWrite] = sampleInRange(
      rippleScaleRange.min,
      rippleScaleRange.max,
    );
    dropLifeSpans[ringWrite] = sampleInRange(
      rippleLifeSpanRange.min,
      rippleLifeSpanRange.max,
    );
    ringWrite = (ringWrite + 1) % MAX_DROPS;
  };

  const waterMaterial = new THREE.RawShaderMaterial({
    glslVersion: THREE.GLSL3,
    vertexShader,
    fragmentShader,
    transparent: true,
    depthWrite: false,
    uniforms: {
      u_time: { value: 0 },
      u_cycle: { value: 26.2 },
      u_calmBefore: { value: 0.01 },
      u_riseBlend: { value: 0.01 },
      u_attackSec: { value: 0.01 },
      u_eventDecay: { value: 10.06 },
      u_endFade: { value: 8.15 },
      u_centerFadeDelay: { value: 2.92 },
      u_centerFadeRate: { value: 1.62 },
      u_centerFadeSoft: { value: 0.01 },
      u_centerDeadMax: { value: 0.01 },
      u_timeFadeEase: { value: 0.25 },
      u_endFadeEase: { value: 0.53 },
      u_dropUv: { value: dropUvs },
      u_dropStart: { value: dropStarts },
      u_dropWaveScale: { value: dropWaveScales },
      u_dropLifeSpan: { value: dropLifeSpans },
      u_stackBlend: { value: 0.35 },
      u_stackSquash: { value: 1.2 },
      u_background: { value: new THREE.Vector4(0.961, 0.976, 1.0, 0.25) },
      u_waveAmp: { value: 0.84 },
      u_dropImpact: { value: 12 },
      u_waveFreq: { value: 18 },
      u_waveSpeed: { value: 19.8 },
      u_waveDecay: { value: 40 },
      u_ringTighten: { value: 8 },
      u_distFadeEase: { value: 0.57 },
    },
  });

  const themeColors = resolveWaterThemeColors(options);
  const waterUi = {
    color: themeColors.water,
    opacity: 0.125,
  };
  const waterOpacityRange = { min: 0.125, max: 0.25 };
  const seabedUi = {
    color: themeColors.seabed,
  };
  const syncWaterBackground = (): void => {
    const c = new THREE.Color(waterUi.color);
    waterMaterial.uniforms.u_background.value.set(
      c.r,
      c.g,
      c.b,
      waterUi.opacity,
    );
  };
  const syncSeabedColor = (): void => {
    seabedMaterial.color.set(seabedUi.color);
  };
  waterUi.opacity = sampleInRange(waterOpacityRange.min, waterOpacityRange.max);
  syncWaterBackground();
  syncSeabedColor();

  const waterApi: AtelierWaterApi = {
    setColors: (colors) => {
      if (colors.water != null) {
        waterUi.color = normalizeCssHexColor(colors.water, waterUi.color);
        syncWaterBackground();
      }
      if (colors.seabed != null) {
        seabedUi.color = normalizeCssHexColor(colors.seabed, seabedUi.color);
        syncSeabedColor();
      }
    },
    getColors: () => ({
      water: waterUi.color,
      seabed: seabedUi.color,
    }),
  };
  window.__atelierWater = waterApi;

  let opacityTarget = waterUi.opacity;
  let nextOpacityRetargetAt = clock.getElapsedTime() + sampleInRange(1.2, 3.5);

  gui
    .addColor(waterUi, "color")
    .name("水面ティント")
    .onChange(syncWaterBackground);
  gui
    .add(waterOpacityRange, "min")
    .min(0)
    .max(1)
    .step(0.001)
    .name("水面の不透明度・最小");
  gui
    .add(waterOpacityRange, "max")
    .min(0)
    .max(1)
    .step(0.001)
    .name("水面の不透明度・最大");

  gui
    .addColor(seabedUi, "color")
    .name("海底の色")
    .onChange(syncSeabedColor);

  const waterMesh = new THREE.Mesh(geometry, waterMaterial);
  waterMesh.position.z = 0;
  waterMesh.renderOrder = 1;
  scene.add(waterMesh);

  registerDrop(new THREE.Vector2(0.5, 0.5));
  const autoDrop = {
    enabled: true,
    intervalMinSec: 0.5,
    intervalMaxSec: 1.0,
    margin: 0.2,
  };
  const sampleAutoIntervalSec = (): number => {
    const lo = Math.min(autoDrop.intervalMinSec, autoDrop.intervalMaxSec);
    const hi = Math.max(autoDrop.intervalMinSec, autoDrop.intervalMaxSec);
    return lo + Math.random() * Math.max(hi - lo, 1e-6);
  };
  const randomDropUv = (): void => {
    const m = Math.min(Math.max(autoDrop.margin, 0), 0.48);
    const span = 1 - 2 * m;
    registerDrop(
      new THREE.Vector2(m + Math.random() * span, m + Math.random() * span),
    );
  };

  const dropFolder = gui.addFolder("水滴シーケンス");
  dropFolder
    .add(waterMaterial.uniforms.u_cycle, "value")
    .min(2)
    .max(45)
    .step(0.1)
    .name("シーケンス周期・次の滴まで（秒）");
  dropFolder
    .add(rippleLifeSpanRange, "min")
    .min(0.1)
    .max(40)
    .step(0.1)
    .name("波紋が続く時間・最小（秒）");
  dropFolder
    .add(rippleLifeSpanRange, "max")
    .min(0.1)
    .max(40)
    .step(0.1)
    .name("波紋が続く時間・最大（秒）");
  dropFolder
    .add(waterMaterial.uniforms.u_calmBefore, "value")
    .min(0)
    .max(3)
    .step(0.01)
    .name("着水までの静止（秒）");
  dropFolder
    .add(waterMaterial.uniforms.u_riseBlend, "value")
    .min(0.01)
    .max(0.8)
    .step(0.01)
    .name("着水の立ち上がり（秒）");
  dropFolder
    .add(waterMaterial.uniforms.u_attackSec, "value")
    .min(0)
    .max(4)
    .step(0.02)
    .name("アタック基準（秒、0＝オフ・大きい波紋ほど長く）");
  dropFolder
    .add(waterMaterial.uniforms.u_eventDecay, "value")
    .min(0)
    .max(12)
    .step(0.01)
    .name("時間による減衰");
  dropFolder
    .add(waterMaterial.uniforms.u_endFade, "value")
    .min(0.1)
    .max(12)
    .step(0.05)
    .name("終わりのフェード（秒）");
  dropFolder
    .add(waterMaterial.uniforms.u_centerFadeDelay, "value")
    .min(0)
    .max(4)
    .step(0.02)
    .name("中心が消えるまでの遅延（秒）");
  dropFolder
    .add(waterMaterial.uniforms.u_centerFadeRate, "value")
    .min(0.05)
    .max(3)
    .step(0.01)
    .name("中心の静まりの広がり速さ");
  dropFolder
    .add(waterMaterial.uniforms.u_centerFadeSoft, "value")
    .min(0.01)
    .max(0.4)
    .step(0.005)
    .name("中心境界のぼかし");
  dropFolder
    .add(waterMaterial.uniforms.u_centerDeadMax, "value")
    .min(0.2)
    .max(1.35)
    .step(0.01)
    .name("静まりの最大半径（外の波を残す）");
  dropFolder
    .add(waterMaterial.uniforms.u_timeFadeEase, "value")
    .min(0.15)
    .max(1.5)
    .step(0.01)
    .name("時間の消え方（小→ゆっくり）");
  dropFolder
    .add(waterMaterial.uniforms.u_endFadeEase, "value")
    .min(0.15)
    .max(1.5)
    .step(0.01)
    .name("終わりの消え方（小→ゆっくり）");
  dropFolder.add({ go: randomDropUv }, "go").name("今すぐ水滴を落とす");
  dropFolder
    .add(autoDrop, "enabled")
    .name("自動で水滴（ランダム位置）")
    .onChange((on: boolean) => {
      if (on) nextAutoDueAt = clock.getElapsedTime() + sampleAutoIntervalSec();
    });
  dropFolder
    .add(autoDrop, "intervalMinSec")
    .min(0.2)
    .max(60)
    .step(0.1)
    .name("自動の間隔ランダム・最小（秒）");
  dropFolder
    .add(autoDrop, "intervalMaxSec")
    .min(0.2)
    .max(60)
    .step(0.1)
    .name("自動の間隔ランダム・最大（秒）");
  dropFolder
    .add(autoDrop, "margin", 0, 0.45, 0.01)
    .name("落とす範囲の端の余白（UV）");
  dropFolder.open();

  const waveFolder = gui.addFolder("波紋");
  waveFolder
    .add(rippleScaleRange, "min")
    .min(0.15)
    .max(4)
    .step(0.01)
    .name("波紋の大きさランダム・最小（大→細かい）");
  waveFolder
    .add(rippleScaleRange, "max")
    .min(0.15)
    .max(16)
    .step(0.01)
    .name("波紋の大きさランダム・最大（大→細かい）");
  waveFolder
    .add(waterMaterial.uniforms.u_waveAmp, "value")
    .min(0)
    .max(1)
    .step(0.01)
    .name("波の高さ");
  waveFolder
    .add(waterMaterial.uniforms.u_dropImpact, "value")
    .min(1)
    .max(20)
    .step(0.05)
    .name("水滴の初動（大→1番目の輪が小）");
  waveFolder
    .add(waterMaterial.uniforms.u_waveFreq, "value")
    .min(1)
    .max(120)
    .step(1)
    .name("周波数（輪の密度）");
  waveFolder
    .add(waterMaterial.uniforms.u_waveSpeed, "value")
    .min(0)
    .max(20)
    .step(0.1)
    .name("伝わる速さ");
  waveFolder
    .add(waterMaterial.uniforms.u_waveDecay, "value")
    .min(0)
    .max(100)
    .step(0.5)
    .name("距離減衰（大＝早く消える）");
  waveFolder
    .add(waterMaterial.uniforms.u_ringTighten, "value")
    .min(0)
    .max(12)
    .step(0.1)
    .name("輪の狭まり（外ほど細かく）");
  waveFolder
    .add(waterMaterial.uniforms.u_distFadeEase, "value")
    .min(0.15)
    .max(1.5)
    .step(0.01)
    .name("距離の消え方（小→外までゆっくり）");
  waveFolder.open();

  const overlapFolder = gui.addFolder("重なり・干渉");
  overlapFolder
    .add(waterMaterial.uniforms.u_stackBlend, "value")
    .min(0)
    .max(1)
    .step(0.01)
    .name("tanh合成ブレンド（0＝純加算・強い干渉）");
  overlapFolder
    .add(waterMaterial.uniforms.u_stackSquash, "value")
    .min(0.05)
    .max(4)
    .step(0.05)
    .name("重なり時の強さ制限（大→穏やか）");
  overlapFolder.open();

  let nextAutoDueAt = clock.getElapsedTime() + sampleAutoIntervalSec();
  let rafId = 0;

  const animate = (): void => {
    const delta = clock.getDelta();
    const elapsed = clock.elapsedTime;
    waterMaterial.uniforms.u_time.value = elapsed;

    if (elapsed >= nextOpacityRetargetAt) {
      opacityTarget = sampleInRange(
        waterOpacityRange.min,
        waterOpacityRange.max,
      );
      nextOpacityRetargetAt = elapsed + sampleInRange(1.2, 3.5);
    }
    const opacityBlend = 1 - Math.exp(-2.4 * Math.max(delta, 0));
    waterUi.opacity += (opacityTarget - waterUi.opacity) * opacityBlend;
    syncWaterBackground();

    if (autoDrop.enabled && elapsed >= nextAutoDueAt) {
      randomDropUv();
      nextAutoDueAt = elapsed + sampleAutoIntervalSec();
    }

    renderer.render(scene, camera);
    rafId = window.requestAnimationFrame(animate);
  };
  animate();

  const handleResize = (): void => {
    const width = window.innerWidth;
    const height = window.innerHeight;
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
  };

  const handleGuiToggle = (event: KeyboardEvent): void => {
    if (
      !(
        event.ctrlKey &&
        event.shiftKey &&
        (event.key === "G" || event.key === "g")
      )
    ) {
      return;
    }
    event.preventDefault();
    guiVisible = !guiVisible;
    gui.show(guiVisible);
  };

  window.addEventListener("resize", handleResize);
  window.addEventListener("keydown", handleGuiToggle);

  return () => {
    window.removeEventListener("resize", handleResize);
    window.removeEventListener("keydown", handleGuiToggle);
    window.cancelAnimationFrame(rafId);
    if (window.__atelierWater === waterApi) {
      delete window.__atelierWater;
    }
    scene.remove(waterMesh);
    scene.remove(seabedMesh);
    geometry.dispose();
    waterMaterial.dispose();
    seabedMaterial.dispose();
    renderer.dispose();
    gui.destroy();
  };
}
