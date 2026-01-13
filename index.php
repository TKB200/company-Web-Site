<?php
$siteTitle = 'CMPANY — Corporate Solutions';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($siteTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"><?= htmlspecialchars($siteTitle) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#news">News</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero text-white text-center d-flex align-items-center">
  <div class="container">
    <h1 class="display-5">Professional Corporate Services</h1>
    <p class="lead">Reliable solutions in insurance, consulting and customer service.</p>
    <a href="#contact" class="btn btn-primary btn-lg">Get In Touch</a>
  </div>
</header>

<main class="container my-5">
  <section id="services" class="mb-5">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Insurance Solutions</h5>
            <p class="card-text">Comprehensive products for individuals and businesses.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Consulting</h5>
            <p class="card-text">Strategy and operational consulting to optimize performance.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Customer Services</h5>
            <p class="card-text">24/7 support and claims processing services.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="news" class="mb-5">
    <h2 class="h4 mb-3">Latest News</h2>
    <div class="list-group">
      <a href="#" class="list-group-item list-group-item-action">Company announces new digital platform</a>
      <a href="#" class="list-group-item list-group-item-action">Quarterly report: growth across sectors</a>
    </div>
  </section>

  <section id="contact" class="mb-5">
    <h2 class="h4 mb-3">Contact Us</h2>
    <?php if(isset($_GET['success'])): ?>
      <div class="alert alert-success">Message sent — thank you.</div>
    <?php endif; ?>
    <form id="contactForm" action="contact.php" method="post" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input name="name" required class="form-control" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input name="email" type="email" required class="form-control" />
      </div>
      <div class="col-12">
        <label class="form-label">Message</label>
        <textarea name="message" rows="5" required class="form-control"></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Send Message</button>
      </div>
    </form>
  </section>
</main>

<footer class="bg-light py-4">
  <div class="container text-center">
    <small>&copy; <?= date('Y') ?> <?= htmlspecialchars($siteTitle) ?>. All rights reserved.</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>