import * as THREE from 'three';

/**
 * Heritage Editorial 3D Hero Background — Garis Kontur Sawah Terasering & Kabut Emas.
 * GPU-driven GLSL ShaderMaterial: nol loop vertex CPU dan nol buffer upload per frame (60fps stabil).
 * Seluruh warna dibaca langsung dari CSS custom properties (--emas, --kontur-hijau, --teks-terang).
 */

function readCssToken(name, fallback) {
    const val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return val || fallback;
}

function supportsWebGL() {
    try {
        const canvas = document.createElement('canvas');
        const gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
        if (!gl) return false;
        gl.getExtension('WEBGL_lose_context')?.loseContext();
        return true;
    } catch {
        return false;
    }
}

/**
 * Satu BufferGeometry template dipakai bersama seluruh garis kontur.
 * position.x = posisi horizontal, position.y = +1 (tepi atas) / -1 (tepi bawah).
 */
function buildSharedRibbonGeometry(segments, spanX) {
    const vertexCount = (segments + 1) * 2;
    const positions = new Float32Array(vertexCount * 3);
    const indices = new Uint16Array(segments * 6);

    for (let s = 0; s <= segments; s++) {
        const u = s / segments;
        const x = (u - 0.5) * spanX;
        const topIdx = s * 6;
        const botIdx = topIdx + 3;

        positions[topIdx] = x;
        positions[topIdx + 1] = 1.0;
        positions[topIdx + 2] = 0.0;

        positions[botIdx] = x;
        positions[botIdx + 1] = -1.0;
        positions[botIdx + 2] = 0.0;

        if (s < segments) {
            const a = s * 2;
            const b = a + 1;
            const c = a + 2;
            const d = a + 3;
            const i = s * 6;
            indices[i] = a;
            indices[i + 1] = b;
            indices[i + 2] = c;
            indices[i + 3] = c;
            indices[i + 4] = b;
            indices[i + 5] = d;
        }
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geo.setIndex(new THREE.BufferAttribute(indices, 1));
    return geo;
}

const RIBBON_VERTEX_SHADER = /* glsl */ `
uniform float uTime;
uniform float uBaseY;
uniform float uZ;
uniform float uHalfWidth;
uniform float uPhase;
uniform float uAmp;
uniform float uSpeed;
uniform float uSlope;
varying float vEdgeFade;

void main() {
    float x = position.x;
    float side = position.y;
    float waveY = uBaseY
        + x * uSlope
        + sin(x * 0.36 + uPhase + uTime * uSpeed) * uAmp
        + cos(x * 0.21 - uTime * (uSpeed * 0.62) + uPhase * 0.7) * (uAmp * 0.52);

    vec3 displaced = vec3(x, waveY + side * uHalfWidth, uZ);
    vEdgeFade = 1.0 - smoothstep(6.2, 9.0, abs(x));
    gl_Position = projectionMatrix * modelViewMatrix * vec4(displaced, 1.0);
}
`;

const RIBBON_FRAGMENT_SHADER = /* glsl */ `
uniform vec3 uColor;
uniform float uOpacity;
varying float vEdgeFade;

void main() {
    gl_FragColor = vec4(uColor, uOpacity * vEdgeFade);
}
`;

const PARTICLE_VERTEX_SHADER = /* glsl */ `
uniform float uTime;
uniform float uPointSize;
attribute vec4 aMeta;
varying float vAlpha;

void main() {
    float speedY = aMeta.x;
    float swayPhase = aMeta.y;
    float swayAmp = aMeta.z;
    float sizeScale = aMeta.w;

    float spanY = 5.8;
    float y = -2.4 + mod((position.y + 2.4) + uTime * speedY, spanY);
    float x = position.x + sin(uTime * 0.65 + swayPhase) * swayAmp;

    float normY = (y + 2.4) / spanY;
    vAlpha = smoothstep(0.0, 0.14, normY) * (1.0 - smoothstep(0.82, 1.0, normY));

    vec4 mvPosition = modelViewMatrix * vec4(x, y, position.z, 1.0);
    gl_PointSize = clamp((uPointSize * sizeScale) * (8.6 / max(1.0, -mvPosition.z)), 2.0, 26.0);
    gl_Position = projectionMatrix * mvPosition;
}
`;

const PARTICLE_FRAGMENT_SHADER = /* glsl */ `
uniform vec3 uColorCore;
uniform vec3 uColorGlow;
uniform float uOpacity;
varying float vAlpha;

void main() {
    float dist = length(gl_PointCoord - vec2(0.5));
    if (dist > 0.5) discard;
    float radial = 1.0 - smoothstep(0.0, 0.5, dist);
    float soft = radial * radial;
    vec3 col = mix(uColorGlow, uColorCore, smoothstep(0.55, 0.95, radial));
    gl_FragColor = vec4(col, soft * uOpacity * vAlpha);
}
`;

export function mountHeroTerraceBg(container) {
    if (!container || !supportsWebGL()) return () => {};

    const tokenAksen = readCssToken('--emas', '#D9A441');
    const tokenRedup = readCssToken('--kontur-hijau', '#6EA875');
    const tokenTeks = readCssToken('--teks-terang', '#F5EEDF');

    const isMobile = window.innerWidth < 768;
    const finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || 560;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            antialias: !isMobile,
            alpha: true,
            powerPreference: 'low-power',
        });
    } catch {
        return () => {};
    }

    const dpr = Math.min(window.devicePixelRatio || 1, isMobile ? 1.25 : 1.5);
    renderer.setPixelRatio(dpr);
    renderer.setSize(width, height, false);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.domElement.className = 'w-full h-full block';
    renderer.domElement.setAttribute('aria-hidden', 'true');

    container.replaceChildren();
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 45);
    camera.position.set(0, 1.45, 8.6);
    camera.lookAt(0, 0.25, 0);

    const root = new THREE.Group();
    scene.add(root);

    const disposables = { geometries: [], materials: [] };
    const sharedTimeUniform = { value: 0 };

    // 1. Garis kontur sawah terasering (1 geometry dibagi untuk seluruh ribbon)
    const lineCount = isMobile ? 10 : 15;
    const segments = isMobile ? 48 : 80;
    const sharedRibbonGeo = buildSharedRibbonGeometry(segments, 18);
    disposables.geometries.push(sharedRibbonGeo);

    const colorGold = new THREE.Color(tokenAksen);
    const colorGreen = new THREE.Color(tokenRedup);

    for (let i = 0; i < lineCount; i++) {
        const t = i / (lineCount - 1);
        const z = -5.2 + t * 7.8;
        const baseY = -0.55 - t * 1.55 + Math.sin(t * Math.PI) * 0.28;
        const halfWidth = isMobile ? (0.015 + t * 0.008) : (0.014 + t * 0.01);
        const isGold = i % 3 === 1;

        const mat = new THREE.ShaderMaterial({
            uniforms: {
                uTime: sharedTimeUniform,
                uBaseY: { value: baseY },
                uZ: { value: z },
                uHalfWidth: { value: halfWidth },
                uPhase: { value: i * 0.58 },
                uAmp: { value: 0.32 + (i % 3) * 0.1 },
                uSpeed: { value: 0.78 + (i % 4) * 0.1 },
                uSlope: { value: (t - 0.5) * 0.045 },
                uColor: { value: isGold ? colorGold : colorGreen },
                uOpacity: { value: isGold ? (0.36 + t * 0.13) : (0.32 + t * 0.12) },
            },
            vertexShader: RIBBON_VERTEX_SHADER,
            fragmentShader: RIBBON_FRAGMENT_SHADER,
            transparent: true,
            depthWrite: false,
            side: THREE.DoubleSide,
        });
        disposables.materials.push(mat);

        const mesh = new THREE.Mesh(sharedRibbonGeo, mat);
        mesh.frustumCulled = false;
        root.add(mesh);
    }

    // 2. Partikel kabut emas pagi (100% GPU shader)
    const particleCount = isMobile ? 36 : 96;
    const pPositions = new Float32Array(particleCount * 3);
    const pMeta = new Float32Array(particleCount * 4);

    for (let i = 0; i < particleCount; i++) {
        pPositions[i * 3] = (Math.random() - 0.5) * 15.5;
        pPositions[i * 3 + 1] = -2.4 + Math.random() * 5.8;
        pPositions[i * 3 + 2] = -4.2 + Math.random() * 6.2;

        pMeta[i * 4] = 0.18 + Math.random() * 0.22; // speedY
        pMeta[i * 4 + 1] = Math.random() * Math.PI * 2; // swayPhase
        pMeta[i * 4 + 2] = 0.14 + Math.random() * 0.2; // swayAmp
        pMeta[i * 4 + 3] = 0.75 + Math.random() * 0.6; // sizeScale
    }

    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    particleGeo.setAttribute('aMeta', new THREE.BufferAttribute(pMeta, 4));
    disposables.geometries.push(particleGeo);

    const particleMat = new THREE.ShaderMaterial({
        uniforms: {
            uTime: sharedTimeUniform,
            uPointSize: { value: (isMobile ? 12.0 : 15.0) * dpr },
            uColorCore: { value: new THREE.Color(tokenTeks) },
            uColorGlow: { value: colorGold },
            uOpacity: { value: isMobile ? 0.55 : 0.72 },
        },
        vertexShader: PARTICLE_VERTEX_SHADER,
        fragmentShader: PARTICLE_FRAGMENT_SHADER,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
    disposables.materials.push(particleMat);

    const particles = new THREE.Points(particleGeo, particleMat);
    particles.frustumCulled = false;
    root.add(particles);

    // 3. Interaksi kursor halus (cached rect -> nol layout thrashing saat pointermove)
    let pointerX = 0;
    let pointerY = 0;
    let smoothX = 0;
    let smoothY = 0;
    let isVisible = true;
    let isContextLost = false;
    let disposed = false;

    const heroEl = container.closest('section') || container;
    let cachedRect = heroEl.getBoundingClientRect();

    const updateCachedRect = () => {
        if (!disposed) {
            cachedRect = heroEl.getBoundingClientRect();
        }
    };

    const onPointerMove = (e) => {
        if (!cachedRect.width || !cachedRect.height) return;
        pointerX = Math.max(-0.5, Math.min(0.5, (e.clientX - cachedRect.left) / cachedRect.width - 0.5));
        pointerY = Math.max(-0.5, Math.min(0.5, (e.clientY - cachedRect.top) / cachedRect.height - 0.5));
    };
    const onPointerLeave = () => {
        pointerX = 0;
        pointerY = 0;
    };

    if (!isMobile && finePointer) {
        heroEl.addEventListener('pointermove', onPointerMove, { passive: true });
        heroEl.addEventListener('pointerleave', onPointerLeave, { passive: true });
    }

    const onResize = () => {
        if (disposed) return;
        const w = container.clientWidth || window.innerWidth;
        const h = container.clientHeight || 560;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
        updateCachedRect();
    };
    const resizeObserver = new ResizeObserver(onResize);
    resizeObserver.observe(container);

    const onContextLost = (e) => {
        e.preventDefault();
        isContextLost = true;
        stopLoop();
    };
    const onContextRestored = () => {
        isContextLost = false;
        syncPlayback();
    };
    renderer.domElement.addEventListener('webglcontextlost', onContextLost);
    renderer.domElement.addEventListener('webglcontextrestored', onContextRestored);

    let lastNow = performance.now();
    let firstFrame = true;

    const animate = (now) => {
        if (disposed || !isVisible || document.hidden || isContextLost) return;

        const delta = Math.min(Math.max((now - lastNow) * 0.001, 0), 0.05);
        lastNow = now;
        sharedTimeUniform.value += delta;

        if (!isMobile && finePointer) {
            const lerp = Math.min(1, delta * 3.0);
            smoothX += (pointerX - smoothX) * lerp;
            smoothY += (pointerY - smoothY) * lerp;
            root.rotation.y = smoothX * 0.085;
            root.rotation.x = smoothY * 0.04;
        }

        renderer.render(scene, camera);

        if (firstFrame) {
            firstFrame = false;
            container.dataset.ready = '1';
            container.classList.remove('opacity-0');
            container.classList.add('opacity-100');
        }
    };

    const startLoop = () => {
        lastNow = performance.now();
        renderer.setAnimationLoop(animate);
    };
    const stopLoop = () => renderer.setAnimationLoop(null);

    const syncPlayback = () => {
        if (disposed || isContextLost || document.hidden || !isVisible) {
            stopLoop();
        } else {
            startLoop();
        }
    };

    const onVisibilityChange = () => syncPlayback();
    document.addEventListener('visibilitychange', onVisibilityChange);

    const intersectionObserver = new IntersectionObserver(
        (entries) => {
            isVisible = entries.some((entry) => entry.isIntersecting);
            syncPlayback();
        },
        { threshold: 0.02 }
    );
    intersectionObserver.observe(container);

    syncPlayback();

    return () => {
        disposed = true;
        stopLoop();
        intersectionObserver.disconnect();
        resizeObserver.disconnect();
        document.removeEventListener('visibilitychange', onVisibilityChange);
        renderer.domElement.removeEventListener('webglcontextlost', onContextLost);
        renderer.domElement.removeEventListener('webglcontextrestored', onContextRestored);
        if (!isMobile && finePointer) {
            heroEl.removeEventListener('pointermove', onPointerMove);
            heroEl.removeEventListener('pointerleave', onPointerLeave);
        }
        disposables.geometries.forEach((g) => g.dispose());
        disposables.materials.forEach((m) => m.dispose());
        renderer.dispose();
        if (renderer.domElement.parentNode === container) {
            container.removeChild(renderer.domElement);
        }
        container.classList.remove('opacity-100');
        container.classList.add('opacity-0');
        delete container.dataset.ready;
    };
}
