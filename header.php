<!DOCTYPE html>
<html lang="en">
<head>
<?php 
include('Database.php');
$db = new Database();
session_start();
$site_setting = $db->read("setting", "WHERE id=1");

// sensible defaults if not set
$siteName = $site_setting['site_name'] ?? 'ALPR System';
$metaDesc = $site_setting['meta_description'] ?? 'Automatic License Plate Recognition: detect, read, and verify vehicle plates using OCR + computer vision.';
$metaKeywords = $site_setting['meta_keywords'] ?? 'ALPR, LPR, license plate, OCR, computer vision, OpenCV, parking, security, tolling';
$pageTitle = $pageTitle ?? 'Home';
?>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($siteName); ?> - <?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($metaDesc); ?>">
  <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords); ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo htmlspecialchars($siteName.' - '.$pageTitle); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($metaDesc); ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>">

  <!-- Favicon -->
  <link href="assets/img/favicon.png" sizes="32x32" rel="icon">
  <link href="assets/img/favicon.png" rel="apple-touch-icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="assets/css/all.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="index.php" class="navbar-brand p-0">
                    <h1 class="m-0"><?php echo $site_setting['site_name']; ?></h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.php" class="nav-item nav-link <?php echo $pageTitle == "Home" ? 'active' : ''; ?>">Home</a>
                        <a href="about.php" class="nav-item nav-link <?php echo $pageTitle == "About" ? 'active' : ''; ?>">About Us</a>
                   </div>
                    <a href="admin/" class="btn btn-light rounded-pill text-primary py-2 px-4 ms-lg-5"><?php echo isset($_SESSION['admin']) ? 'Dashboard' : 'Sign In' ?></a>
                </div>
            </nav>
