import * as THREE from 'three';

/**
 * Subtle Heritage Editorial 3D Hero Background — Garis Kontur Sawah Terasering & Kabut Emas.
 * - Dim & atmospheric behind hero text (preserves AA+ text legibility)
 * - Reduced particle count on mobile (36 vs 110 desktop)
 * - pixelRatio capped at 1.5
 * - IntersectionObserver pauses rendering when hero leaves viewport
 * - Full GPU disposal on unmount
 */

function createMistTexture() {
    const size = 64;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    grad.addColorStop(0, 'rgba(245, 224, 165, 0.95)');
    grad.addColorStop(0.45, 'rgba(217, 164, 65, 0.42)');
    grad.addColorStop(1, 'rgba(217, 164, 65, 0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    return texture;
}

export function mountHeroTerraceBg(container) {
    if (!container) return () => {};

    const testCanvas = document.createElement('canvas');
    const hasWebGL = !!(
        window.WebGLRenderingContext &&
        (testCanvas.getContext('webgl2') || testCanvas.getContext('webgl'))
    );
    if (!hasWebGL) return () => {};

    const isMobile = window.innerWidth < 768;
    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || 560;

    const renderer = new THREE.WebGLRenderer({
        antialias: !isMobile,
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
    const camera = new THREE.PerspectiveCamera(42, width / height, 0.1, 40);
    camera.position.set(0, 2.6, 8.2);
    camera.lookAt(0, -0.35, 0);

    const root = new THREE.Group();
    scene.add(root);

    const disposables = { geometries: [], materials: [], textures: [] };

    // 1. Garis kontur sawah terasering (layered gentle flowing ridges)
    const lineCount = isMobile ? 10 : 15;
    const segments = isMobile ? 56 : 84;
    const spanX = 16;
    const contourLines = [];

    for (let i = 0; i < lineCount; i++) {
        const t = i / (lineCount - 1);
        const z = -6.5 + t * 9.5;
        const baseY = -1.75 + Math.sin(t * Math.PI) * 0.95 - (1 - t) * 0.45;
        const positions = new Float32Array((segments + 1) * 3);

        for (let s = 0; s <= segments; s++) {
            const u = s / segments;
            const x = (u - 0.5) * spanX;
            const idx = s * 3;
            positions[idx] = x;
            positions[idx + 1] = baseY;
            positions[idx + 2] = z;
        }

        const geo = new THREE.BufferGeometry();
        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        disposables.geometries.push(geo);

        // Blend subtle forest-emerald contours with occasional whisper-thin warm gold crest
        const isGoldAccent = i % 4 === 2;
        const mat = new THREE.LineBasicMaterial({
            color: isGoldAccent ? '#D9A441' : '#3C6E49',
            transparent: true,
            opacity: isGoldAccent ? (0.14 + t * 0.12) : (0.18 + t * 0.18),
            depthWrite: false,
        });
        disposables.materials.push(mat);

        const line = new THREE.Line(geo, mat);
        root.add(line);
        contourLines.push({
            geo,
            baseY,
            z,
            phase: i * 0.52,
            amp: 0.24 + (i % 3) * 0.12,
        });
    }

    // 2. Partikel emas tipis seperti kabut pagi
    const particleCount = isMobile ? 36 : 110;
    const pPositions = new Float32Array(particleCount * 3);
    const pMeta = [];

    for (let i = 0; i < particleCount; i++) {
        const x = (Math.random() - 0.5) * 14.5;
        const y = -1.4 + Math.random() * 5.2;
        const z = -4.5 + Math.random() * 6.5;
        pPositions[i * 3] = x;
        pPositions[i * 3 + 1] = y;
        pPositions[i * 3 + 2] = z;
        pMeta.push({
            baseX: x,
            speedY: 0.08 + Math.random() * 0.12,
            swayPhase: Math.random() * Math.PI * 2,
            swayAmp: 0.08 + Math.random() * 0.16,
        });
    }

    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    disposables.geometries.push(particleGeo);

    const mistTex = createMistTexture();
    disposables.textures.push(mistTex);

    const particleMat = new THREE.PointsMaterial({
        map: mistTex,
        size: isMobile ? 0.16 : 0.19,
        transparent: true,
        opacity: isMobile ? 0.34 : 0.42,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
    disposables.materials.push(particleMat);

    const particles = new THREE.Points(particleGeo, particleMat);
    root.add(particles);

    // Subtle pointer drift on desktop only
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
            smoothX += (pointerX - smoothX) * Math.min(1, delta * 3.0);
            smoothY += (pointerY - smoothY) * Math.min(1, delta * 3.0);
            root.rotation.y = smoothX * 0.08;
            root.rotation.x = smoothY * 0.04;
        }

        // Update gentle undulating rice terrace contour curves
        contourLines.forEach(({ geo, baseY, phase, amp }) => {
            const attr = geo.getAttribute('position');
            const arr = attr.array;
            for (let s = 0; s <= segments; s++) {
                const idx = s * 3;
                const x = arr[idx];
                arr[idx + 1] =
                    baseY +
                    Math.sin(x * 0.34 + phase + elapsed * 0.42) * amp +
                    Math.cos(x * 0.16 - elapsed * 0.24 + phase * 0.5) * (amp * 0.55);
            }
            attr.needsUpdate = true;
        });

        // Update drifting golden morning mist particles
        const pAttr = particleGeo.getAttribute('position');
        const pArr = pAttr.array;
        for (let i = 0; i < particleCount; i++) {
            const meta = pMeta[i];
            const idx = i * 3;
            pArr[idx] = meta.baseX + Math.sin(elapsed * 0.35 + meta.swayPhase) * meta.swayAmp;
            pArr[idx + 1] += meta.speedY * delta;
            if (pArr[idx + 1] > 3.8) {
                pArr[idx + 1] = -1.4;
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
