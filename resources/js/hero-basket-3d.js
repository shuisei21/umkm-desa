import * as THREE from 'three';

/**
 * Procedural Heritage Editorial 3D Hero Object — Keranjang Anyaman Bambu.
 * Targets: zero OrbitControls, pixelRatio <= 2, warm key + fill + lightweight env,
 * IntersectionObserver pause/resume, full GPU resource disposal on unmount.
 *
 * Catatan: jika nanti Anda menyediakan file .glb terkompres Draco (<= 500 KB)
 * dari Meshy, cukup ganti createWovenBasket() dengan GLTFLoader + DRACOLoader.
 */

function createWeaveTextures() {
    const size = 256;
    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const cctx = colorCanvas.getContext('2d');

    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bctx = bumpCanvas.getContext('2d');

    // Warm bamboo base
    cctx.fillStyle = '#B98C4B';
    cctx.fillRect(0, 0, size, size);
    bctx.fillStyle = '#606060';
    bctx.fillRect(0, 0, size, size);

    const step = 16;
    for (let y = 0; y < size; y += step) {
        for (let x = 0; x < size; x += step) {
            const alt = ((x / step) + (y / step)) % 2 === 0;
            // Subtle warm honey vs toasted bamboo alternation
            cctx.fillStyle = alt ? '#CCA05E' : '#A6783A';
            cctx.fillRect(x + 1, y + 1, step - 2, step - 2);

            // Highlight fiber streak
            cctx.fillStyle = alt ? 'rgba(245,238,223,0.18)' : 'rgba(61,43,31,0.16)';
            if (alt) {
                cctx.fillRect(x + 1, y + 4, step - 2, 3);
            } else {
                cctx.fillRect(x + 4, y + 1, 3, step - 2);
            }

            // Gap shadow for weave depth
            cctx.strokeStyle = 'rgba(42,28,16,0.38)';
            cctx.lineWidth = 1;
            cctx.strokeRect(x + 0.5, y + 0.5, step - 1, step - 1);

            // Bump map height
            bctx.fillStyle = alt ? '#E0E0E0' : '#A8A8A8';
            bctx.fillRect(x + 2, y + 2, step - 4, step - 4);
            bctx.strokeStyle = '#202020';
            bctx.lineWidth = 2;
            bctx.strokeRect(x + 0.5, y + 0.5, step - 1, step - 1);
        }
    }

    const colorMap = new THREE.CanvasTexture(colorCanvas);
    colorMap.colorSpace = THREE.SRGBColorSpace;
    colorMap.wrapS = THREE.RepeatWrapping;
    colorMap.wrapT = THREE.RepeatWrapping;
    colorMap.repeat.set(4, 2);

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    bumpMap.wrapS = THREE.RepeatWrapping;
    bumpMap.wrapT = THREE.RepeatWrapping;
    bumpMap.repeat.set(4, 2);

    return { colorMap, bumpMap };
}

function createWarmEnvironment(renderer) {
    const pmrem = new THREE.PMREMGenerator(renderer);
    pmrem.compileEquirectangularShader();

    const envScene = new THREE.Scene();
    envScene.background = new THREE.Color('#13281C');

    // Warm overhead softbox (kunyit/krem) + subtle green bounce
    const topGeo = new THREE.SphereGeometry(6, 16, 12);
    const topMat = new THREE.MeshBasicMaterial({ color: '#FBF0D9' });
    const topLight = new THREE.Mesh(topGeo, topMat);
    topLight.position.set(8, 12, 6);
    envScene.add(topLight);

    const sideGeo = new THREE.SphereGeometry(4, 16, 12);
    const sideMat = new THREE.MeshBasicMaterial({ color: '#D9A441' });
    const sideLight = new THREE.Mesh(sideGeo, sideMat);
    sideLight.position.set(-10, 4, 8);
    envScene.add(sideLight);

    const bounceGeo = new THREE.SphereGeometry(7, 16, 12);
    const bounceMat = new THREE.MeshBasicMaterial({ color: '#2F5D3A' });
    const bounce = new THREE.Mesh(bounceGeo, bounceMat);
    bounce.position.set(0, -10, -4);
    envScene.add(bounce);

    const envTarget = pmrem.fromScene(envScene, 0.04);

    topGeo.dispose();
    topMat.dispose();
    sideGeo.dispose();
    sideMat.dispose();
    bounceGeo.dispose();
    bounceMat.dispose();
    pmrem.dispose();

    return envTarget;
}

function createWovenBasket(disposables) {
    const group = new THREE.Group();
    const { colorMap, bumpMap } = createWeaveTextures();
    disposables.textures.push(colorMap, bumpMap);

    const basketMat = new THREE.MeshStandardMaterial({
        map: colorMap,
        bumpMap,
        bumpScale: 0.045,
        roughness: 0.78,
        metalness: 0.04,
        side: THREE.DoubleSide,
    });
    const rattanMat = new THREE.MeshStandardMaterial({
        color: '#6E4A26',
        roughness: 0.65,
        metalness: 0.06,
    });
    const clothMat = new THREE.MeshStandardMaterial({
        color: '#F5EEDF',
        roughness: 0.92,
        metalness: 0.0,
    });
    const ribbonMat = new THREE.MeshStandardMaterial({
        color: '#D9A441',
        roughness: 0.48,
        metalness: 0.12,
    });
    const leafAccentMat = new THREE.MeshStandardMaterial({
        color: '#2F5D3A',
        roughness: 0.72,
        metalness: 0.04,
    });

    disposables.materials.push(basketMat, rattanMat, clothMat, ribbonMat, leafAccentMat);

    // Flared woven basket wall + base via LatheGeometry
    const points = [
        new THREE.Vector2(0.0, -0.78),
        new THREE.Vector2(0.76, -0.78),
        new THREE.Vector2(0.86, -0.72),
        new THREE.Vector2(1.06, -0.18),
        new THREE.Vector2(1.18, 0.36),
        new THREE.Vector2(1.12, 0.38),
        new THREE.Vector2(1.0, -0.16),
        new THREE.Vector2(0.8, -0.68),
        new THREE.Vector2(0.0, -0.68),
    ];
    const bodyGeo = new THREE.LatheGeometry(points, 48);
    disposables.geometries.push(bodyGeo);
    const body = new THREE.Mesh(bodyGeo, basketMat);
    group.add(body);

    // Thick rolled rim
    const rimGeo = new THREE.TorusGeometry(1.16, 0.075, 16, 56);
    disposables.geometries.push(rimGeo);
    const rim = new THREE.Mesh(rimGeo, rattanMat);
    rim.rotation.x = Math.PI / 2;
    rim.position.y = 0.37;
    group.add(rim);

    // Decorative woven rattan ribs
    [
        { r: 1.07, y: -0.15, t: 0.032 },
        { r: 0.86, y: -0.68, t: 0.042 },
    ].forEach(({ r, y, t }) => {
        const bandGeo = new THREE.TorusGeometry(r, t, 10, 48);
        disposables.geometries.push(bandGeo);
        const band = new THREE.Mesh(bandGeo, rattanMat);
        band.rotation.x = Math.PI / 2;
        band.position.y = y;
        group.add(band);
    });

    // Arched bamboo handle
    const handleCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(-1.14, 0.34, 0),
        new THREE.Vector3(-1.08, 1.24, 0),
        new THREE.Vector3(0, 1.66, 0),
        new THREE.Vector3(1.08, 1.24, 0),
        new THREE.Vector3(1.14, 0.34, 0),
    ]);
    const handleGeo = new THREE.TubeGeometry(handleCurve, 44, 0.068, 14, false);
    disposables.geometries.push(handleGeo);
    const handle = new THREE.Mesh(handleGeo, rattanMat);
    group.add(handle);

    // Handle lashing wraps
    [-1.12, 1.12].forEach((x) => {
        const wrapGeo = new THREE.TorusGeometry(0.11, 0.025, 10, 20);
        disposables.geometries.push(wrapGeo);
        const wrap = new THREE.Mesh(wrapGeo, ribbonMat);
        wrap.position.set(x, 0.42, 0);
        wrap.rotation.y = Math.PI / 2;
        group.add(wrap);
    });

    // Soft folded krem-kertas linen cloth inside basket
    const clothGeo = new THREE.SphereGeometry(0.92, 24, 16, 0, Math.PI * 2, 0, Math.PI * 0.56);
    disposables.geometries.push(clothGeo);
    const cloth = new THREE.Mesh(clothGeo, clothMat);
    cloth.scale.set(1.04, 0.48, 0.96);
    cloth.position.y = 0.06;
    group.add(cloth);

    // Subtle decorative parcels inside (terracotta-warm jar / wrapped village goods)
    const jarGeo = new THREE.CylinderGeometry(0.32, 0.35, 0.72, 28);
    const lidGeo = new THREE.CylinderGeometry(0.34, 0.34, 0.12, 28);
    disposables.geometries.push(jarGeo, lidGeo);
    const jar = new THREE.Mesh(jarGeo, ribbonMat);
    jar.position.set(-0.28, 0.38, -0.08);
    jar.rotation.z = 0.12;
    group.add(jar);
    const lid = new THREE.Mesh(lidGeo, rattanMat);
    lid.position.set(-0.32, 0.75, -0.08);
    lid.rotation.z = 0.12;
    group.add(lid);

    const wrapGeo = new THREE.BoxGeometry(0.56, 0.46, 0.52);
    disposables.geometries.push(wrapGeo);
    const parcel = new THREE.Mesh(wrapGeo, leafAccentMat);
    parcel.position.set(0.32, 0.3, 0.14);
    parcel.rotation.set(0.08, 0.42, -0.1);
    group.add(parcel);

    // Tiny kunyit ribbon knot on the front rim
    const bowGeo = new THREE.TorusGeometry(0.11, 0.026, 8, 20);
    disposables.geometries.push(bowGeo);
    const bowLeft = new THREE.Mesh(bowGeo, ribbonMat);
    bowLeft.position.set(-0.08, 0.37, 1.24);
    bowLeft.rotation.set(0.3, 0.25, -0.5);
    group.add(bowLeft);
    const bowRight = new THREE.Mesh(bowGeo, ribbonMat);
    bowRight.position.set(0.08, 0.37, 1.24);
    bowRight.rotation.set(0.3, -0.25, 0.5);
    group.add(bowRight);

    group.scale.setScalar(0.92);
    group.rotation.x = 0.18;
    group.position.y = -0.14;
    return group;
}

export function mountHeroBasket3D(container) {
    if (!container) return () => {};

    // Check WebGL availability cleanly
    const testCanvas = document.createElement('canvas');
    const hasWebGL = !!(
        window.WebGLRenderingContext &&
        (testCanvas.getContext('webgl2') || testCanvas.getContext('webgl'))
    );
    if (!hasWebGL) return () => {};

    const width = container.clientWidth || 400;
    const height = container.clientHeight || 500;

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true,
        powerPreference: 'default',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height, false);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.domElement.className = 'w-full h-full block';
    renderer.domElement.setAttribute('aria-hidden', 'true');

    // Clear any stale canvas before mounting to guarantee a single WebGL context
    container.replaceChildren();
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const envTarget = createWarmEnvironment(renderer);
    scene.environment = envTarget.texture;
    scene.environmentIntensity = 0.72;

    const camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 30);
    camera.position.set(0, 0.8, 5.95);
    camera.lookAt(0, 0.25, 0);

    // One warm key light + one soft fill light
    const keyLight = new THREE.DirectionalLight('#FFF0D1', 2.25);
    keyLight.position.set(3.5, 5.2, 4.2);
    scene.add(keyLight);

    const fillLight = new THREE.HemisphereLight('#F5EEDF', '#1B3324', 1.15);
    scene.add(fillLight);

    const disposables = { geometries: [], materials: [], textures: [] };
    const basket = createWovenBasket(disposables);
    scene.add(basket);

    // Subtle cursor follow (no OrbitControls)
    let pointerX = 0;
    let pointerY = 0;
    let smoothX = 0;
    let smoothY = 0;
    let isVisible = true;
    let disposed = false;

    const onPointerMove = (e) => {
        const rect = container.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const nx = (e.clientX - rect.left) / rect.width - 0.5;
        const ny = (e.clientY - rect.top) / rect.height - 0.5;
        pointerX = Math.max(-0.5, Math.min(0.5, nx));
        pointerY = Math.max(-0.5, Math.min(0.5, ny));
    };
    const onPointerLeave = () => {
        pointerX = 0;
        pointerY = 0;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    container.addEventListener('pointerleave', onPointerLeave, { passive: true });

    const onResize = () => {
        if (disposed) return;
        const w = container.clientWidth || 400;
        const h = container.clientHeight || 500;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    };
    const resizeObserver = new ResizeObserver(onResize);
    resizeObserver.observe(container);

    const timer = new THREE.Timer();
    timer.connect(document);

    let firstFrame = true;
    const animate = () => {
        if (disposed || !isVisible) return;
        timer.update();
        const delta = Math.min(timer.getDelta(), 0.05);

        smoothX += (pointerX - smoothX) * Math.min(1, delta * 4.5);
        smoothY += (pointerY - smoothY) * Math.min(1, delta * 4.5);

        basket.rotation.y += delta * 0.22;
        basket.rotation.x = 0.18 + smoothY * 0.18;
        basket.rotation.z = -smoothX * 0.12;

        renderer.render(scene, camera);

        if (firstFrame) {
            firstFrame = false;
            container.dataset.ready = '1';
            container.classList.remove('opacity-0');
            container.classList.add('opacity-100');
            const poster = container.parentElement?.querySelector('[data-hero-poster]');
            if (poster) {
                poster.classList.add('opacity-0');
            }
        }
    };

    const startLoop = () => {
        renderer.setAnimationLoop(animate);
    };
    const stopLoop = () => {
        renderer.setAnimationLoop(null);
    };

    // Render only while visible in viewport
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
        { threshold: 0.05 }
    );
    intersectionObserver.observe(container);

    startLoop();

    return () => {
        disposed = true;
        stopLoop();
        intersectionObserver.disconnect();
        resizeObserver.disconnect();
        window.removeEventListener('pointermove', onPointerMove);
        container.removeEventListener('pointerleave', onPointerLeave);
        timer.dispose?.();

        disposables.geometries.forEach((g) => g.dispose());
        disposables.materials.forEach((m) => m.dispose());
        disposables.textures.forEach((t) => t.dispose());
        envTarget.dispose();
        renderer.dispose();
        if (renderer.domElement.parentNode === container) {
            container.removeChild(renderer.domElement);
        }
    };
}
