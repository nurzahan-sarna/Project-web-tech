<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ShopEase - Your Online Store</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/landing.css" rel="stylesheet">
 
</head>
<body>


<?php include 'navbar.php'; ?>


<!-- Hero Section -->
<section class="hero" style="padding-top: 70px;"> <!-- padding to avoid navbar overlap -->
  <div class="hero-content">
    <h1>Discover the Best Deals</h1>
    <p>Shop top-quality products at unbeatable prices</p>
    <a href="#products" class="btn btn-primary btn-lg mt-3">Shop Now</a>
  </div>
</section>

<!-- Featured Products -->
<section id="products" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Featured Products</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card product-card border-0 shadow-sm">
          <img src="https://source.unsplash.com/200x200/?laptop" class="card-img-top" alt="Laptop">
          <div class="card-body text-center">
            <h5 class="card-title fw-bold">Laptop</h5>
            <p class="text-muted">$799</p>
            <a href="#" class="btn btn-outline-primary w-100">Buy Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card product-card border-0 shadow-sm">
          <img src="https://source.unsplash.com/200x200/?headphones" class="card-img-top" alt="Headphones">
          <div class="card-body text-center">
            <h5 class="card-title fw-bold">Headphones</h5>
            <p class="text-muted">$199</p>
            <a href="#" class="btn btn-outline-primary w-100">Buy Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card product-card border-0 shadow-sm">
          <img src="https://source.unsplash.com/200x200/?watch" class="card-img-top" alt="Smart Watch">
          <div class="card-body text-center">
            <h5 class="card-title fw-bold">Smart Watch</h5>
            <p class="text-muted">$299</p>
            <a href="#" class="btn btn-outline-primary w-100">Buy Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card product-card border-0 shadow-sm">
          <img src="https://source.unsplash.com/200x200/?shoes" class="card-img-top" alt="Sneakers">
          <div class="card-body text-center">
            <h5 class="card-title fw-bold">Sneakers</h5>
            <p class="text-muted">$149</p>
            <a href="#" class="btn btn-outline-primary w-100">Buy Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container text-center">
    <p class="mb-2">&copy; 2025 ShopEase. All Rights Reserved.</p>
    <div>
      <a href="#" class="me-3">Facebook</a>
      <a href="#" class="me-3">Twitter</a>
      <a href="#">Instagram</a>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
