<?php
$modelName = isset($_GET['model']) ? $_GET['model'] : 'default.glb';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>AR Model Viewer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
    body {
      margin: 0;
      overflow: hidden;
      background: #e0e0e0;
      font-family: 'Segoe UI', sans-serif;
      color: #222;
    }

    #loading {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: #333;
      font-size: 18px;
      z-index: 10;
    }

    #ui-buttons {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 10px;
      z-index: 10;
    }

    button {
      padding: 10px 16px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      color: white;
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: background 0.2s ease;
    }

    #enterAR { background: #28a745; }
    #placeModel { background: #007bff; display: none; }
    #takePhoto { background: #ff9800; display: none; }

    button:hover { opacity: 0.9; }

    /* 🔵 Scanning Overlay */
    #scanOverlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.35);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 20;
      color: #fff;
      font-size: 18px;
      text-align: center;
    }

    .scan-dot {
      width: 40px;
      height: 40px;
      background: #2196f3;
      border-radius: 50%;
      margin-bottom: 16px;
      animation: pulse 1.2s infinite ease-in-out;
      box-shadow: 0 0 15px rgba(33,150,243,0.6);
    }

    @keyframes pulse {
      0% { transform: scale(0.9); opacity: 0.7; }
      50% { transform: scale(1.3); opacity: 1; }
      100% { transform: scale(0.9); opacity: 0.7; }
    }
  </style>
</head>
<body>
  <div id="loading">Loading Model...</div>

  <!-- 🔵 Scanning Overlay -->
  <div id="scanOverlay" style="display:none;">
    <div class="scan-dot"></div>
    <div>Scanning for surfaces…</div>
  </div>

  <div id="ui-buttons">
    <button id="enterAR">Start AR</button>
    <button id="placeModel">✅ Place</button>
    <button id="takePhoto">📸 Photo</button>
  </div>

  <script>
    const MODEL_NAME = <?php echo json_encode($modelName); ?>;
  </script>

  <script type="importmap">
  {
    "imports": {
      "three": "https://cdn.jsdelivr.net/npm/three@0.161.0/build/three.module.js",
      "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.161.0/examples/jsm/"
    }
  }
  </script>

  <script type="module">
    import * as THREE from 'three';
    import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

    let camera, scene, renderer, model, controls, reticle, controller;
    let placed = false, scanning = false;
    let hitTestSource = null, hitTestSourceRequested = false;

    // for dragging
    let isDragging = false;
    let previousTouch = null;
    const raycaster = new THREE.Raycaster();
    const touchPoint = new THREE.Vector2();
    const floorPlane = new THREE.Plane(new THREE.Vector3(0, 1, 0), 0);

    init();
    loadModel();
    animate();

    function init() {
      scene = new THREE.Scene();

      camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.01, 100);
      camera.position.set(0, 1.5, 2);

      renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
      renderer.setSize(window.innerWidth, window.innerHeight);
      renderer.xr.enabled = true;
      renderer.shadowMap.enabled = true;
      renderer.shadowMap.type = THREE.PCFSoftShadowMap;
      document.body.appendChild(renderer.domElement);

      const hemiLight = new THREE.HemisphereLight(0xffffff, 0x444444, 1.2);
      hemiLight.position.set(0, 20, 0);
      scene.add(hemiLight);

      const dirLight = new THREE.DirectionalLight(0xffffff, 1);
      dirLight.position.set(5, 10, 7.5);
      dirLight.castShadow = true;
      scene.add(dirLight);

      const ground = new THREE.Mesh(new THREE.PlaneGeometry(10, 10),
        new THREE.ShadowMaterial({ opacity: 0.3 }));
      ground.rotation.x = -Math.PI / 2;
      ground.receiveShadow = true;
      scene.add(ground);

      controls = new OrbitControls(camera, renderer.domElement);
      controls.enableDamping = true;
      controls.enablePan = true;
      controls.enableZoom = true;
      controls.target.set(0, 1, 0);

      reticle = new THREE.Mesh(
        new THREE.RingGeometry(0.08, 0.1, 32).rotateX(-Math.PI / 2),
        new THREE.MeshBasicMaterial({ color: 0x00ff00 })
      );
      reticle.matrixAutoUpdate = false;
      reticle.visible = false;
      scene.add(reticle);

      // Touch drag setup
      renderer.domElement.addEventListener('touchstart', onTouchStart);
      renderer.domElement.addEventListener('touchmove', onTouchMove);
      renderer.domElement.addEventListener('touchend', onTouchEnd);

      window.addEventListener('resize', onWindowResize);
      document.getElementById('enterAR').addEventListener('click', startAR);
      document.getElementById('placeModel').addEventListener('click', fixModel);
      document.getElementById('takePhoto').style.display = 'none';
    }

    function loadModel() {
      const loader = new GLTFLoader();
      const modelUrl = `admin_area/product_models/${MODEL_NAME}`;
      loader.load(modelUrl, (gltf) => {
        document.getElementById('loading').style.display = 'none';
        model = gltf.scene;
        model.scale.set(1, 1, 1);
        model.position.set(0, 0, 0);
        model.traverse(c => { if (c.isMesh) { c.castShadow = true; c.receiveShadow = true; } });
        scene.add(model);
      });
    }

    async function startAR() {
      if (!navigator.xr) return alert('❌ WebXR not supported.');

      const session = await navigator.xr.requestSession('immersive-ar', {
        requiredFeatures: ['hit-test', 'dom-overlay'],
        domOverlay: { root: document.body }
      });

      renderer.xr.setReferenceSpaceType('local');
      renderer.xr.setSession(session);

      scanning = true;
      document.getElementById('scanOverlay').style.display = 'flex';
      document.getElementById('enterAR').style.display = 'none';

      session.addEventListener('end', () => {
        document.getElementById('scanOverlay').style.display = 'none';
        document.getElementById('enterAR').style.display = 'block';
        document.getElementById('placeModel').style.display = 'none';
        document.getElementById('takePhoto').style.display = 'none';
        placed = false;
      });

      controller = renderer.xr.getController(0);
      scene.add(controller);
    }

    function fixModel() {
      placed = true;
      controls.enabled = false;
      document.getElementById('placeModel').style.display = 'none';
    }

    function takePhoto() {
      const link = document.createElement('a');
      link.download = 'ar-snapshot.png';
      link.href = renderer.domElement.toDataURL('image/png');
      link.click();
    }

    function onTouchStart(e) {
      if (!placed && e.touches.length === 1 && model) {
        isDragging = true;
        previousTouch = e.touches[0];
      }
    }

    function onTouchMove(e) {
      if (!isDragging || !model || placed) return;

      e.preventDefault();
      const touch = e.touches[0];

      const deltaX = (touch.clientX - previousTouch.clientX) / window.innerWidth;
      const deltaZ = (touch.clientY - previousTouch.clientY) / window.innerHeight;

      model.position.x -= deltaX * 2;  // move left/right
      model.position.z += deltaZ * 2;  // move forward/backward
      model.position.y = 0;            // keep grounded

      previousTouch = touch;
    }

    function onTouchEnd() {
      isDragging = false;
    }

    function onWindowResize() {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    }

    function animate() {
      renderer.setAnimationLoop(render);
    }

    function render(timestamp, frame) {
      controls.update();

      if (frame) {
        const refSpace = renderer.xr.getReferenceSpace();
        const session = renderer.xr.getSession();

        if (!hitTestSourceRequested) {
          session.requestReferenceSpace('viewer').then((viewerSpace) => {
            session.requestHitTestSource({ space: viewerSpace }).then((source) => hitTestSource = source);
          });
          session.addEventListener('end', () => {
            hitTestSourceRequested = false;
            hitTestSource = null;
          });
          hitTestSourceRequested = true;
        }

        if (hitTestSource && !placed) {
          const hits = frame.getHitTestResults(hitTestSource);
          if (hits.length > 0) {
            const pose = hits[0].getPose(refSpace);
            reticle.visible = true;
            reticle.matrix.fromArray(pose.transform.matrix);

            if (scanning) {
              scanning = false;
              document.getElementById('scanOverlay').style.display = 'none';
              document.getElementById('placeModel').style.display = 'block';
              document.getElementById('takePhoto').style.display = 'block';
            }

            // Keep model centered and on floor
            if (model && !isDragging) {
              model.position.setFromMatrixPosition(reticle.matrix);
              model.position.y = 0; // floor level
              model.quaternion.setFromRotationMatrix(reticle.matrix);
            }
          } else {
            reticle.visible = false;
          }
        }
      }

      renderer.render(scene, camera);
    }
  </script>
</body>
</html>
