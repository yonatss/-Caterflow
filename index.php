<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$registerError = $_SESSION['register_error'] ?? null;
unset($_SESSION['register_error']);

$registerSuccess = $_SESSION['register_success'] ?? null;
unset($_SESSION['register_success']);

$isLoggedIn = is_logged_in();
$csrfToken = csrf_token();
$indexCssPath = __DIR__ . '/assets/index.css';
$indexJsPath = __DIR__ . '/assets/index.js';
$indexCssVersion = is_file($indexCssPath) ? (string) filemtime($indexCssPath) : '1';
$indexJsVersion = is_file($indexJsPath) ? (string) filemtime($indexJsPath) : '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Caterflow — Premium Catering Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/index.css?v=<?php echo urlencode($indexCssVersion); ?>">
</head>
<body data-register-error="<?php echo $registerError ? '1' : '0'; ?>" data-login-error="<?php echo $loginError ? '1' : '0'; ?>" data-register-success="<?php echo $registerSuccess ? '1' : '0'; ?>">

<!-- NAV -->
<nav>
  <a class="nav-logo" href="index.php#home" aria-label="Go to home section">
    <img class="nav-logo-mark" src="assets/caterflow-logo.svg" alt="" aria-hidden="true">
    <span class="nav-logo-word">Caterflow</span>
  </a>
  <ul class="nav-links">
    <li><a href="#home">Homepage</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#testimonials">Blog</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="#events">Document</a></li>
    <li><a href="#quote">Pricing</a></li>
  </ul>
  <?php if ($isLoggedIn): ?>
    <a class="nav-cta" href="dashboard.php">Dashboard</a>
  <?php else: ?>
    <button class="nav-cta js-open-login" id="openLoginModal" type="button">Book Catering</button>
  <?php endif; ?>
</nav>

<main class="landing-shell">
  <!-- HERO -->
  <section class="hero" id="home">
    <h1 class="hero-title">Caterflow</h1>
    <div class="hero-layout">
      <div class="hero-side-note">
        <div class="hero-arrow" aria-hidden="true">↓</div>
        <p>From elegant weddings to corporate gatherings and private parties, we deliver flavorful experiences tailored to your vision.</p>
      </div>
      <figure class="hero-card hero-card-small">
        <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=900&q=80" alt="Plated fish dish" loading="lazy">
      </figure>
      <figure class="hero-card hero-card-tall">
        <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=900&q=80" alt="Chef plating pasta" loading="lazy">
      </figure>
      <figure class="hero-card hero-card-small second">
        <img src="assets/hero-dumplings.jpg" alt="Dumplings on a plate" loading="lazy">
      </figure>
    </div>
    <div class="hero-divider">
      <span></span>
      <a href="#events">Explore Now</a>
    </div>
  </section>

  <!-- EVENTS -->
  <section class="events-section" id="events">
    <div class="section-heading center">
      <h2>Events</h2>
      <p>From intimate gatherings to grand celebrations, our catering menus are tailored for every occasion.</p>
    </div>
    <div class="event-grid">
      <article class="event-card">
        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1000&q=80" alt="Corporate catering table" loading="lazy">
        <h3>Corporate Events</h3>
        <p>Freshly curated menus designed to impress your team, clients, and guests at scale.</p>
      </article>
      <article class="event-card">
        <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1000&q=80" alt="Private dining plate" loading="lazy">
        <h3>Private Events</h3>
        <p>Bespoke tasting menus and hospitality service for private dinners and milestone gatherings.</p>
      </article>
    </div>
    <div class="section-button-row">
      <a href="#quote">View Menu</a>
    </div>
  </section>

  <!-- ABOUT GRID -->
  <section class="about-grid" id="about">
    <div class="about-cell text-cell">
      <h3>Custom-Crafted for<br>Every Occasion</h3>
      <p>No two events are alike. We work closely with you to design a culinary experience that reflects your vision, your preferences, and your guests.</p>
    </div>
    <div class="about-cell image-cell">
      <img src="https://images.unsplash.com/photo-1541544741938-0af808871cc0?w=1000&q=80" alt="Canape tray" loading="lazy">
    </div>
    <div class="about-cell image-cell">
      <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=1000&q=80" alt="Bowl dish" loading="lazy">
    </div>
    <div class="about-cell text-cell">
      <h3>Flavor-First Philosophy</h3>
      <p>We believe great events start with great food. Fresh ingredients, balanced menus, and beautiful presentation create memorable experiences every time.</p>
    </div>
  </section>

  <!-- HERO BANNER -->
  <section class="banner-cta" id="quote">
    <div class="banner-overlay"></div>
    <div class="banner-content">
      <h2>Delicious Moments, Seamlessly Served</h2>
      <a href="#contact">Get a Quote</a>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="testimonial-section" id="testimonials">
    <h2>Client Testimonials</h2>
    <div class="testimonial-grid">
      <article>
        <p>“The food was absolutely amazing, and the service was flawless from start to finish.”</p>
        <strong>Alison Khan</strong>
        <span>Wedding Client</span>
      </article>
      <article>
        <p>“Professional, delicious, and completely stress free. Exactly what we needed for our company event.”</p>
        <strong>Sarah Moore</strong>
        <span>Event Planner</span>
      </article>
      <article>
        <p>“Our guests kept talking about the menu all night. Everything looked and tasted incredible.”</p>
        <strong>Robert Smith</strong>
        <span>Private Client</span>
      </article>
    </div>
  </section>

  <!-- IMAGE STRIP -->
  <section class="image-strip" aria-label="Catering gallery">
    <img src="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?w=700&q=80" alt="Dessert tray" loading="lazy">
    <img src="https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=700&q=80" alt="Breakfast toast" loading="lazy">
    <img src="https://images.unsplash.com/photo-1517244683847-7456b63c5969?w=700&q=80" alt="Dessert plating" loading="lazy">
    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=700&q=80" alt="Wrap sandwich" loading="lazy">
  </section>

  <!-- CONTACT -->
  <section class="contact-quote" id="contact">
    <h2>Contact Us for a Quote</h2>
    <p>We’d love to hear about your event. Share a few details and our team will create a custom catering proposal crafted to your needs.</p>
    <?php if ($isLoggedIn): ?>
      <a class="contact-cta" href="dashboard.php">Open Dashboard</a>
    <?php else: ?>
      <button class="contact-cta js-open-login" type="button">Request A Quote</button>
    <?php endif; ?>
  </section>
</main>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <a class="footer-brand" href="index.php#home" aria-label="Back to home">
        <img class="footer-brand-mark" src="assets/caterflow-logo.svg" alt="" aria-hidden="true">
        <span>Caterflow</span>
      </a>
      <p>From elegant weddings to corporate gatherings, we craft extraordinary dining experiences tailored to your vision.</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#events">Events</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <ul>
        <li>+63 917 000 1234</li>
        <li>hello@caterflow.com</li>
        <li>Naga City, Camarines Sur</li>
      </ul>
    </div>
    <div>
      <h4>Subscribe</h4>
      <form class="footer-subscribe" action="#" method="post">
        <input type="email" placeholder="Email address" aria-label="Email address">
        <button type="button">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="footer-copy">Copyright © 2026 Caterflow</div>
</footer>

<div id="loginModal" class="login-modal" aria-hidden="true">
  <div class="login-dialog" role="dialog" aria-modal="true" aria-label="Login">
    <div class="login-head">
      <div class="login-title">LOGIN</div>
      <button id="closeLoginModal" class="login-close" type="button">Close</button>
    </div>
    <div class="login-sub">Use your account credentials to open your workspace dashboard.</div>

    <?php if ($loginError): ?>
      <div class="login-error"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($registerSuccess): ?>
      <div class="login-success"><?php echo htmlspecialchars($registerSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form class="login-form" action="authenticate.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

      <div class="form-field">
        <label for="loginEmail">Username or Email</label>
        <div class="field-input-wrap">
          <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="3.75" y="5.25" width="16.5" height="13.5" rx="2.4" stroke="currentColor" stroke-width="1.5"/>
            <path d="M5.5 7L12 12L18.5 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <input id="loginEmail" name="login_id" type="text" required placeholder="Username or email">
        </div>
      </div>

      <div class="form-field">
        <label for="loginPassword">Password</label>
        <div class="password-wrap field-input-wrap">
          <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M8 10V8.25C8 5.9 9.9 4 12.25 4C14.6 4 16.5 5.9 16.5 8.25V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <rect x="5.25" y="10" width="14" height="10" rx="2.4" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="12.25" cy="14.8" r="1.2" fill="currentColor"/>
          </svg>
          <input id="loginPassword" name="password" type="password" required placeholder="Enter your password">
          <button id="toggleLoginPassword" class="toggle-password" type="button">Show</button>
        </div>
      </div>

      <button class="login-submit" type="submit">Login</button>
    </form>

    <div class="login-switch">
      New client? <button id="openRegisterModal" type="button">Create customer account</button>
    </div>

  </div>
</div>

<div id="registerModal" class="login-modal" aria-hidden="true">
  <div class="login-dialog" role="dialog" aria-modal="true" aria-label="Customer registration">
    <div class="login-head">
      <div class="login-title">Register</div>
      <button id="closeRegisterModal" class="login-close" type="button">Close</button>
    </div>
    <div class="login-sub">Create a customer account for bookings and invoices using a username or email.</div>

    <?php if ($registerError): ?>
      <div class="login-error"><?php echo htmlspecialchars($registerError, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form class="login-form" action="register_customer.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

      <label for="registerName">Full Name</label>
      <input id="registerName" name="full_name" type="text" required>

      <label for="registerEmail">Username or Email</label>
      <input id="registerEmail" name="username" type="text" required>

      <label for="registerPassword">Password</label>
      <div class="password-wrap">
        <input id="registerPassword" name="password" type="password" minlength="8" required>
        <button id="toggleRegisterPassword" class="toggle-password" type="button">Show</button>
      </div>

      <label for="registerConfirmPassword">Confirm Password</label>
      <div class="password-wrap">
        <input id="registerConfirmPassword" name="confirm_password" type="password" minlength="8" required>
        <button id="toggleRegisterConfirmPassword" class="toggle-password" type="button">Show</button>
      </div>

      <button class="login-submit" type="submit">Create Customer Account</button>
    </form>

    <div class="login-switch">
      Already have an account? <button id="openLoginFromRegister" type="button">Login here</button>
    </div>
  </div>
</div>

<div id="videoModal" class="video-modal" aria-hidden="true">
  <div class="video-modal-dialog" role="dialog" aria-modal="true" aria-label="Catering management video demo">
    <div class="video-modal-header">
      <div class="video-modal-title">Catering Management Demo</div>
      <button id="closeVideoModal" class="video-modal-close" type="button" aria-label="Close video">Close</button>
    </div>
    <div class="video-frame-wrap">
      <video
        id="demoVideo"
        class="video-frame"
        controls
        autoplay
        muted
        playsinline
        preload="metadata"
        poster="https://images.unsplash.com/photo-1555244162-803834f70033?w=1280&q=80"
      >
        <source src="https://cdn.coverr.co/videos/coverr-serving-food-1579/1080p.mp4" type="video/mp4">
        <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
    <div class="video-modal-actions">
      <a class="video-fallback-link" href="#features">View Features</a>
    </div>
  </div>
</div>

<script src="assets/index.js?v=<?php echo urlencode($indexJsVersion); ?>"></script>
</body>
</html>