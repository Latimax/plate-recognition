<?php
$pageTitle = "About";
include "header.php";
?>

<!-- Page Header -->
<div class="container-xxl bg-primary page-header">
  <div class="container text-center">
    <h1 class="text-white animated zoomIn mb-3">About Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center">
        <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
        <li class="breadcrumb-item text-white active" aria-current="page">About</li>
      </ol>
    </nav>
  </div>
</div>

<!-- About Section -->
<div class="container-xxl bg-primary hero-header">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12 text-center text-lg-start">
        <p class="text-white pb-3 animated zoomIn">
          Welcome to the <strong>License Plate Recognition System (LPRS)</strong> – a smart computer vision solution designed to automatically detect, read, and verify vehicle license plate numbers using modern image processing and OCR techniques. <br><br>
          This system provides a reliable way to automate vehicle monitoring, enhance security checks, manage parking, and improve traffic surveillance by leveraging real-time data collection and recognition technology. <br><br>
          Our goal is to deliver an accurate, scalable, and efficient recognition system that adapts to different lighting and environmental conditions while maintaining high performance. <br><br>
          Developed as part of an academic research project, this platform showcases the integration of <strong>PHP (for backend and database management)</strong> and <strong>Python (for image processing and OCR)</strong> to create an end-to-end intelligent vision solution.
        </p>
        <a href="upload.php" class="btn btn-outline-light rounded-pill border-2 py-3 px-5 animated slideInRight">Try Demo</a>
      </div>
    </div>
  </div>
</div>
</div>
<!-- About End -->

<!-- Team / Project Contributors Start -->
<div class="container-xxl py-6">
  <div class="container">
    <div class="mx-auto text-center wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
      <div class="d-inline-block border rounded-pill text-primary px-4 mb-3">Project Team</div>
      <h2 class="mb-5">Meet the Supervisors & Developers</h2>
    </div>
    <div class="row g-4">

      <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="team-item text-center">
          <h5>Prof. Abdulwahab Lawal</h5>
          <p class="mb-4">Project Supervisor</p>
        </div>
      </div>

      <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="team-item text-center">
          <h5>Musa Mohammed Efugoga
</h5>
          <p class="mb-4">Lead Developer / Student Researcher<br><small>CST/22/IFT/00846
</small></p>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- Team End -->

<?php include "footer.php"; ?>
