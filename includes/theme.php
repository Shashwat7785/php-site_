<?php
declare(strict_types=1);

function theme_header(array $page = []): void
{
  $title = $page['title'] ?? 'Sukrida – Elderly Care Like Family';
  $description = $page['description'] ?? 'Sukrida provides compassionate, professional elderly care services.';
  $activeNav = $page['active_nav'] ?? 'home';
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>" />
  <link rel="stylesheet" href="css/vendor/bootstrap.min.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom py-2">
  <div class="container">

    <!-- Logo -->
    <a href="index.php" class="navbar-brand">
      <img src="images/sukrida-logo-1.png"
           alt="Sukrida Home & Elder Care"
           class="navbar-logo">
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler border-0 shadow-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navMenu"
            aria-controls="navMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navMenu">

      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link-custom <?= $activeNav === 'home' ? 'active' : '' ?>"
             href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link-custom <?= $activeNav === 'about' ? 'active' : '' ?>"
             href="about.php">About Us</a>
        </li>

        <li class="nav-item">
          <a class="nav-link-custom <?= $activeNav === 'services' ? 'active' : '' ?>"
             href="services.php">Services</a>
        </li>

        <li class="nav-item">
          <a class="nav-link-custom <?= $activeNav === 'resources' ? 'active' : '' ?>"
             href="resources.php">Resources</a>
        </li>

        <li class="nav-item">
          <a class="nav-link-custom <?= $activeNav === 'contact' ? 'active' : '' ?>"
             href="contact.php">Contact</a>
        </li>

        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
          <a class="btn nav-btn"
             href="booking.php">
             Book Consultation
          </a>
        </li>

      </ul>

    </div>
  </div>
</nav>
<style>
    /* NAVBAR */
  .navbar-custom {
      background: #fff;
      border-bottom: 1px solid #eee;
      position: sticky;
      top: 0;
      z-index: 1000;
  }

  /* LOGO */
  .navbar-logo {
      height: 52px;
      width: auto;
  }

  /* NAV LINKS */
  .nav-link-custom {
      display: inline-block;
      padding: 10px 18px;
      color: #1f2937;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s ease;
      position: relative;
  }

  .nav-link-custom:hover {
      color: #4a73c9;
  }

  .nav-link-custom.active {
      color: #4a73c9;
  }

  .nav-link-custom.active::after {
      content: '';
      position: absolute;
      left: 18px;
      bottom: 4px;
      width: calc(100% - 36px);
      height: 2px;
      background: #4a73c9;
      border-radius: 10px;
  }

  /* CTA BUTTON */
  .nav-btn {
      background: #4a73c9;
      color: white;
      padding: 12px 22px;
      border-radius: 50px;
      font-weight: 600;
      transition: 0.3s ease;
  }

  .nav-btn:hover {
      background: #355bb0;
      color: white;
  }

  /* TOGGLER */
  .navbar-toggler {
      padding: 4px 8px;
  }

  /* MOBILE MENU */
  @media (max-width: 991px) {

      .navbar-collapse {
          background: white;
          margin-top: 15px;
          padding: 18px;
          border-radius: 16px;
          box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      }

      .navbar-nav {
          align-items: flex-start !important;
      }

      .nav-link-custom {
          width: 100%;
          padding: 14px 10px;
      }

      .nav-btn {
          width: 100%;
          text-align: center;
          margin-top: 10px;
      }
  }
</style>

<?php
  if (isset($page['breadcrumb']) && is_array($page['breadcrumb'])) {
    ?>
<!-- PAGE HEADER -->
<div class="page-header">
  <div class="container">
    <!-- <nav aria-label="breadcrumb">
      <ol class="breadcrumb-custom">
        <?php foreach ($page['breadcrumb'] as $crumb): ?>
          <li><?php if (isset($crumb['url'])): ?><a href="<?= htmlspecialchars($crumb['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?></a><?php else: ?><?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?><?php endif; ?></li>
          <?php if ($crumb !== end($page['breadcrumb'])): ?><li class="breadcrumb-sep">›</li><?php endif; ?>
        <?php endforeach; ?>
      </ol>
    </nav> -->
    <h1 class="mt-2"><?= htmlspecialchars($page['page_title'] ?? 'Page', ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if (isset($page['page_subtitle'])): ?>
      <p style="color:var(--text-light);max-width:560px;margin-top:.5rem;"><?= htmlspecialchars($page['page_subtitle'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
  </div>
</div>
    <?php
  }
}

function theme_footer(): void
{
  ?>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-4">
        <div class="footer-brand">
          <img src="images/sukrida-logo-1.png" alt="Sukrida Home & Elder Care" class="footer-logo">
        </div>
        <p>Compassionate elderly care services that help seniors live with dignity, comfort and joy.</p>
        <div class="social-links">
          <a href="#" class="social-btn"><svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
          <a href="#" class="social-btn"><svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg></a>
          <a href="#" class="social-btn"><svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" fill="none" stroke="white" stroke-width="2"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke="white" stroke-width="2"/></svg></a>
        </div>
      </div>
      <div class="col-sm-6 col-lg-2">
        <div class="footer-heading">Quick Links</div>
        <ul class="footer-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="resources.php">Resources</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="booking.php">Book Now</a></li>
        </ul>
      </div>
      <div class="col-sm-6 col-lg-2">
        <div class="footer-heading">Services</div>
        <ul class="footer-links">
          <li><a href="services.php">Personal Care</a></li>
          <li><a href="services.php">Medical Support</a></li>
          <li><a href="services.php">Companionship</a></li>
          <li><a href="services.php">Homemaking</a></li>
          <li><a href="services.php">Transportation</a></li>
          <li><a href="services.php">Dementia Care</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <div class="footer-heading">Contact Us</div>
        <div class="footer-contact-item">
          <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          <span>123, Elderly Care Lane, Bengaluru, Karnataka 560001</span>
        </div>
        <div class="footer-contact-item">
          <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
          <a href="tel:+918000000000" style="color:rgba(255,255,255,.6)">+91 80 0000 0000</a>
        </div>
        <div class="footer-contact-item">
          <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          <a href="mailto:care@sukrida.com" style="color:rgba(255,255,255,.6)">care@sukrida.com</a>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom mt-5">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
      <span>&copy; <?php echo date("Y"); ?> Sukrida. All rights reserved.</span>
      <span><a href="#">Privacy Policy</a> &nbsp;|&nbsp; <a href="#">Terms of Service</a></span>
    </div>
  </div>
</footer>

<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <svg viewBox="0 0 24 24"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/></svg>
</button>

<script src="js/vendor/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
  <?php
}
