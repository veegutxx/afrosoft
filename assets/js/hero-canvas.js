/**
 * Afrosoft Holdings — 3D Kinetic Architectural Matrix & Orbital Telemetry Canvas
 * Distinct Three.js WebGL hero backdrop inspired by interactive 3D hero canvases:
 * Renders an instanced undulating architectural voxel lattice + orthogonal orbital circuit rings
 * + slide-reactive shockwave ripples in Afrosoft's exact solid brand palette (#181b4c, #9c1c1f, #939598).
 */
(function (window) {
  'use strict';

  const AfroHeroCanvas = {
    pulse: function () {},
  };
  window.AfroHeroCanvas = AfroHeroCanvas;

  function initAfroHeroCanvas() {
    const canvas = document.getElementById('afro-hero-canvas');
    if (!canvas || !window.THREE) return;

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    const container = canvas.parentElement;
    if (!container) return;

    let renderer;
    try {
      renderer = new window.THREE.WebGLRenderer({
        canvas: canvas,
        antialias: true,
        alpha: true,
        powerPreference: 'high-performance',
      });
    } catch (e) {
      return;
    }

    const THREE = window.THREE;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(48, 1, 0.1, 600);
    camera.position.set(0, 34, 92);
    camera.lookAt(0, -4, 0);

    const rootGroup = new THREE.Group();
    scene.add(rootGroup);

    // 1. Sculpted 3D Architectural Voxel Lattice (InstancedMesh for crisp 60fps performance)
    const isMobile = window.innerWidth < 768;
    const cols = isMobile ? 22 : 34;
    const rows = isMobile ? 16 : 24;
    const spacing = 4.6;
    const totalInstances = cols * rows;

    const boxGeo = new THREE.BoxGeometry(0.95, 0.95, 0.95);
    const boxMat = new THREE.MeshBasicMaterial({
      color: 0xffffff,
      transparent: true,
      opacity: 0.72,
    });

    const matrixMesh = new THREE.InstancedMesh(boxGeo, boxMat, totalInstances);
    const colorNavyBright = new THREE.Color('#3a43a3');
    const colorCrimson = new THREE.Color('#c4272b');
    const colorSlate = new THREE.Color('#939598');
    const colorWhite = new THREE.Color('#e2e6f5');

    const gridMeta = [];
    const dummy = new THREE.Object3D();

    let idx = 0;
    for (let r = 0; r < rows; r++) {
      for (let c = 0; c < cols; c++) {
        const x = (c - (cols - 1) / 2) * spacing;
        const z = (r - (rows - 1) / 2) * spacing;
        const dist = Math.sqrt(x * x + z * z);

        gridMeta.push({ x, z, dist, phase: (c * 0.28) + (r * 0.24) });

        // Solid architectural color accent distribution
        let col = colorNavyBright;
        if ((c + r) % 13 === 0) {
          col = colorCrimson;
        } else if ((c * 3 + r) % 11 === 0) {
          col = colorWhite;
        } else if ((c + r) % 4 === 0) {
          col = colorSlate;
        }
        matrixMesh.setColorAt(idx, col);
        idx++;
      }
    }
    matrixMesh.instanceColor.needsUpdate = true;
    matrixMesh.position.y = -15;
    rootGroup.add(matrixMesh);

    // 2. Orthogonal Orbital Circuit Rings (Representing Afrosoft's continental switching & messaging rails)
    const orbitalGroup = new THREE.Group();
    orbitalGroup.position.set(isMobile ? 0 : 28, 6, -12);
    rootGroup.add(orbitalGroup);

    const ringSpecs = [
      { radius: 22, tube: 0.12, color: 0x9c1c1f, opacity: 0.55, rotX: 1.15, rotY: 0.25 },
      { radius: 31, tube: 0.1, color: 0x4b55b8, opacity: 0.42, rotX: 0.72, rotY: -0.6 },
      { radius: 39, tube: 0.08, color: 0x939598, opacity: 0.28, rotX: 1.48, rotY: 0.4 },
    ];

    const rings = ringSpecs.map((spec) => {
      const geo = new THREE.TorusGeometry(spec.radius, spec.tube, 8, 96);
      const mat = new THREE.MeshBasicMaterial({
        color: spec.color,
        transparent: true,
        opacity: spec.opacity,
      });
      const mesh = new THREE.Mesh(geo, mat);
      mesh.rotation.x = spec.rotX;
      mesh.rotation.y = spec.rotY;
      orbitalGroup.add(mesh);
      return mesh;
    });

    // Architectural wireframe cube cluster at orbital core
    const coreWireGeo = new THREE.EdgesGeometry(new THREE.BoxGeometry(14, 14, 14));
    const coreWireMat = new THREE.LineBasicMaterial({
      color: 0xffffff,
      transparent: true,
      opacity: 0.22,
    });
    const coreCube = new THREE.LineSegments(coreWireGeo, coreWireMat);
    orbitalGroup.add(coreCube);

    const innerWireGeo = new THREE.EdgesGeometry(new THREE.BoxGeometry(7.5, 7.5, 7.5));
    const innerWireMat = new THREE.LineBasicMaterial({
      color: 0x9c1c1f,
      transparent: true,
      opacity: 0.75,
    });
    const innerCube = new THREE.LineSegments(innerWireGeo, innerWireMat);
    orbitalGroup.add(innerCube);

    // 3. Slide-triggered shockwave state
    let shockwaveTime = 999;
    let targetOrbitalTilt = 0;

    AfroHeroCanvas.pulse = function (slideIndex) {
      shockwaveTime = 0;
      targetOrbitalTilt = (slideIndex % 4) * 0.35;
    };

    // 4. Pointer parallax
    const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
    const onPointerMove = (e) => {
      const rect = container.getBoundingClientRect();
      pointer.tx = ((e.clientX - rect.left) / Math.max(rect.width, 1) - 0.5) * 2;
      pointer.ty = ((e.clientY - rect.top) / Math.max(rect.height, 1) - 0.5) * 2;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    // 5. Resize observer
    function handleResize() {
      const w = container.clientWidth || window.innerWidth;
      const h = container.clientHeight || window.innerHeight;
      camera.aspect = w / Math.max(h, 1);
      camera.updateProjectionMatrix();
      renderer.setSize(w, h, false);
    }
    handleResize();

    let ro = null;
    if (typeof window.ResizeObserver === 'function') {
      ro = new window.ResizeObserver(handleResize);
      ro.observe(container);
    } else {
      window.addEventListener('resize', handleResize);
    }

    // 6. Animation loop with visibility pause
    let running = true;
    let rafId = null;
    let t = 0;

    const onVisibility = () => {
      running = !document.hidden;
      if (running && rafId === null) {
        rafId = requestAnimationFrame(animate);
      }
    };
    document.addEventListener('visibilitychange', onVisibility);

    function animate() {
      if (!running) {
        rafId = null;
        return;
      }

      t += 0.014;
      if (shockwaveTime < 120) {
        shockwaveTime += 1.45;
      }

      for (let i = 0; i < totalInstances; i++) {
        const m = gridMeta[i];
        let waveY =
          Math.sin(m.x * 0.08 + t) * 2.4 +
          Math.cos(m.z * 0.09 + t * 0.85) * 2.1;

        // Add radial slide-transition shockwave ripple
        if (shockwaveTime < 120) {
          const delta = Math.abs(m.dist - shockwaveTime * 1.15);
          if (delta < 14) {
            const amp = (1 - delta / 14) * (1 - shockwaveTime / 120) * 8.5;
            waveY += amp;
          }
        }

        const heightScale = Math.max(0.55, 1.3 + waveY * 0.36);
        dummy.position.set(m.x, waveY, m.z);
        dummy.scale.set(0.75, heightScale, 0.75);
        dummy.updateMatrix();
        matrixMesh.setMatrixAt(i, dummy.matrix);
      }
      matrixMesh.instanceMatrix.needsUpdate = true;

      // Rotate orbital rings and architectural wireframe cubes
      rings[0].rotation.z += 0.0028;
      rings[1].rotation.z -= 0.0019;
      rings[2].rotation.z += 0.0014;
      coreCube.rotation.x += 0.0022;
      coreCube.rotation.y += 0.0031;
      innerCube.rotation.x -= 0.004;
      innerCube.rotation.z += 0.0035;

      // Smooth pointer parallax
      pointer.x += (pointer.tx - pointer.x) * 0.045;
      pointer.y += (pointer.ty - pointer.y) * 0.045;

      rootGroup.rotation.y = pointer.x * 0.14 + Math.sin(t * 0.25) * 0.04;
      rootGroup.rotation.x = -pointer.y * 0.07;
      orbitalGroup.rotation.y += (targetOrbitalTilt - orbitalGroup.rotation.y) * 0.04;

      renderer.render(scene, camera);
      rafId = requestAnimationFrame(animate);
    }

    rafId = requestAnimationFrame(animate);

    window.addEventListener('beforeunload', () => {
      running = false;
      if (rafId !== null) cancelAnimationFrame(rafId);
      if (ro) ro.disconnect();
      window.removeEventListener('pointermove', onPointerMove);
      window.removeEventListener('resize', handleResize);
      document.removeEventListener('visibilitychange', onVisibility);
      boxGeo.dispose();
      boxMat.dispose();
      coreWireGeo.dispose();
      coreWireMat.dispose();
      innerWireGeo.dispose();
      innerWireMat.dispose();
      rings.forEach((r) => {
        r.geometry.dispose();
        r.material.dispose();
      });
      renderer.dispose();
    });
  }

  document.addEventListener('DOMContentLoaded', initAfroHeroCanvas);
})(window);
