/**
 * Afrosoft Holdings — 3D Flowing Harmonic Silk Wave Ribbon Canvas
 * Inspired by layered luminous silk-mesh waves, crafted in Afrosoft's exact brand palette:
 * Deep Midnight Navy (#0b0d28 / #181b4c), Crimson (#9c1c1f / #c4272b),
 * Cobalt Indigo (#3e48b8), and Architectural Silver (#939598).
 * Pure Three.js WebGL geometry lines (zero CSS gradients), 60fps optimized.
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
    const camera = new THREE.PerspectiveCamera(46, 1, 0.1, 500);
    camera.position.set(0, 4, 86);
    camera.lookAt(0, 0, 0);

    const rootGroup = new THREE.Group();
    scene.add(rootGroup);

    const isMobile = window.innerWidth < 768;
    const segments = isMobile ? 78 : 130;
    const spanX = isMobile ? 135 : 190;

    // 3 interwoven multi-strand silk wave ribbons sweeping across the viewport
    const ribbonConfigs = [
      {
        strands: isMobile ? 18 : 30,
        color: 0xc4272b, // Afrosoft Crimson bright
        opacityBase: 0.42,
        ampY: 16.5,
        ampZ: 12.0,
        freqX: 0.032,
        speed: 0.55,
        yOffset: 2.5,
        zOffset: 0,
        spreadY: 11.5,
        spreadZ: 9.0,
        twist: 0.095,
      },
      {
        strands: isMobile ? 16 : 26,
        color: 0x4550c7, // Afrosoft Midnight Blue illuminated
        opacityBase: 0.45,
        ampY: 18.0,
        ampZ: 14.0,
        freqX: 0.026,
        speed: -0.44,
        yOffset: -3.0,
        zOffset: -8,
        spreadY: 13.0,
        spreadZ: 11.0,
        twist: -0.082,
      },
      {
        strands: isMobile ? 10 : 16,
        color: 0x939598, // Afrosoft Architectural Gray highlight strands
        opacityBase: 0.22,
        ampY: 13.0,
        ampZ: 10.0,
        freqX: 0.038,
        speed: 0.36,
        yOffset: 0.5,
        zOffset: -14,
        spreadY: 15.0,
        spreadZ: 8.0,
        twist: 0.065,
      },
    ];

    const animatedStrands = [];

    ribbonConfigs.forEach((cfg, rIdx) => {
      for (let s = 0; s < cfg.strands; s++) {
        const u = cfg.strands > 1 ? s / (cfg.strands - 1) - 0.5 : 0; // -0.5 .. 0.5
        const edgeFade = 1 - Math.abs(u) * 1.45;
        const opacity = Math.max(0.06, cfg.opacityBase * Math.max(0.2, edgeFade));

        const positions = new Float32Array((segments + 1) * 3);
        const geo = new THREE.BufferGeometry();
        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        const mat = new THREE.LineBasicMaterial({
          color: cfg.color,
          transparent: true,
          opacity: opacity,
          blending: THREE.AdditiveBlending,
          depthWrite: false,
        });

        const line = new THREE.Line(geo, mat);
        rootGroup.add(line);

        animatedStrands.push({
          geo: geo,
          mat: mat,
          cfg: cfg,
          u: u,
          ribbonPhase: rIdx * 2.1,
        });
      }
    });

    // Subtle slide-change wave energy boost
    let pulseEnergy = 0;
    AfroHeroCanvas.pulse = function () {
      pulseEnergy = 1.0;
    };

    // Smooth pointer parallax
    const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
    const onPointerMove = (e) => {
      const rect = container.getBoundingClientRect();
      pointer.tx = ((e.clientX - rect.left) / Math.max(rect.width, 1) - 0.5) * 2;
      pointer.ty = ((e.clientY - rect.top) / Math.max(rect.height, 1) - 0.5) * 2;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    // Resize handling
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

      t += 0.011 + pulseEnergy * 0.012;
      pulseEnergy *= 0.96;

      const energyBoost = 1 + pulseEnergy * 0.25;

      for (let i = 0; i < animatedStrands.length; i++) {
        const item = animatedStrands[i];
        const cfg = item.cfg;
        const arr = item.geo.attributes.position.array;
        const u = item.u;
        const baseTime = t * cfg.speed + item.ribbonPhase;

        for (let seg = 0; seg <= segments; seg++) {
          const normX = seg / segments; // 0..1
          const x = (normX - 0.5) * spanX;

          // Diagonal sweeping envelope echoing silk ribbon flow
          const sweep = Math.sin(normX * Math.PI * 1.45 - 0.55) * 10.0;
          const phase = x * cfg.freqX + baseTime + u * 1.85;
          const harmonic =
            Math.sin(phase) * cfg.ampY * energyBoost +
            Math.cos(x * cfg.freqX * 0.55 - baseTime * 0.7 + u * 2.4) * (cfg.ampY * 0.42);

          // Ribbon cross-section twist so strands cross organically like silk mesh
          const twistAngle = x * cfg.twist + baseTime * 0.6;
          const yRibbon = Math.cos(twistAngle) * u * cfg.spreadY;
          const zRibbon = Math.sin(twistAngle) * u * cfg.spreadZ;

          const y = cfg.yOffset + sweep * (cfg.speed > 0 ? 0.55 : -0.45) + harmonic + yRibbon;
          const z = cfg.zOffset + Math.cos(phase * 0.85) * cfg.ampZ + zRibbon;

          const idx = seg * 3;
          arr[idx] = x;
          arr[idx + 1] = y;
          arr[idx + 2] = z;
        }
        item.geo.attributes.position.needsUpdate = true;
      }

      pointer.x += (pointer.tx - pointer.x) * 0.04;
      pointer.y += (pointer.ty - pointer.y) * 0.04;

      rootGroup.rotation.y = pointer.x * 0.1;
      rootGroup.rotation.x = -pointer.y * 0.08;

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
      animatedStrands.forEach((s) => {
        s.geo.dispose();
        s.mat.dispose();
      });
      renderer.dispose();
    });
  }

  document.addEventListener('DOMContentLoaded', initAfroHeroCanvas);
})(window);
