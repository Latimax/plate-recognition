<?php
$pageTitle = "Home";
include "header.php";
?>
<!-- Hero Start -->
<div class="container-xxl bg-primary hero-header">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 text-center text-lg-start">
        <h1 class="text-white mb-4 animated zoomIn">Automatic License Plate Recognition</h1>
        <p class="text-white pb-3 animated zoomIn">
          Detect, read, and verify vehicle plate numbers in seconds. Upload images or connect a live camera feed—our computer vision pipeline extracts plate text and checks it against your database for security, tolling, parking, and access control.
        </p>
        <a href="about.php" class="btn btn-outline-light rounded-pill border-2 py-3 px-5 animated slideInRight me-2">Learn More</a>
        <a href="admin" class="btn btn-light rounded-pill py-3 px-5 animated slideInRight">Dashboard</a>
      </div>
      <div class="col-lg-6 text-center text-lg-start">
        <img class="img-fluid animated zoomIn" src="assets/img/hero-lpr.png" alt="License Plate Recognition">
      </div>
    </div>
  </div>
</div>
</div>
<!-- Hero End -->

<!-- About Start -->
<div class="container-xxl pb-6">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 wow zoomIn" data-wow-delay="0.1s">
        <img class="img-fluid" src="assets/img/about-lpr.png" alt="ALPR Overview">
      </div>
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="d-inline-block border rounded-pill text-primary px-4 mb-3">About the System</div>
        <h2 class="mb-4">Fast, Accurate Plate Reading with OCR + Computer Vision</h2>
        <p class="mb-4">
          Our ALPR engine localizes the license plate region, segments characters, and applies OCR to return the plate text with a confidence score. Results are stored and verified against watchlists/whitelists to trigger real-time alerts and analytics.
        </p>
        <div class="row g-3 mb-4">
          <div class="col-12 d-flex">
            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
              <i class="fa fa-camera text-white"></i>
            </div>
            <div class="ms-4">
              <h6>Image & Live Streams</h6>
              <span>Upload photos or hook up RTSP/USB cameras for continuous monitoring.</span>
            </div>
          </div>
          <div class="col-12 d-flex">
            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
              <i class="fa fa-database text-white"></i>
            </div>
            <div class="ms-4">
              <h6>Verification & Storage</h6>
              <span>Store sightings, link to plate records, and verify against whitelist/blacklist/watchlist.</span>
            </div>
          </div>
        </div>
     </div>
    </div>
  </div>
</div>
<!-- About End -->

<!-- Features / Services Start -->
<div class="container-xxl py-6">
  <div class="container">
    <div class="mx-auto text-center wow fadeInUp" data-wow-delay="0.1s" style="max-width: 720px;">
      <div class="d-inline-block border rounded-pill text-primary px-4 mb-3">Key Capabilities</div>
      <h2 class="mb-5">What the System Delivers</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-bullseye fa-2x"></i>
            </div>
            <a class="service-btn" href="docs.php#detection">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">Plate Detection</h5>
            <span>Localizes plate regions using vision heuristics or deep models, even under glare and skew.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-font fa-2x"></i>
            </div>
            <a class="service-btn" href="docs.php#ocr">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">OCR & Normalization</h5>
            <span>Reads characters with OCR, normalizes (A–Z / 0–9), and outputs a confidence score.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-check-circle fa-2x"></i>
            </div>
            <a class="service-btn" href="docs.php#verification">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">Verification & Alerts</h5>
            <span>Instantly flags matches on blacklist/watchlist and can notify via email/SMS/webhooks.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-search fa-2x"></i>
            </div>
            <a class="service-btn" href="admin/">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">Dashboard & Search</h5>
            <span>Filter sightings by plate, time, camera, or location; review images and confidence.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-lock fa-2x"></i>
            </div>
            <a class="service-btn" href="about.php">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">Privacy & Security</h5>
            <span>Role-based access, audit logs, and data retention controls to protect sensitive records.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
        <div class="service-item rounded h-100">
          <div class="d-flex justify-content-between">
            <div class="service-icon">
              <i class="fa fa-plug fa-2x"></i>
            </div>
            <a class="service-btn" href="about.php">
              <i class="fa fa-link fa-2x"></i>
            </a>
          </div>
          <div class="p-5">
            <h5 class="mb-3">API Integration</h5>
            <span>REST endpoints for uploading frames, reading results, and syncing plate registries.</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- Features / Services End -->

<!-- How It Works Start -->
<div class="container-xxl py-6">
  <div class="container">
    <div class="mx-auto text-center wow fadeInUp" data-wow-delay="0.1s" style="max-width: 720px;">
      <div class="d-inline-block border rounded-pill text-primary px-4 mb-3">Pipeline</div>
      <h2 class="mb-5">How It Works</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-3 text-center wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-item rounded h-100 p-4">
          <div class="service-icon mb-3"><i class="fa fa-upload fa-2x"></i></div>
          <h6>1. Capture</h6>
          <p class="mb-0">Upload an image or stream frames from a camera.</p>
        </div>
      </div>
      <div class="col-md-3 text-center wow fadeInUp" data-wow-delay="0.2s">
        <div class="service-item rounded h-100 p-4">
          <div class="service-icon mb-3"><i class="fa fa-object-ungroup fa-2x"></i></div>
          <h6>2. Detect</h6>
          <p class="mb-0">Localize the plate region in the frame.</p>
        </div>
      </div>
      <div class="col-md-3 text-center wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-item rounded h-100 p-4">
          <div class="service-icon mb-3"><i class="fa fa-font fa-2x"></i></div>
          <h6>3. Read</h6>
          <p class="mb-0">OCR extracts alphanumeric characters with confidence.</p>
        </div>
      </div>
      <div class="col-md-3 text-center wow fadeInUp" data-wow-delay="0.4s">
        <div class="service-item rounded h-100 p-4">
          <div class="service-icon mb-3"><i class="fa fa-database fa-2x"></i></div>
          <h6>4. Verify</h6>
          <p class="mb-0">Normalize, store, and match against your plate database.</p>
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="about.php" class="btn btn-outline-primary rounded-pill py-3 px-5 d-none">Hidden legacy link</a>
      <a href="admin/" class="btn btn-primary rounded-pill py-3 px-5">Start Recognizing</a>
    </div>
  </div>
</div>
<!-- How It Works End -->

<!-- Tech / Team (repurposed) Start -->
<div class="container-xxl py-6">
  <div class="container">
    <div class="mx-auto text-center wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
      <div class="d-inline-block border rounded-pill text-primary px-4 mb-3">Stack</div>
      <h2 class="mb-5">Under the Hood</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="team-item text-center p-4">
          <h5>PHP + MySQL</h5>
          <p class="mb-4">API, dashboard, and data storage.</p>
          <img class="img-fluid rounded-circle w-100 mb-4" src="assets/img/php.png" alt="">
        </div>
      </div>
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="team-item text-center p-4">
          <h5>Python (OpenCV + OCR)</h5>
          <p class="mb-4">Plate detection and character recognition.</p>
          <img class="img-fluid rounded-circle w-100 mb-4" src="assets/img/python.png" alt="">
        </div>
      </div>
      <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
        <div class="team-item text-center p-4">
          <h5>Realtime Alerts</h5>
          <p class="mb-4">Watchlist/blacklist matches and webhooks.</p>
          <img class="img-fluid rounded-circle w-100 mb-4" src="assets/img/alert.png" alt="">
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Tech / Team End -->

<?php include "footer.php"; ?>
