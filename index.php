<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TruthShield</title>
<link rel="stylesheet" href="style.css">

<style>
/* ✅ FIX CLICK ISSUE */
.slide-bg {
  pointer-events: none !important;
}

.slider-track {
  pointer-events: auto;
}

.slide-content,
.nav,
.header-auth,
a,
button {
  pointer-events: auto !important;
  position: relative;
  z-index: 10;
}

/* keep header always clickable */
.header {
  position: relative;
  z-index: 100;
}
/* 🔥 FINAL CLICK FIX */
.slider-track,
.slide-bg {
  pointer-events: none !important;
}

.slide-content,
.slide-content a,
.nav,
.header-auth,
.header,
a,
button {
  pointer-events: auto !important;
  position: relative;
  z-index: 9999 !important;
}
/* FIX HEADER CLICK ISSUE */
.header {
  position: relative;
  z-index: 9999 !important;
}

.header-inner {
  position: relative;
  z-index: 9999 !important;
}

.nav,
.header-auth {
  position: relative;
  z-index: 9999 !important;
}
.hero {
  position: relative;
  z-index: 1 !important;
}
</style>

</head>

<body>

<header class="header">
<div class="header-inner">

<a href="index.php" class="logo">
<div class="logo-icon">TS</div>
TruthShield
</a>

<nav class="nav">
<a href="index.php" class="active">Home</a>
<a href="about.html">About</a>
<a href="how-it-works.html">How It Works</a>
<a href="verify.html">Verify</a>
<a href="contact.html">Contact</a>
<a href="faq.html">FAQ</a>
</nav>

<div class="header-auth">
<?php if(isset($_SESSION['user'])): ?>
<span class="user-greeting">👤 <?php echo $_SESSION['user']; ?></span>

<!-- ❌ removed profile (you don’t have file) -->
<a href="logout.php" class="btn btn-login">Logout</a>

<?php else: ?>
<a href="login.php" class="btn btn-login">Login</a>
<a href="register.php" class="btn btn-register">Register</a>
<?php endif; ?>
</div>

</div>
</header>

<!-- HERO -->
<section class="hero">
<div class="slider-track">

<div class="slide">
<div class="slide-bg"></div>
<div class="slide-content">
<h1>Government-Integrated AI Security</h1>
<p>Seamlessly integrated with government agencies to authenticate official communications.</p>
<a href="verify.html" class="btn btn-primary">View Dashboard</a>
</div>
</div>

</div>
</section>

</body>
</html>