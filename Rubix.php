<!doctype html>
<html lang="en">
<head>

<?php
include 'cofig.php';
?>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Rubik's Camera Solver — Demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .video-wrap { position:relative; background:#000; border-radius:8px; overflow:hidden; }
    video, canvas { width:100%; height:auto; display:block; }
    .overlay-grid {
      position:absolute; left:0; top:0; right:0; bottom:0;
      display:grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(3, 1fr);
      gap:6%;
      padding:10%;
      pointer-events:none;
    }
    .overlay-grid .cell { border-radius:8px; border:2px dashed rgba(255,255,255,0.35); pointer-events:none; }
    .small { font-size:.9rem; }
    .sticker-sample { width:36px; height:36px; border-radius:6px; display:inline-block; border:1px solid #ddd; }
    .face-pill { min-width:64px; }
    #cubePreview { display:grid; grid-template-columns: repeat(3,36px); gap:6px; }
    .preview-sticker { width:36px; height:36px; border-radius:4px; border:1px solid #bbb; }
  </style>
</head>
<body>
<div class="container py-3">
  <div class="d-flex align-items-center mb-3">
    <h4 class="me-auto">Rubik's Camera Solver — Demo</h4>
    <div class="small text-muted">Take 6 face photos in standard orientation (U,R,F,D,L,B).</div>
  </div>

  <div class="row g-3">
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <div class="video-wrap mb-2" id="videoWrap">
            <video id="video" autoplay playsinline></video>
            <div class="overlay-grid" id="overlayGrid" aria-hidden="true">
              <!-- 9 transparent cells -->
              <div class="cell"></div><div class="cell"></div><div class="cell"></div>
              <div class="cell"></div><div class="cell"></div><div class="cell"></div>
              <div class="cell"></div><div class="cell"></div><div class="cell"></div>
            </div>
          </div>

          <div class="d-flex gap-2 mb-2">
            <select id="faceSelect" class="form-select form-select-sm w-auto">
              <option value="U">U (Up)</option>
              <option value="R">R (Right)</option>
              <option value="F" selected>F (Front)</option>
              <option value="D">D (Down)</option>
              <option value="L">L (Left)</option>
              <option value="B">B (Back)</option>
            </select>
            <button id="captureBtn" class="btn btn-primary btn-sm">Capture Face</button>
            <button id="autoDetectBtn" class="btn btn-outline-secondary btn-sm">Auto-detect (current)</button>
            <button id="clearFaceBtn" class="btn btn-outline-danger btn-sm">Clear Face</button>
            <div class="ms-auto">
              <button id="solveBtn" class="btn btn-success btn-sm">Solve Cube (demo)</button>
            </div>
          </div>

          <div class="mb-2">
            <canvas id="snapCanvas" style="display:none;"></canvas>
            <div class="small text-muted">Preview of sampling (click any detected sticker to toggle color manually):</div>
            <div id="samplePreview" class="d-flex gap-2 mt-2"></div>
          </div>

          <div class="small text-muted">Captured faces: <span id="capturedList">none</span></div>

        </div>
      </div>

      <div class="card mt-3">
        <div class="card-body">
          <h6>Logs</h6>
          <div id="log" style="height:160px; overflow:auto; background:#fff; padding:8px; border-radius:6px; border:1px solid #eee;"></div>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card mb-3">
        <div class="card-body">
          <h6>Detected Colors & Cube Preview</h6>
          <div class="mb-2">
            <div class="d-flex gap-2 align-items-center mb-2">
              <div class="small text-muted">Palette (click to choose):</div>
              <div id="palette" class="d-flex gap-2 ms-2"></div>
            </div>

            <div class="mb-2">
              <div id="cubePreview" class="mb-2"></div>
            </div>

            <div class="mb-2">
              <button id="resetAll" class="btn btn-sm btn-outline-secondary">Reset All</button>
              <button id="applyManual" class="btn btn-sm btn-primary ms-2">Apply Manual Changes</button>
            </div>

            <div class="small text-muted">Note: After capturing and accepting all 6 faces, click <strong>Solve Cube</strong>.</div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6>Instructions</h6>
          <ol class="small">
            <li>Allow camera access.</li>
            <li>Select face (U,R,F,D,L,B). Hold that face facing the camera in a stable lighting.</li>
            <li>Click Capture Face. The script will sample 9 regions and guess sticker colors.</li>
            <li>Repeat for all 6 faces, then click Solve.</li>
          </ol>
          <div class="small text-danger">Automatic detection is approximate — adjust manually as needed by clicking detected stickers or choosing palette color.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
/*
  Camera cube solver demo.
  - Captures 6 faces one-by-one.
  - For each capture, samples 9 grid regions in the central area.
  - Maps sampled RGB to nearest of 6 standard cube colors.
  - Assembles 54-length cube and runs a simple solver (limited).
*/

// standard colors (hex) mapping to faces (U,R,F,D,L,B)
const FACE_COLORS = {
  U: '#ffffff', // white
  R: '#ff3b30', // red
  F: '#34c759', // green
  D: '#ffd60a', // yellow
  L: '#ff9500', // orange
  B: '#007aff'  // blue
};
const faceOrder = ['U','R','F','D','L','B'];

// global cube as 54-length array, initially nulls
let cube = new Array(54).fill(null);
// store which faces captured (map face->array of 9 colors)
let capturedFaces = {};  // e.g. {F: ['#fff', ...], R: [...]}

const video = document.getElementById('video');
const snapCanvas = document.getElementById('snapCanvas');
const samplePreview = document.getElementById('samplePreview');
const paletteDiv = document.getElementById('palette');
const cubePreview = document.getElementById('cubePreview');
const logEl = document.getElementById('log');
const capturedList = document.getElementById('capturedList');

let selectedPaletteColor = Object.values(FACE_COLORS)[0];

// Build palette UI
Object.entries(FACE_COLORS).forEach(([face, hex])=>{
  const b = document.createElement('button');
  b.className = 'btn btn-sm';
  b.style.width = '36px';
  b.style.height = '36px';
  b.style.borderRadius = '6px';
  b.style.background = hex;
  b.title = face;
  b.addEventListener('click', ()=> {
    selectedPaletteColor = hex;
    log('Selected palette color ' + face);
  });
  paletteDiv.appendChild(b);
});

// start camera
async function startCamera(){
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" }, audio:false });
    video.srcObject = stream;
    await video.play();
    log('Camera started');
  } catch (e) {
    log('Camera error: ' + e.message);
    alert('Camera access failed: ' + e.message);
  }
}
startCamera();

// Utility: log
function log(msg){
  const d = document.createElement('div');
  d.textContent = '[' + (new Date()).toLocaleTimeString() + '] ' + msg;
  logEl.prepend(d);
}

// capture current video frame to canvas and return imageData
function captureFrame(){
  const w = video.videoWidth;
  const h = video.videoHeight;
  if (!w || !h) { log('Video not ready'); return null; }
  snapCanvas.width = w;
  snapCanvas.height = h;
  const ctx = snapCanvas.getContext('2d');
  ctx.drawImage(video, 0, 0, w, h);
  return ctx.getImageData(0,0,w,h);
}

// sample 9 regions in the central square area of the image
function sampleNine(imageData){
  const w = imageData.width, h = imageData.height;
  const ctx = snapCanvas.getContext('2d');
  // choose central square region (min dimension)
  const side = Math.min(w, h) * 0.6; // 60% of short side
  const startX = Math.floor((w - side)/2);
  const startY = Math.floor((h - side)/2);
  const cell = side / 3;
  const samples = [];
  for (let row=0; row<3; row++){
    for (let col=0; col<3; col++){
      const cx = Math.floor(startX + col*cell + cell/2);
      const cy = Math.floor(startY + row*cell + cell/2);
      // sample a small square around center (5x5)
      const sampleSize = Math.max(3, Math.floor(cell*0.15)); // small area relative to cell
      const avg = averageColorAround(ctx, cx, cy, sampleSize);
      samples.push(avg);
    }
  }
  return samples; // array of {r,g,b,hex}
}

function averageColorAround(ctx, cx, cy, sampleSize=3){
  const w = ctx.canvas.width, h = ctx.canvas.height;
  const img = ctx.getImageData(0,0,w,h).data;
  let r=0,g=0,b=0,c=0;
  const half = Math.floor(sampleSize/2);
  for (let dx=-half; dx<=half; dx++){
    for (let dy=-half; dy<=half; dy++){
      const x = Math.min(w-1, Math.max(0, cx + dx));
      const y = Math.min(h-1, Math.max(0, cy + dy));
      const idx = (y*w + x)*4;
      r += img[idx]; g += img[idx+1]; b += img[idx+2]; c++;
    }
  }
  r = Math.round(r/c); g = Math.round(g/c); b = Math.round(b/c);
  return {r,g,b, hex: rgbToHex(r,g,b)};
}
function rgbToHex(r,g,b){ return '#'+[r,g,b].map(v=>v.toString(16).padStart(2,'0')).join(''); }

// map sampled color to nearest of FACE_COLORS by Euclidean distance in RGB
function mapToNearestFaceColor(sample){
  const rgb = hexToRgb(sample.hex);
  let bestFace=null, bestDist=Number.MAX_SAFE_INTEGER;
  for (const [face, hex] of Object.entries(FACE_COLORS)){
    const c = hexToRgb(hex);
    const d = (rgb.r-c.r)**2 + (rgb.g-c.g)**2 + (rgb.b-c.b)**2;
    if (d < bestDist){ bestDist=d; bestFace=hex; }
  }
  return bestFace; // hex
}
function hexToRgb(hex){
  const cleaned = hex.replace('#','');
  return { r: parseInt(cleaned.substr(0,2),16), g: parseInt(cleaned.substr(2,2),16), b: parseInt(cleaned.substr(4,2),16) };
}

// UI update: show 9 small previews, allow manual correction by clicking
function showSamples(samples, face){
  samplePreview.innerHTML = '';
  samples.forEach((s, i)=>{
    const div = document.createElement('div');
    div.className = 'd-flex flex-column align-items-center small';
    const swatch = document.createElement('div');
    swatch.className = 'sticker-sample';
    const mapped = mapToNearestFaceColor(s);
    swatch.style.background = mapped;
    swatch.dataset.hex = mapped;
    swatch.title = 'Sample '+i+' ('+s.hex+')';
    // on click, toggle between mapped and selectedPaletteColor to allow manual override
    swatch.addEventListener('click', ()=>{
      const cur = swatch.dataset.hex;
      swatch.dataset.hex = selectedPaletteColor;
      swatch.style.background = selectedPaletteColor;
    });
    div.appendChild(swatch);
    const lbl = document.createElement('div');
    lbl.textContent = i+1;
    div.appendChild(lbl);
    samplePreview.appendChild(div);
  });

  // show "accept" button to store face
  const acceptBtn = document.createElement('button');
  acceptBtn.className = 'btn btn-sm btn-success ms-2';
  acceptBtn.textContent = 'Accept face ' + face;
  acceptBtn.addEventListener('click', ()=> {
    // read current swatches and store
    const newColors = [...samplePreview.querySelectorAll('.sticker-sample')].map(s=>s.dataset.hex);
    captureFaceColors(face, newColors);
  });
  samplePreview.appendChild(acceptBtn);
}

// store face colors (9 items) into cube array according to mapping
function captureFaceColors(face, colors9){
  // mapping from face to indices in the 54-array
  const faceIndexMap = {
    U:  [0,1,2,3,4,5,6,7,8],
    R:  [9,10,11,12,13,14,15,16,17],
    F:  [18,19,20,21,22,23,24,25,26],
    D:  [27,28,29,30,31,32,33,34,35],
    L:  [36,37,38,39,40,41,42,43,44],
    B:  [45,46,47,48,49,50,51,52,53]
  };
  const idxmap = faceIndexMap[face];
  if (!idxmap) return log('Invalid face '+face);
  for (let i=0;i<9;i++){
    cube[idxmap[i]] = colors9[i];
  }
  capturedFaces[face] = colors9.slice();
  updateCapturedList();
  renderCubePreview();
  log('Captured face ' + face);
}

// update captured faces list
function updateCapturedList(){
  const keys = Object.keys(capturedFaces);
  capturedList.textContent = keys.length ? keys.join(', ') : 'none';
}

// build small 3x3 preview from cube's center face (F) as example, but we'll show first 9 assigned stickers we have
function renderCubePreview(){
  cubePreview.innerHTML = '';
  // show 9 center stickers from F if present, else show first 9 non-null
  const toShow = [];
  if (capturedFaces.F) toShow.push(...capturedFaces.F);
  else {
    // pick first 9 elements of cube, map null to gray
    for (let i=0;i<9;i++) toShow.push(cube[i] || '#cccccc');
  }
  for (let i=0;i<9;i++){
    const s = document.createElement('div');
    s.className = 'preview-sticker';
    s.style.background = toShow[i] || '#ddd';
    cubePreview.appendChild(s);
  }
}

// capture button handler
document.getElementById('captureBtn').addEventListener('click', ()=>{
  const face = document.getElementById('faceSelect').value;
  const data = captureFrame();
  if (!data) return;
  const samples = sampleNine(data);
  // show samples with auto-mapped colors
  showSamples(samples, face);
  log('Captured frame for face ' + face);
});

// auto detect (without accept) - samples and directly stores mapping
document.getElementById('autoDetectBtn').addEventListener('click', ()=>{
  const face = document.getElementById('faceSelect').value;
  const data = captureFrame();
  if (!data) return;
  const samples = sampleNine(data);
  const mapped = samples.map(s => mapToNearestFaceColor(s));
  captureFaceColors(face, mapped);
});

// clear face
document.getElementById('clearFaceBtn').addEventListener('click', ()=>{
  const face = document.getElementById('faceSelect').value;
  const faceIndexMap = {U:[0,1,2,3,4,5,6,7,8], R:[9,10,11,12,13,14,15,16,17], F:[18,19,20,21,22,23,24,25,26], D:[27,28,29,30,31,32,33,34,35], L:[36,37,38,39,40,41,42,43,44], B:[45,46,47,48,49,50,51,52,53]};
  const idxmap = faceIndexMap[face];
  if (!idxmap) return;
  idxmap.forEach(i=> cube[i] = null);
  delete capturedFaces[face];
  updateCapturedList();
  renderCubePreview();
  log('Cleared face ' + face);
});

// Reset all
document.getElementById('resetAll').addEventListener('click', ()=>{
  cube = new Array(54).fill(null);
  capturedFaces = {};
  updateCapturedList();
  renderCubePreview();
  log('Reset cube state');
});

// Apply manual changes (reads current preview swatches and applies if any)
document.getElementById('applyManual').addEventListener('click', ()=>{
  // nothing special here: previews are mostly visual; user manual toggles already wrote captureFaceColors when accepted
  log('Manual changes applied (if any)');
});

// --- solver functions (adapted simple BFS solver from earlier demo) ---

// helper: check if cube is fully filled and each face uniform
function isCubeCompleteAndValid(){
  // ensure every sticker exists
  for (let i=0;i<54;i++) if (!cube[i]) return false;
  return true;
}

// isSolved function: each 9 stickers on same face same color
function isSolvedState(state){
  for (let f=0; f<6; f++){
    const col = state[f*9];
    for (let i=0;i<9;i++) if (state[f*9+i] !== col) return false;
  }
  return true;
}

// Move definitions (same as demo) - simplified permutations
const MOVES = {
  U: { cycle: [0,1,2,5,8,7,6,3], side: [36,37,38,18,19,20,9,10,11,45,46,47] },
  R: { cycle: [9,10,11,14,17,16,15,12], side: [2,5,8,18,21,24,27,30,33,45,48,51] },
  F: { cycle: [18,19,20,23,26,25,24,21], side: [6,7,8,9,12,15,27,28,29,36,39,42] },
  D: { cycle: [27,28,29,32,35,34,33,30], side: [24,25,26,42,43,44,15,16,17,33,34,35] },
  L: { cycle: [36,37,38,41,44,43,42,39], side: [0,3,6,45,46,47,27,24,21,18,19,20] },
  B: { cycle: [45,46,47,50,53,52,51,48], side: [0,1,2,11,14,17,35,34,33,38,41,44] }
};

function applyMove(state, m){
  const map = MOVES[m];
  if (!map) return state.slice();
  let s = state.slice();
  // face cycle rotate
  const cyc = map.cycle;
  for (let i=0;i<cyc.length;i++){
    s[cyc[(i+1)%cyc.length]] = state[cyc[i]];
  }
  // side strips (4 groups of 3)
  const strips = map.side;
  if (strips && strips.length===12){
    const a = strips.slice(0,3), b = strips.slice(3,6), c = strips.slice(6,9), d = strips.slice(9,12);
    for (let i=0;i<3;i++){
      s[b[i]] = state[a[i]];
      s[c[i]] = state[b[i]];
      s[d[i]] = state[c[i]];
      s[a[i]] = state[d[i]];
    }
  }
  return s;
}
function applyMoveName(state, move){
  const prime = move.endsWith("'");
  const base = prime ? move[0] : move;
  let times = prime ? 3 : 1;
  let s = state.slice();
  for (let t=0;t<times;t++) s = applyMove(s, base);
  return s;
}

async function basicSolveDemo(depthLimit=7){
  if (!isCubeCompleteAndValid()){ alert('Cube incomplete: capture all 6 faces first.'); return; }
  log('Starting basic solver (depthLimit='+depthLimit+') — may fail on complex scrambles.');
  const start = cube.slice();
  if (isSolvedState(start)){ log('Already solved'); return; }
  const queue = [{state:start, seq:[]}];
  const seen = new Set([start.join('|')]);
  const moves = ['U','U\'','R','R\'','F','F\'','D','D\'','L','L\'','B','B\''];
  let steps = 0;
  while (queue.length){
    const node = queue.shift();
    if (node.seq.length >= depthLimit) continue;
    for (const m of moves){
      const ns = applyMoveName(node.state, m);
      const key = ns.join('|');
      if (seen.has(key)) continue;
      seen.add(key);
      const seq = node.seq.concat([m]);
      if (isSolvedState(ns)){
        log('Solved in '+seq.length+' moves: '+seq.join(' '));
        // apply moves to cube to show solved preview (for demo)
        let s = cube.slice();
        for (const mv of seq) s = applyMoveName(s, mv);
        cube = s.slice(); renderCubePreview();
        return;
      }
      queue.push({state:ns, seq});
    }
    steps++;
    if (steps % 2000 === 0) await new Promise(r=>setTimeout(r,0));
    if (seen.size > 200000) { log('Search exploded — aborting'); return; }
  }
  log('No solution found within depth ' + depthLimit);
}

// solve button
document.getElementById('solveBtn').addEventListener('click', ()=> basicSolveDemo(6));

// helper: hex parsing used earlier
function hexToRgb(hex){ const c = hex.replace('#',''); return {r: parseInt(c.substr(0,2),16), g: parseInt(c.substr(2,2),16), b: parseInt(c.substr(4,2),16)}; }

function mapToNearestFaceColor(sampleHex){
  const rgb = hexToRgb(sampleHex);
  let best=null, bd=Number.MAX_SAFE_INTEGER;
  for (const h of Object.values(FACE_COLORS)){
    const c = hexToRgb(h);
    const d = (rgb.r-c.r)**2 + (rgb.g-c.g)**2 + (rgb.b-c.b)**2;
    if (d < bd){ bd=d; best=h; }
  }
  return best;
}

// initialize preview
renderCubePreview();

</script>
</body>
</html>
