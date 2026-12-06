<?php
require 'includes/db.php';
$page_title = 'Dog Haircuts & Pricing | Perfect Paws Dog Grooming';
$page_desc  = 'View our dog haircut styles and prices — Teddy Bear Cuts, Puppy Cuts, Bath & Blow Dry, Nail Trimming, and more.';
include 'includes/header.php';

$services = $conn->query("SELECT * FROM services ORDER BY recommended DESC, id ASC");
?>
<section class="page-title"><h1>Our Grooming Styles &amp; Prices</h1></section>
<section class="page-description">
  <p>We offer a wide variety of grooming services designed to keep your dog looking and feeling their best.
     All packages use pet-safe products and gentle handling.</p>
</section>
<section class="services-container">
<?php while ($s = $services->fetch_assoc()): ?>
  <div class="service-card">
    <?php if ($s['recommended']): ?>
      <div class="recommended-badge">⭐ Recommended</div>
    <?php endif; ?>
    <img src="images/<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
    <h2><?= htmlspecialchars($s['name']) ?></h2>
    <p><?= htmlspecialchars($s['description']) ?></p>
    <div class="price">₱<?= number_format($s['price']) ?></div>
    <a href="book.php?service=<?= (int)$s['id'] ?>" class="btn-book">Book This Service</a>
  </div>
<?php endwhile; ?>
</section>
<?php include 'includes/footer.php'; ?>