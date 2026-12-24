import * as THREE from 'three';

/**
 * Heritage Editorial 3D Hero Background — Garis Kontur Sawah Terasering & Kabut Emas.
 * Reads all colors directly from CSS custom properties (--aksen, --redup, --teks)
 * so the canvas stays 100% synced to the central palette without hardcoded hex values.
 */

function readCssToken(name, fallback) {
    const val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return val || fallback;
}

function hexToRgba(hex, alpha) {
    const clean = hex.replace('#', '');
    const full = clean.length === 3 ? clean.split('').map((c) => c + c).join('') : clean;
    const num = parseInt(full, 16);
    if (Number.isNaN(num)) return `rgba(216, 194, 138, ${alpha})`;
    const r = (num >> 16) & 255;
    const g = (num >> 8) & 255;
    const b = num & 255;
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

function createMistTexture(aksenHex, teksHex) {
    const size = 64;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    grad.addColorStop(0, hexToRgba(teksHex, 1));
    grad.addColorStop(0.35, hexToRgba(aksenHex, 0.78));
    grad.addColorStop(0.7, hexToRgba(aksenHex, 0.24));
    grad.addColorStop(1, hexToRgba(aksenHex, 0));
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    return texture;
}

function buildRibbonGeometry(segments, spanX, baseY, z, halfWidth) {
    const vertexCount = (segments + 1) * 2;
    const positions = new Float32Array(vertexCount * 3);
    const indices = new Uint16Array(segments * 6);

    for (let s = 0; s <= segments; s++) {
        const u = s / segments;
        const x = (u - 0.5) * spanX;
        const topIdx = s * 6;
        const botIdx = topIdx + 3;

        positions[topIdx] = x;
        positions[topIdx + 1] = baseY + halfWidth;
        positions[topIdx + 2] = z;

        positions[botIdx] = x;
        positions[botIdx + 1] = baseY - halfWidth;
        positions[botIdx + 2] = z;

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

export function mountHeroTerraceBg(container) {
    if (!container) return () => {};

    const testCanvas = document.createElement('canvas');
    const hasWebGL = !!(
        window.WebGLRenderingContext &&
        (testCanvas.getContext('webgl2') || testCanvas.getContext('webgl'))
    );
    if (!hasWebGL) return () => {};

    const tokenAksen = readCssToken('--emas', '#D9A441');
    const tokenRedup = readCssToken('--kontur-hijau', '#6EA875');
    const tokenTeks = readCssToken('--teks-terang', '#F5EEDF');

    const isMobile = window.innerWidth < 768;
    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || 560;

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true,
        powerPreference: 'low-power',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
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

    const disposables = { geometries: [], materials: [], textures: [] };

    // 15 garis kontur desktop / 12 HP di setengah bawah hero, warna dari --aksen dan --redup
    const lineCount = isMobile ? 12 : 15;
    const segments = isMobile ? 56 : 84;
    const spanX = 18;
    const contourRibbons = [];

    for (let i = 0; i < lineCount; i++) {
        const t = i / (lineCount - 1);
        const z = -5.2 + t * 7.8;
        const baseY = -0.55 - t * 1.55 + Math.sin(t * Math.PI) * 0.28;
        const halfWidth = isMobile ? (0.015 + t * 0.008) : (0.014 + t * 0.01);

        const geo = buildRibbonGeometry(segments, spanX, baseY, z, halfWidth);
        disposables.geometries.push(geo);

        const isGold = i % 3 === 1;
        const mat = new THREE.MeshBasicMaterial({
            color: new THREE.Color(isGold ? tokenAksen : tokenRedup),
            transparent: true,
            opacity: isGold ? (0.37 + t * 0.13) : (0.35 + t * 0.12),
            side: THREE.DoubleSide,
            depthWrite: false,
        });
        disposables.materials.push(mat);

        const mesh = new THREE.Mesh(geo, mat);
        root.add(mesh);

        contourRibbons.push({
            geo,
            baseY,
            halfWidth,
            phase: i * 0.58,
            amp: 0.34 + (i % 3) * 0.11,
            speed: 0.92 + (i % 4) * 0.11,
            slope: (t - 0.5) * 0.045,
        });
    }

    // Partikel kabut pagi warna --aksen
    const particleCount = isMobile ? 42 : 120;
    const pPositions = new Float32Array(particleCount * 3);
    const pMeta = [];

    for (let i = 0; i < particleCount; i++) {
        const x = (Math.random() - 0.5) * 15.5;
        const y = -2.4 + Math.random() * 5.6;
        const z = -4.2 + Math.random() * 6.2;
        pPositions[i * 3] = x;
        pPositions[i * 3 + 1] = y;
        pPositions[i * 3 + 2] = z;
        pMeta.push({
            baseX: x,
            speedY: 0.24 + Math.random() * 0.26,
            swayPhase: Math.random() * Math.PI * 2,
            swayAmp: 0.14 + Math.random() * 0.22,
        });
    }

    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    disposables.geometries.push(particleGeo);

    const mistTex = createMistTexture(tokenAksen, tokenTeks);
    disposables.textures.push(mistTex);

    const particleMat = new THREE.PointsMaterial({
        map: mistTex,
        size: isMobile ? 0.26 : 0.34,
        transparent: true,
        opacity: isMobile ? 0.62 : 0.78,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
    disposables.materials.push(particleMat);

    const particles = new THREE.Points(particleGeo, particleMat);
    root.add(particles);

    let pointerX = 0;
    let pointerY = 0;
    let smoothX = 0;
    let smoothY = 0;
    let isVisible = true;
    let disposed = false;

    const heroEl = container.closest('section') || container;
    const onPointerMove = (e) => {
        if (isMobile) return;
        const rect = heroEl.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        pointerX = Math.max(-0.5, Math.min(0.5, (e.clientX - rect.left) / rect.width - 0.5));
        pointerY = Math.max(-0.5, Math.min(0.5, (e.clientY - rect.top) / rect.height - 0.5));
    };
    const onPointerLeave = () => {
        pointerX = 0;
        pointerY = 0;
    };

    if (!isMobile) {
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
    };
    const resizeObserver = new ResizeObserver(onResize);
    resizeObserver.observe(container);

    const timer = new THREE.Timer();
    timer.connect(document);

    let elapsed = 0;
    let firstFrame = true;

    const animate = () => {
        if (disposed || !isVisible) return;
        timer.update();
        const delta = Math.min(timer.getDelta(), 0.05);
        elapsed += delta;

        if (!isMobile) {
            smoothX += (pointerX - smoothX) * Math.min(1, delta * 3.2);
            smoothY += (pointerY - smoothY) * Math.min(1, delta * 3.2);
            root.rotation.y = smoothX * 0.09;
            root.rotation.x = smoothY * 0.045;
        }

        contourRibbons.forEach(({ geo, baseY, halfWidth, phase, amp, speed, slope }) => {
            const attr = geo.getAttribute('position');
            const arr = attr.array;
            for (let s = 0; s <= segments; s++) {
                const topIdx = s * 6;
                const botIdx = topIdx + 3;
                const x = arr[topIdx];
                const waveY =
                    baseY +
                    x * slope +
                    Math.sin(x * 0.36 + phase + elapsed * speed) * amp +
                    Math.cos(x * 0.21 - elapsed * (speed * 0.62) + phase * 0.7) * (amp * 0.52);

                arr[topIdx + 1] = waveY + halfWidth;
                arr[botIdx + 1] = waveY - halfWidth;
            }
            attr.needsUpdate = true;
        });

        const pAttr = particleGeo.getAttribute('position');
        const pArr = pAttr.array;
        for (let i = 0; i < particleCount; i++) {
            const meta = pMeta[i];
            const idx = i * 3;
            pArr[idx] = meta.baseX + Math.sin(elapsed * 0.7 + meta.swayPhase) * meta.swayAmp;
            pArr[idx + 1] += meta.speedY * delta;
            if (pArr[idx + 1] > 3.4) {
                pArr[idx + 1] = -2.4;
            }
        }
        pAttr.needsUpdate = true;

        renderer.render(scene, camera);

        if (firstFrame) {
            firstFrame = false;
            container.dataset.ready = '1';
            container.classList.remove('opacity-0');
            container.classList.add('opacity-100');
        }
    };

    const startLoop = () => renderer.setAnimationLoop(animate);
    const stopLoop = () => renderer.setAnimationLoop(null);

    const intersectionObserver = new IntersectionObserver(
        (entries) => {
            const visible = entries.some((entry) => entry.isIntersecting);
            isVisible = visible;
            if (visible && !disposed) {
                startLoop();
            } else {
                stopLoop();
            }
        },
        { threshold: 0.02 }
    );
    intersectionObserver.observe(container);

    startLoop();

    return () => {
        disposed = true;
        stopLoop();
        intersectionObserver.disconnect();
        resizeObserver.disconnect();
        if (!isMobile) {
            heroEl.removeEventListener('pointermove', onPointerMove);
            heroEl.removeEventListener('pointerleave', onPointerLeave);
        }
        timer.dispose?.();
        disposables.geometries.forEach((g) => g.dispose());
        disposables.materials.forEach((m) => m.dispose());
        disposables.textures.forEach((t) => t.dispose());
        renderer.dispose();
        if (renderer.domElement.parentNode === container) {
            container.removeChild(renderer.domElement);
        }
    };
}
