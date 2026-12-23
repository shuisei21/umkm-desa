import * as THREE from 'three';

/**
 * Procedural Heritage Editorial 3D Hero Object — Pemandangan Desa (Miniature Diorama).
 * Elements: sawah berundak, bukit berlapis, 3 rumah joglo beratap terakota,
 * pohon/bambu bergoyang pelan, alur sungai pagi, matahari kunyit & pita kabut.
 * Zero OrbitControls, pixelRatio <= 2, IntersectionObserver pause/resume, full GPU dispose.
 */

function createWarmEnvironment(renderer) {
    const pmrem = new THREE.PMREMGenerator(renderer);
    pmrem.compileEquirectangularShader();

    const envScene = new THREE.Scene();
    envScene.background = new THREE.Color('#13281C');

    const sunGeo = new THREE.SphereGeometry(6, 16, 12);
    const sunMat = new THREE.MeshBasicMaterial({ color: '#FCE5B0' });
    const sun = new THREE.Mesh(sunGeo, sunMat);
    sun.position.set(8, 10, -8);
    envScene.add(sun);

    const skyGeo = new THREE.SphereGeometry(6, 16, 12);
    const skyMat = new THREE.MeshBasicMaterial({ color: '#F5EEDF' });
    const sky = new THREE.Mesh(skyGeo, skyMat);
    sky.position.set(-8, 12, 8);
    envScene.add(sky);

    const groundGeo = new THREE.SphereGeometry(7, 16, 12);
    const groundMat = new THREE.MeshBasicMaterial({ color: '#2F5D3A' });
    const ground = new THREE.Mesh(groundGeo, groundMat);
    ground.position.set(0, -10, 0);
    envScene.add(ground);

    const envTarget = pmrem.fromScene(envScene, 0.04);

    sunGeo.dispose(); sunMat.dispose();
    skyGeo.dispose(); skyMat.dispose();
    groundGeo.dispose(); groundMat.dispose();
    pmrem.dispose();

    return envTarget;
}

function createJogloHouse(disposables, mats, scale = 1) {
    const house = new THREE.Group();

    // Base plinth
    const plinthGeo = new THREE.BoxGeometry(0.68, 0.08, 0.56);
    disposables.geometries.push(plinthGeo);
    const plinth = new THREE.Mesh(plinthGeo, mats.stone);
    plinth.position.y = 0.04;
    house.add(plinth);

    // Cream wall body
    const wallGeo = new THREE.BoxGeometry(0.54, 0.28, 0.42);
    disposables.geometries.push(wallGeo);
    const wall = new THREE.Mesh(wallGeo, mats.wall);
    wall.position.y = 0.22;
    house.add(wall);

    // Warm glowing front windows & timber door
    const winGeo = new THREE.PlaneGeometry(0.11, 0.11);
    const doorGeo = new THREE.PlaneGeometry(0.11, 0.19);
    disposables.geometries.push(winGeo, doorGeo);

    const door = new THREE.Mesh(doorGeo, mats.timber);
    door.position.set(0, 0.175, 0.213);
    house.add(door);

    [-0.16, 0.16].forEach((x) => {
        const win = new THREE.Mesh(winGeo, mats.windowGlow);
        win.position.set(x, 0.23, 0.213);
        house.add(win);
    });

    // Lower limasan skirt roof (terracotta)
    const lowerRoofGeo = new THREE.ConeGeometry(0.54, 0.24, 4);
    lowerRoofGeo.rotateY(Math.PI / 4);
    disposables.geometries.push(lowerRoofGeo);
    const lowerRoof = new THREE.Mesh(lowerRoofGeo, mats.roof);
    lowerRoof.scale.set(1.12, 1, 0.9);
    lowerRoof.position.y = 0.44;
    house.add(lowerRoof);

    // Upper joglo peak roof
    const upperRoofGeo = new THREE.ConeGeometry(0.32, 0.22, 4);
    upperRoofGeo.rotateY(Math.PI / 4);
    disposables.geometries.push(upperRoofGeo);
    const upperRoof = new THREE.Mesh(upperRoofGeo, mats.roofDark);
    upperRoof.scale.set(1.08, 1, 0.85);
    upperRoof.position.y = 0.59;
    house.add(upperRoof);

    house.scale.setScalar(scale);
    return house;
}

function createPalmTree(disposables, mats, height = 0.72, bend = 0.14) {
    const tree = new THREE.Group();

    const curve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(0, 0, 0),
        new THREE.Vector3(bend * 0.4, height * 0.45, 0),
        new THREE.Vector3(bend, height, 0),
    ]);
    const trunkGeo = new THREE.TubeGeometry(curve, 12, 0.032, 7, false);
    disposables.geometries.push(trunkGeo);
    const trunk = new THREE.Mesh(trunkGeo, mats.timber);
    tree.add(trunk);

    const crown = new THREE.Group();
    crown.position.set(bend, height, 0);

    const frondGeo = new THREE.ConeGeometry(0.11, 0.42, 5);
    disposables.geometries.push(frondGeo);
    const angles = [0, 1.25, 2.5, 3.75, 5.0];
    angles.forEach((a, i) => {
        const frond = new THREE.Mesh(frondGeo, i % 2 === 0 ? mats.foliageLight : mats.foliage);
        frond.rotation.z = -1.15;
        frond.rotation.y = a;
        frond.position.set(Math.cos(a) * 0.14, 0.02, -Math.sin(a) * 0.14);
        crown.add(frond);
    });

    tree.add(crown);
    return tree;
}

function createVillageScene(disposables) {
    const group = new THREE.Group();

    const mats = {
        earthBase: new THREE.MeshStandardMaterial({ color: '#3E2E22', roughness: 0.92, metalness: 0.02 }),
        terrace1: new THREE.MeshStandardMaterial({ color: '#1E4029', roughness: 0.78, metalness: 0.04 }),
        terrace2: new THREE.MeshStandardMaterial({ color: '#2F5D3A', roughness: 0.74, metalness: 0.05 }),
        terrace3: new THREE.MeshStandardMaterial({ color: '#467449', roughness: 0.72, metalness: 0.05 }),
        terrace4: new THREE.MeshStandardMaterial({ color: '#678C54', roughness: 0.76, metalness: 0.04 }),
        hillBack: new THREE.MeshStandardMaterial({ color: '#162B20', roughness: 0.88, metalness: 0.02 }),
        hillMid: new THREE.MeshStandardMaterial({ color: '#1F3B2A', roughness: 0.84, metalness: 0.03 }),
        water: new THREE.MeshStandardMaterial({ color: '#588278', roughness: 0.22, metalness: 0.18 }),
        wall: new THREE.MeshStandardMaterial({ color: '#F5EEDF', roughness: 0.86, metalness: 0.02 }),
        roof: new THREE.MeshStandardMaterial({ color: '#B5532F', roughness: 0.72, metalness: 0.06 }),
        roofDark: new THREE.MeshStandardMaterial({ color: '#943F22', roughness: 0.76, metalness: 0.06 }),
        timber: new THREE.MeshStandardMaterial({ color: '#4B3423', roughness: 0.84, metalness: 0.04 }),
        stone: new THREE.MeshStandardMaterial({ color: '#70685A', roughness: 0.9, metalness: 0.03 }),
        windowGlow: new THREE.MeshStandardMaterial({
            color: '#F2C96D',
            emissive: '#D9A441',
            emissiveIntensity: 0.95,
            roughness: 0.4,
        }),
        foliage: new THREE.MeshStandardMaterial({ color: '#254C30', roughness: 0.8, metalness: 0.02 }),
        foliageLight: new THREE.MeshStandardMaterial({ color: '#4E7D4A', roughness: 0.78, metalness: 0.02 }),
        sun: new THREE.MeshBasicMaterial({ color: '#E3B252' }),
        sunHalo: new THREE.MeshBasicMaterial({ color: '#F5EEDF', transparent: true, opacity: 0.16, depthWrite: false }),
        mist: new THREE.MeshBasicMaterial({ color: '#F5EEDF', transparent: true, opacity: 0.18, depthWrite: false }),
    };
    Object.values(mats).forEach((m) => disposables.materials.push(m));

    // 1. Floating island soil pedestal
    const baseGeo = new THREE.CylinderGeometry(1.76, 1.38, 0.36, 48);
    disposables.geometries.push(baseGeo);
    const base = new THREE.Mesh(baseGeo, mats.earthBase);
    base.position.y = -0.58;
    group.add(base);

    // 2. Sawah berundak (4 stepped curved rice terraces)
    const terraceSpecs = [
        { r: 1.78, h: 0.18, y: -0.32, z: 0.0, mat: mats.terrace1 },
        { r: 1.54, h: 0.2, y: -0.14, z: -0.16, mat: mats.terrace2 },
        { r: 1.24, h: 0.22, y: 0.05, z: -0.3, mat: mats.terrace3 },
        { r: 0.92, h: 0.2, y: 0.24, z: -0.44, mat: mats.terrace4 },
    ];
    terraceSpecs.forEach(({ r, h, y, z, mat }) => {
        const geo = new THREE.CylinderGeometry(r * 0.98, r, h, 42);
        disposables.geometries.push(geo);
        const mesh = new THREE.Mesh(geo, mat);
        mesh.position.set(0, y, z);
        group.add(mesh);
    });

    // Subtle winding stream / water channel at front
    const streamCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(-0.08, 0.35, -0.1),
        new THREE.Vector3(0.24, 0.17, 0.42),
        new THREE.Vector3(-0.18, -0.02, 0.96),
        new THREE.Vector3(0.08, -0.22, 1.48),
    ]);
    const streamGeo = new THREE.TubeGeometry(streamCurve, 32, 0.11, 8, false);
    disposables.geometries.push(streamGeo);
    const stream = new THREE.Mesh(streamGeo, mats.water);
    stream.scale.set(1, 0.26, 1);
    stream.position.y = -0.14;
    group.add(stream);

    // 3. Layered misty hills behind village
    const hillSpecs = [
        { r: 1.05, x: -0.78, y: 0.12, z: -0.92, sy: 1.05, mat: mats.hillBack },
        { r: 1.18, x: 0.56, y: 0.08, z: -0.96, sy: 1.22, mat: mats.hillBack },
        { r: 0.78, x: 0.0, y: 0.18, z: -0.82, sy: 0.85, mat: mats.hillMid },
    ];
    hillSpecs.forEach(({ r, x, y, z, sy, mat }) => {
        const geo = new THREE.SphereGeometry(r, 28, 18, 0, Math.PI * 2, 0, Math.PI * 0.52);
        disposables.geometries.push(geo);
        const mesh = new THREE.Mesh(geo, mat);
        mesh.scale.set(1.06, sy, 0.78);
        mesh.position.set(x, y, z);
        group.add(mesh);
    });

    // 4. Stylized Javanese Joglo / Limasan Cottages
    const house1 = createJogloHouse(disposables, mats, 0.92);
    house1.position.set(-0.46, 0.16, 0.18);
    house1.rotation.y = 0.34;
    group.add(house1);

    const house2 = createJogloHouse(disposables, mats, 0.74);
    house2.position.set(0.58, -0.04, 0.56);
    house2.rotation.y = -0.45;
    group.add(house2);

    const house3 = createJogloHouse(disposables, mats, 0.68);
    house3.position.set(0.18, 0.34, -0.34);
    house3.rotation.y = 0.08;
    group.add(house3);

    // 5. Swaying tropical palm / village trees
    const swayingTrees = [];
    const treePlacements = [
        { x: -1.16, y: -0.04, z: 0.36, h: 0.82, b: 0.18, p: 0.0 },
        { x: -0.92, y: 0.15, z: -0.18, h: 0.68, b: -0.12, p: 1.4 },
        { x: 1.08, y: -0.04, z: 0.22, h: 0.76, b: -0.16, p: 2.3 },
        { x: 0.92, y: 0.16, z: -0.32, h: 0.66, b: 0.14, p: 3.1 },
        { x: -0.18, y: -0.22, z: 1.02, h: 0.62, b: 0.1, p: 4.0 },
        { x: 1.24, y: -0.22, z: 0.72, h: 0.58, b: -0.12, p: 5.1 },
    ];
    treePlacements.forEach(({ x, y, z, h, b, p }) => {
        const tree = createPalmTree(disposables, mats, h, b);
        tree.position.set(x, y, z);
        group.add(tree);
        swayingTrees.push({ tree, phase: p });
    });

    // Small round foliage bushes for natural clustering
    const bushGeo = new THREE.SphereGeometry(0.16, 12, 10);
    disposables.geometries.push(bushGeo);
    [
        [-0.86, 0.02, 0.64, 1.1],
        [-0.12, 0.22, 0.34, 0.82],
        [0.42, 0.18, -0.02, 0.9],
        [0.86, -0.16, 0.92, 0.95],
        [-0.56, 0.38, -0.34, 0.85],
    ].forEach(([x, y, z, s], i) => {
        const bush = new THREE.Mesh(bushGeo, i % 2 === 0 ? mats.foliage : mats.foliageLight);
        bush.scale.set(s * 1.15, s * 0.78, s);
        bush.position.set(x, y, z);
        group.add(bush);
    });

    // 6. Warm Golden Morning Sun Disc & subtle halo behind the hills
    const sunGeo = new THREE.CircleGeometry(0.56, 36);
    const haloGeo = new THREE.RingGeometry(0.58, 0.94, 40);
    disposables.geometries.push(sunGeo, haloGeo);
    const sun = new THREE.Mesh(sunGeo, mats.sun);
    sun.position.set(-0.2, 1.38, -1.7);
    group.add(sun);

    const halo = new THREE.Mesh(haloGeo, mats.sunHalo);
    halo.position.set(-0.2, 1.38, -1.71);
    group.add(halo);

    // 7. Two subtle drifting mist clouds
    const mists = [];
    const mistGeo = new THREE.CapsuleGeometry(0.1, 0.62, 6, 12);
    mistGeo.rotateZ(Math.PI / 2);
    disposables.geometries.push(mistGeo);

    [
        { x: -0.9, y: 1.04, z: -0.85, s: 1.0, baseX: -0.9, speed: 0.22 },
        { x: 0.88, y: 1.24, z: -1.1, s: 0.86, baseX: 0.88, speed: 0.17 },
    ].forEach(({ x, y, z, s, baseX, speed }) => {
        const mist = new THREE.Mesh(mistGeo, mats.mist);
        mist.scale.set(s, s * 0.42, s * 0.52);
        mist.position.set(x, y, z);
        group.add(mist);
        mists.push({ mist, baseX, speed });
    });

    group.position.set(0, -0.18, 0);
    group.rotation.x = 0.14;
    group.scale.setScalar(0.96);

    return { group, swayingTrees, mists };
}

export function mountHeroVillage3D(container) {
    if (!container) return () => {};

    const testCanvas = document.createElement('canvas');
    const hasWebGL = !!(
        window.WebGLRenderingContext &&
        (testCanvas.getContext('webgl2') || testCanvas.getContext('webgl'))
    );
    if (!hasWebGL) return () => {};

    const width = container.clientWidth || 420;
    const height = container.clientHeight || 520;

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true,
        powerPreference: 'default',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height, false);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.domElement.className = 'w-full h-full block';
    renderer.domElement.setAttribute('aria-hidden', 'true');

    container.replaceChildren();
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const envTarget = createWarmEnvironment(renderer);
    scene.environment = envTarget.texture;
    scene.environmentIntensity = 0.72;

    const camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 30);
    camera.position.set(0, 1.48, 6.25);
    camera.lookAt(0, 0.22, 0);

    // One warm golden key light + one soft cream/forest fill light
    const keyLight = new THREE.DirectionalLight('#FFEECA', 2.35);
    keyLight.position.set(-2.8, 5.2, 4.4);
    scene.add(keyLight);

    const fillLight = new THREE.HemisphereLight('#F5EEDF', '#1B3324', 1.15);
    scene.add(fillLight);

    const disposables = { geometries: [], materials: [], textures: [] };
    const { group: village, swayingTrees, mists } = createVillageScene(disposables);
    scene.add(village);

    // Gentle cursor follow (no OrbitControls)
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
        const w = container.clientWidth || 420;
        const h = container.clientHeight || 520;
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

        smoothX += (pointerX - smoothX) * Math.min(1, delta * 4.0);
        smoothY += (pointerY - smoothY) * Math.min(1, delta * 4.0);

        // Gentle front-facing sway so the village diorama always looks composed
        village.rotation.y = Math.sin(elapsed * 0.34) * 0.22 + smoothX * 0.28;
        village.rotation.x = 0.14 + smoothY * 0.14;

        // Breeze sway on palm/village trees
        swayingTrees.forEach(({ tree, phase }) => {
            tree.rotation.z = Math.sin(elapsed * 0.95 + phase) * 0.045;
        });

        // Slow drifting mist clouds
        mists.forEach(({ mist, baseX, speed }) => {
            mist.position.x = baseX + Math.sin(elapsed * speed) * 0.26;
        });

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
