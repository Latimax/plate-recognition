<!-- Sidebar Start -->
<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="./index.php" class="text-nowrap logo-img">
        <img src="../assets/img/logo-light.png" alt="Logo" />
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>

    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      <ul id="sidebarnav">
        <!-- Main -->
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
          <span class="hide-menu">MAIN</span>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Dashboard' ? 'active' : ''; ?>" href="./index.php" aria-expanded="false">
            <span><iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Detection' ? 'active' : ''; ?>" href="detection.php" aria-expanded="false">
            <span><iconify-icon icon="solar:cloud-upload-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Detection</span>
          </a>
        </li>

       
        <!-- Data -->
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
          <span class="hide-menu">DATA</span>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Plates' ? 'active' : ''; ?>" href="plates.php" aria-expanded="false">
            <span><iconify-icon icon="cuida:number-outline" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Plates</span>
          </a>
        </li>

     
        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Vehicles' ? 'active' : ''; ?>" href="vehicles.php" aria-expanded="false">
            <span><iconify-icon icon="la:car" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Vehicles</span>
          </a>
        </li>


        <!-- Management -->
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
          <span class="hide-menu">MANAGEMENT</span>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Users' ? 'active' : ''; ?>" href="users.php" aria-expanded="false">
            <span><iconify-icon icon="solar:users-group-two-rounded-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Users</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'Settings' ? 'active' : ''; ?>" href="settings.php" aria-expanded="false">
            <span><iconify-icon icon="solar:settings-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Settings</span>
          </a>
        </li>

        <!-- Account -->
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
          <span class="hide-menu">ACCOUNT</span>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link <?php echo $pageTitle == 'My Profile' ? 'active' : ''; ?>" href="./my-profile.php" aria-expanded="false">
            <span><iconify-icon icon="solar:user-circle-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">My Profile</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link" href="?logout=true" aria-expanded="false">
            <span><iconify-icon icon="solar:logout-bold-duotone" class="fs-6"></iconify-icon></span>
            <span class="hide-menu">Logout</span>
          </a>
        </li>
      </ul>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>
<!-- Sidebar End -->

<?php include 'navbar.php'; ?>
