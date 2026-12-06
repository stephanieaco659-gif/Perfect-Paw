<?php
require 'includes/db.php';
$page_title = 'Online Booking | Perfect Paws Dog Grooming';
$page_desc  = 'Book your dog\'s grooming appointment online at Perfect Paws in Balasan, Iloilo.';
include 'includes/header.php';

$services = $conn->query("SELECT id, name, price FROM services ORDER BY id ASC");
$preselect = isset($_GET['service']) ? (int)$_GET['service'] : 0;
$msg = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<section class="page-title"><h1>Book an Appointment</h1></section>
<section class="page-description">
  <p>Fill out the form below, choose your preferred date and service, and submit. We'll review and
     contact you shortly to confirm. Please arrive 10 minutes before your appointment.</p>
</section>

<section class="booking-container">
  <?php if ($msg): ?>
    <div class="alert alert-<?= $msg['type'] ?>"><?= htmlspecialchars($msg['text']) ?></div>
  <?php endif; ?>

  <form action="process_booking.php" method="POST" id="bookingForm">
    <div class="form-group">
      <label for="owner_name">Your Name *</label>
      <input type="text" id="owner_name" name="owner_name" required maxlength="100">
    </div>
    <div class="form-group">
      <label for="phone">Contact Number *</label>
      <input type="tel" id="phone" name="phone" required maxlength="30"
             pattern="[0-9+\-\s]{7,30}" placeholder="e.g. 09456814053">
    </div>
    <div class="form-group">
      <label for="email">Email (optional)</label>
      <input type="email" id="email" name="email" maxlength="100">
    </div>
    <div class="form-group">
      <label for="dog_name">Dog's Name *</label>
      <input type="text" id="dog_name" name="dog_name" required maxlength="100">
    </div>
    <div class="form-group">
      <label for="breed">Breed (optional)</label>
      <input type="text" id="breed" name="breed" maxlength="100">
    </div>
    <div class="form-group">
      <label for="service_id">Service *</label>
      <select id="service_id" name="service_id" required>
        <option value="">— Select a service —</option>
        <?php while ($s = $services->fetch_assoc()): ?>
          <option value="<?= (int)$s['id'] ?>" <?= $preselect === (int)$s['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['name']) ?> — ₱<?= number_format($s['price']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="booking_date">Preferred Date *</label>
      <input type="date" id="booking_date" name="booking_date" required
             min="<?= date('Y-m-d') ?>">
    </div>
    <div class="form-group">
      <label for="booking_time">Preferred Time *</label>
      <input type="time" id="booking_time" name="booking_time" required
             min="08:00" max="18:00">
    </div>
    <div class="form-group">
      <label for="notes">Notes / Special Instructions</label>
      <textarea id="notes" name="notes" rows="4" maxlength="500"></textarea>
    </div>
    <button type="submit" class="btn-submit">Submit Booking</button>
  </form>
</section>
<?php include 'includes/footer.php'; ?>