/* =====================================================
   Three.js Neural Network 3D Background
   Floating nodes + connecting lines that respond
   to mouse movement with depth & glow
   ===================================================== */
(function () {
  'use strict';

  const canvas = document.getElementById('three-canvas');
  if (!canvas) return;

  let W = window.innerWidth, H = window.innerHeight;
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setSize(W, H);
  renderer.setClearColor(0x000000, 0);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, W / H, 0.1, 1000);
  camera.position.z = 80;

  /* ── Mouse tracking ────────────────────────────── */
  const mouse = new THREE.Vector2(0, 0);
  const targetCam = new THREE.Vector2(0, 0);
  window.addEventListener('mousemove', e => {
    mouse.x = (e.clientX / W - 0.5) * 2;
    mouse.y = -(e.clientY / H - 0.5) * 2;
  });
  window.addEventListener('touchmove', e => {
    if (e.touches.length) {
      mouse.x = (e.touches[0].clientX / W - 0.5) * 2;
      mouse.y = -(e.touches[0].clientY / H - 0.5) * 2;
    }
  }, { passive: true });

  /* ── Node Data ─────────────────────────────────── */
  const NODE_COUNT = window.innerWidth < 600 ? 55 : 90;
  const SPREAD = 100;
  const CONNECT_DIST = 28;

  const positions = [];
  for (let i = 0; i < NODE_COUNT; i++) {
    positions.push({
      x: (Math.random() - 0.5) * SPREAD,
      y: (Math.random() - 0.5) * SPREAD,
      z: (Math.random() - 0.5) * 60,
      vx: (Math.random() - 0.5) * 0.04,
      vy: (Math.random() - 0.5) * 0.04,
      vz: (Math.random() - 0.5) * 0.02,
      size: Math.random() * 0.6 + 0.2,
    });
  }

  /* ── Node Spheres ──────────────────────────────── */
  const nodeGroup = new THREE.Group();
  scene.add(nodeGroup);

  const nodeGeo = new THREE.SphereGeometry(1, 8, 8);
  const nodeMats = [
    new THREE.MeshBasicMaterial({ color: 0x4f46e5, transparent: true, opacity: 0.9 }),
    new THREE.MeshBasicMaterial({ color: 0xc3c0ff, transparent: true, opacity: 0.6 }),
    new THREE.MeshBasicMaterial({ color: 0x7c6fcd, transparent: true, opacity: 0.7 }),
  ];

  const nodeMeshes = positions.map((p, i) => {
    const mat = nodeMats[i % nodeMats.length].clone();
    const mesh = new THREE.Mesh(nodeGeo, mat);
    mesh.scale.setScalar(p.size);
    mesh.position.set(p.x, p.y, p.z);
    nodeGroup.add(mesh);
    return mesh;
  });

  /* ── Line System ───────────────────────────────── */
  const MAX_LINES = NODE_COUNT * 4;
  const linePositionsArray = new Float32Array(MAX_LINES * 2 * 3);
  const lineColorsArray    = new Float32Array(MAX_LINES * 2 * 3);

  const lineGeo = new THREE.BufferGeometry();
  lineGeo.setAttribute('position', new THREE.BufferAttribute(linePositionsArray, 3));
  lineGeo.setAttribute('color',    new THREE.BufferAttribute(lineColorsArray, 3));

  const lineMat = new THREE.LineBasicMaterial({
    vertexColors: true,
    transparent: true,
    opacity: 0.55,
    blending: THREE.AdditiveBlending,
  });

  const lineSegments = new THREE.LineSegments(lineGeo, lineMat);
  scene.add(lineSegments);

  /* ── Glow Sprite (center) ──────────────────────── */
  const glowTex = (function () {
    const size = 128;
    const cvs = document.createElement('canvas');
    cvs.width = cvs.height = size;
    const ctx = cvs.getContext('2d');
    const grad = ctx.createRadialGradient(size/2, size/2, 0, size/2, size/2, size/2);
    grad.addColorStop(0,   'rgba(79,70,229,0.35)');
    grad.addColorStop(0.4, 'rgba(79,70,229,0.1)');
    grad.addColorStop(1,   'rgba(79,70,229,0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);
    return new THREE.CanvasTexture(cvs);
  })();

  const glowMat = new THREE.SpriteMaterial({
    map: glowTex, transparent: true, blending: THREE.AdditiveBlending, opacity: 0.6,
  });
  const glowSprite = new THREE.Sprite(glowMat);
  glowSprite.scale.set(160, 160, 1);
  glowSprite.position.set(0, 0, -30);
  scene.add(glowSprite);

  /* ── Ambient floating particles ────────────────── */
  const dustCount = 200;
  const dustGeo = new THREE.BufferGeometry();
  const dustPos = new Float32Array(dustCount * 3);
  const dustVel = [];
  for (let i = 0; i < dustCount; i++) {
    dustPos[i * 3]     = (Math.random() - 0.5) * 200;
    dustPos[i * 3 + 1] = (Math.random() - 0.5) * 200;
    dustPos[i * 3 + 2] = (Math.random() - 0.5) * 80;
    dustVel.push({ x: (Math.random() - 0.5) * 0.015, y: (Math.random() - 0.5) * 0.015 });
  }
  dustGeo.setAttribute('position', new THREE.BufferAttribute(dustPos, 3));
  const dustMat = new THREE.PointsMaterial({
    color: 0x6058c8, size: 0.25, transparent: true, opacity: 0.5,
    blending: THREE.AdditiveBlending,
  });
  scene.add(new THREE.Points(dustGeo, dustMat));

  /* ── Update lines each frame ───────────────────── */
  function updateLines() {
    let lineIdx = 0;
    const posAttr = lineGeo.attributes.position;
    const colAttr = lineGeo.attributes.color;

    for (let i = 0; i < NODE_COUNT && lineIdx < MAX_LINES; i++) {
      for (let j = i + 1; j < NODE_COUNT && lineIdx < MAX_LINES; j++) {
        const a = positions[i], b = positions[j];
        const dx = a.x - b.x, dy = a.y - b.y, dz = a.z - b.z;
        const dist = Math.sqrt(dx*dx + dy*dy + dz*dz);
        if (dist < CONNECT_DIST) {
          const alpha = 1 - dist / CONNECT_DIST;
          const idx = lineIdx * 6;
          posAttr.array[idx]   = a.x; posAttr.array[idx+1] = a.y; posAttr.array[idx+2] = a.z;
          posAttr.array[idx+3] = b.x; posAttr.array[idx+4] = b.y; posAttr.array[idx+5] = b.z;
          const r = 0.3 + alpha * 0.3, g = 0.27, bl = 0.9 + alpha * 0.1;
          colAttr.array[idx]   = r; colAttr.array[idx+1] = g; colAttr.array[idx+2] = bl;
          colAttr.array[idx+3] = r; colAttr.array[idx+4] = g; colAttr.array[idx+5] = bl;
          lineIdx++;
        }
      }
    }
    // Zero out unused slots
    for (let k = lineIdx; k < MAX_LINES; k++) {
      const idx = k * 6;
      for (let m = 0; m < 6; m++) { posAttr.array[idx+m] = 0; colAttr.array[idx+m] = 0; }
    }
    posAttr.needsUpdate = true;
    colAttr.needsUpdate = true;
    lineGeo.setDrawRange(0, lineIdx * 2);
  }

  /* ── Animate ───────────────────────────────────── */
  let t = 0;
  function animate() {
    requestAnimationFrame(animate);
    t += 0.008;

    // Move nodes
    for (let i = 0; i < NODE_COUNT; i++) {
      const p = positions[i];
      p.x += p.vx; p.y += p.vy; p.z += p.vz;
      if (Math.abs(p.x) > SPREAD/2) p.vx *= -1;
      if (Math.abs(p.y) > SPREAD/2) p.vy *= -1;
      if (Math.abs(p.z) > 30)       p.vz *= -1;
      nodeMeshes[i].position.set(p.x, p.y, p.z);
      nodeMeshes[i].material.opacity = 0.5 + 0.4 * Math.sin(t + i * 0.5);
    }

    // Update lines
    updateLines();

    // Dust drift
    const dp = dustGeo.attributes.position;
    for (let i = 0; i < dustCount; i++) {
      dp.array[i*3]   += dustVel[i].x;
      dp.array[i*3+1] += dustVel[i].y;
      if (Math.abs(dp.array[i*3])   > 100) dustVel[i].x *= -1;
      if (Math.abs(dp.array[i*3+1]) > 100) dustVel[i].y *= -1;
    }
    dp.needsUpdate = true;

    // Smooth camera parallax
    targetCam.x += (mouse.x * 6 - targetCam.x) * 0.04;
    targetCam.y += (mouse.y * 4 - targetCam.y) * 0.04;
    camera.position.x = targetCam.x;
    camera.position.y = targetCam.y;
    camera.lookAt(0, 0, 0);

    // Gentle scene rotation
    nodeGroup.rotation.y = Math.sin(t * 0.1) * 0.08;
    nodeGroup.rotation.x = Math.cos(t * 0.07) * 0.05;

    renderer.render(scene, camera);
  }
  animate();

  /* ── Resize ────────────────────────────────────── */
  window.addEventListener('resize', () => {
    W = window.innerWidth; H = window.innerHeight;
    camera.aspect = W / H;
    camera.updateProjectionMatrix();
    renderer.setSize(W, H);
  });
})();
