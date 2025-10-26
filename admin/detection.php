<?php
$pageTitle = "Detect Plate";
include "header.php";
include "sidebar.php";
?>
<style>
  .uploader { border: 2px dashed #d0d7de; border-radius: 12px; padding: 28px; text-align:center; cursor:pointer; transition:.2s }
  .uploader.drag { border-color:#0d6efd; background:#f0f7ff }
  .alert.loading { background:#fffbe6; border-color:#ffe58f; color:#664d03 }
  .btn .spinner { display:none; width: 1rem; height: 1rem; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: spin .8s linear infinite; margin-right:.5rem; }
  .btn.loading .spinner { display:inline-block; }
  @keyframes spin { to { transform: rotate(360deg); } }
  .result-badge { font-weight:600; letter-spacing:.5px }
  .result-ok { color:#0f5132; background:#d1e7dd; }
  .result-miss { color:#842029; background:#f8d7da; }
</style>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-3">License Plate Detection</h5>
      <p class="text-muted mb-4">
        Upload a <strong>clear photo</strong> of a vehicle from the <strong>rear or front</strong> with the plate visible. 
        Make sure the plate isn’t blurry or cropped. Supported formats: <code>JPG</code>, <code>PNG</code>. Max size: <strong>3MB</strong>.
      </p>

      <div id="alert" class="alert" style="display:none;"></div>

      <form id="frm" class="mb-4" autocomplete="off">
        <div id="drop" class="uploader mb-3" role="button" tabindex="0" aria-label="Upload image by clicking or dropping">
          <img id="displayImage" src="assets/images/upload.png" alt="Preview" style="max-height:180px; display:block; margin:0 auto 10px;">
          <div class="text-muted">Drop image here or <u>click to browse</u></div>
          <div class="small text-muted mt-1">Tip: Use bright, straight-on photos for higher accuracy.</div>
          <input id="img" type="file" accept="image/png,image/jpeg" hidden>
        </div>

        <div class="d-flex gap-2 align-items-center">
          <button id="btn" class="btn btn-primary" type="submit" disabled>
            <span class="spinner" aria-hidden="true"></span>
            <span class="btn-text">Detect Plate</span>
          </button>
          <a id="viewPlateLink" class="btn btn-outline-secondary disabled" href="#" aria-disabled="true">View Plate Record</a>
        </div>
      </form>

      <div id="result" class="mt-4" style="display:none;">
        <h6 class="fw-semibold mb-3">Result</h6>
        <div class="row g-4">
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-2">Original Image</h6>
                <img id="preview-original" src="" alt="Original" class="img-fluid rounded border">
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body">
                <h6 class="text-muted mb-2">Detected Plate</h6>
                <div id="plateBox" class="p-3 rounded border d-flex align-items-center justify-content-between">
                  <div>
                    <div class="text-muted small">Plate Text</div>
                    <div id="plateText" class="fs-4 fw-bold">—</div>
                    <div class="text-muted small mt-1">Confidence: <span id="conf">—</span></div>
                  </div>
                  <span id="existBadge" class="result-badge px-2 py-1 rounded">—</span>
                </div>

                <div class="mt-3" id="dbInfo" style="display:none;">
                  <div class="text-muted small mb-1">Database:</div>
                  <ul class="mb-0">
                    <li>Status: <strong id="dbStatus">—</strong></li>
                    <li>Linked Vehicles: <strong id="dbVehicles">0</strong></li>
                  </ul>
                </div>

                <div class="mt-3">
                  <a id="managePlateLink" href="plates.php" class="btn btn-sm btn-outline-primary">Manage Plates</a>
                  <a id="addVehicleLink" href="add-vehicle.php" class="btn btn-sm btn-outline-secondary ms-2">Add Vehicle</a>
                </div>

              </div>
            </div>
          </div>
        </div>        
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>

<script>
// Helper
 const qs  = (sel) => document.querySelector(sel);
  const qsa = (sel) => Array.from(document.querySelectorAll(sel));

// Elements
  const frm            = qs('#frm');
  const btn            = qs('#btn');
  const btnText        = btn?.querySelector('.btn-text');
  const spinner        = btn?.querySelector('.spinner');
  const imgInput       = qs('#img');
  const alertBox       = qs('#alert');
  const drop           = qs('#drop');
  const previewOriginal= qs('#preview-original');
  const displayImage   = qs('#displayImage');

  const resultWrap     = qs('#result');
  const plateTextEl    = qs('#plateText');
  const confEl         = qs('#conf');
  const existBadge     = qs('#existBadge');
  const dbInfo         = qs('#dbInfo');
  const dbStatus       = qs('#dbStatus');
  const dbVehicles     = qs('#dbVehicles');
  const viewPlateLink  = qs('#viewPlateLink');

let originalURL = '';

// Accessible toast/alert
function showAlert(type = 'info', message = '') {
  alertBox.className = `alert ${type}`; // replaces classes
  alertBox.textContent = message;
  alertBox.style.display = 'block';
  if (type !== 'loading') {
    setTimeout(() => { alertBox.style.display = 'none'; }, 4000);
  }
}

function setLoading(isLoading) {
  if (!btn) return;
  btn.disabled = isLoading;
  btn.classList.toggle('loading', isLoading);
  spinner.style.display = isLoading ? 'inline-block' : 'none';
  btnText.textContent = isLoading ? 'Detecting…' : 'Detect Plate';
}

function setOriginalPreview(file) {
  const url = URL.createObjectURL(file);
  originalURL = url;
  displayImage.src = url;
  previewOriginal.src = url;
  btn.disabled = false;
}

imgInput.addEventListener('change', (e) => {
  const file = e.target.files?.[0];
  if (!file) return;

  const valid = ['image/jpeg', 'image/png'];
  if (!valid.includes(file.type)) {
    showAlert('danger', 'Please upload a valid PNG or JPG.');
    imgInput.value = '';
    return;
  }
  if (file.size > 3 * 1024 * 1024) {
    showAlert('danger', 'Image size should be less than 3MB.');
    imgInput.value = '';
    return;
  }
  setOriginalPreview(file);
});

// Drag & drop
['dragenter', 'dragover'].forEach(evt => drop.addEventListener(evt, (e) => {
  e.preventDefault(); e.stopPropagation();
  drop.classList.add('drag');
}));
['dragleave', 'drop'].forEach(evt => drop.addEventListener(evt, (e) => {
  e.preventDefault(); e.stopPropagation();
  drop.classList.remove('drag');
}));

drop.addEventListener('drop', (e) => {
  const file = e.dataTransfer?.files?.[0];
  if (!file) return;
  imgInput.files = e.dataTransfer.files; // sync
  imgInput.dispatchEvent(new Event('change'));
});
drop.addEventListener('click', () => imgInput.click());

// Client-side compression (optional & modest)
async function compressImg(file) {
  const dataURL = await new Promise((resolve) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result);
    reader.readAsDataURL(file);
  });

  const img = await new Promise((resolve) => {
    const _img = new Image();
    _img.onload = () => resolve(_img);
    _img.src = dataURL;
  });

  const canvas = document.createElement('canvas');
  const ctx = canvas.getContext('2d');
  let { width, height } = img;
  const aspect = width / height;

  const maxW = 1000, maxH = 750;
  if (width > maxW || height > maxH) {
    if (width / maxW > height / maxH) {
      width = maxW; height = Math.round(maxW / aspect);
    } else {
      height = maxH; width = Math.round(maxH * aspect);
    }
  }

  canvas.width = width; canvas.height = height;
  ctx.drawImage(img, 0, 0, width, height);

  const blob = await new Promise((resolve) => canvas.toBlob(resolve, file.type, 0.9));
  return new File([blob], 'upload.' + (file.type === 'image/png' ? 'png' : 'jpg'), { type: file.type });
}

// Submit
frm.addEventListener('submit', async (e) => {
  e.preventDefault();

  if (!imgInput.files?.[0]) {
    showAlert('warning', 'Please upload an image first.');
    return;
  }

  setLoading(true);
  showAlert('loading', 'Detecting plate…');

  try {
    const compressed = await compressImg(imgInput.files[0]);
    const formData = new FormData();
    formData.append('action', 'detect_plate');
    formData.append('image', compressed, compressed.name);

    const res = await fetch('process-detection.php', { method: 'POST', body: formData });
    const json = await res.json();

    if (json.status === 'success') {
      resultWrap.style.display = 'block';
      plateTextEl.textContent = json.plate || '—';
      confEl.textContent = typeof json.confidence === 'number' ? (json.confidence * 100).toFixed(1) + '%' : '—';

      // existence badge + DB meta
      if (json.exists) {
        existBadge.textContent = 'FOUND';
        existBadge.classList.remove('result-miss');
        existBadge.classList.add('result-ok');
        dbInfo.style.display = 'block';
        dbStatus.textContent = (json.db?.status || 'unknown').toUpperCase();
        dbVehicles.textContent = json.db?.vehicles_count ?? 0;

        // Link to record
        if (json.db?.id) {
          viewPlateLink.href = 'view-plate.php?id=' + json.db.id;
          viewPlateLink.classList.remove('disabled');
          viewPlateLink.setAttribute('aria-disabled', 'false');
        }
      } else {
        existBadge.textContent = 'NOT IN DB';
        existBadge.classList.remove('result-ok');
        existBadge.classList.add('result-miss');
        dbInfo.style.display = 'none';
        viewPlateLink.href = '#';
        viewPlateLink.classList.add('disabled');
        viewPlateLink.setAttribute('aria-disabled', 'true');
      }

      showAlert('success', 'Detection complete.');
    } else {
      resultWrap.style.display = 'none';
      showAlert('danger', json.msg || 'Detection failed. Try a clearer image.');
      console.log(json);
    }
  } catch (err) {
    resultWrap.style.display = 'none';
    showAlert('danger', 'Network or server error. Please try again. ' + err.message);
  } finally {
    setLoading(false);
  }
});

// Init
(function init() {
  displayImage.src = 'assets/images/upload.png';
  if (spinner) spinner.style.display = 'none';
})();
</script>
