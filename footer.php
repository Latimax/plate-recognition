<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 wow fadeIn" data-wow-delay="0.1s" style="margin-top: 6rem;">
  <div class="container py-5">
    <div class="row g-5">
      <div class="col-md-6 col-lg-3">
        <h5 class="text-white mb-4">Quick Links</h5>
        <a class="btn btn-link" href="index.php">Home</a>
        <a class="btn btn-link" href="about.php">About Us</a>
      </div>

      <div class="col-md-6 col-lg-3">
        <h5 class="text-white mb-4"><?php echo $site_setting['site_name']; ?></h5>
        <p class="text-justify">
          <?php echo $site_setting['site_name']; ?> is an intelligent License Plate Recognition system that detects, reads, and verifies vehicle numbers for security, traffic, and automation purposes.
        </p>
        <p>Supervised by: Prof. Abdulwahab Lawal</p>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="copyright">
      <div class="row">
        <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
          &copy; <a class="border-bottom" href="#"><?php echo $site_setting['site_name']; ?></a>, All Rights Reserved.
          Designed By <a class="border-bottom" href="">Musa Mohammed Efugoga - CST/22/IFT/00846</a>
        </div>
        <div class="col-md-4 text-center text-md-end">
          <div class="footer-menu">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/lib/wow/wow.min.js"></script>
<script src="assets/lib/easing/easing.min.js"></script>
<script src="assets/lib/waypoints/waypoints.min.js"></script>
<script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="assets/js/main.js"></script>
</body>
</html>
