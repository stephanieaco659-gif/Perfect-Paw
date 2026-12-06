<?php
session_start();
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require 'includes/db.php';
$rows = $conn->query("SELECT b.*, s.name AS service
  FROM bookings b JOIN services s ON s.id=b.service_id
  ORDER BY b.booking_date DESC, b.booking_time DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin</title>
<link rel="stylesheet" href="css/style.css"></head><body>
<div class="booking-container" style="max-width:1000px">
  <h1 style="color:var(--main-pink);margin-bottom:20px">Bookings</h1>
  <table style="width:100%;border-collapse:collapse;font-size:.9rem">
    <tr style="background:#FFE0EE;text-align:left">
      <th style="padding:10px">#</th><th>Owner</th><th>Dog</th><th>Service</th>
      <th>Date</th><th>Time</th><th>Phone</th><th>Status</th>
    </tr>
    <?php while ($r = $rows->fetch_assoc()): ?>
    <tr style="border-bottom:1px solid #eee">
      <td style="padding:10px"><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['owner_name']) ?></td>
      <td><?= htmlspecialchars($r['dog_name']) ?></td>
      <td><?= htmlspecialchars($r['service']) ?></td>
      <td><?= $r['booking_date'] ?></td>
      <td><?= substr($r['booking_time'],0,5) ?></td>
      <td><?= htmlspecialchars($r['phone']) ?></td>
      <td><?= $r['status'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <p style="margin-top:20px"><a href="logout.php">Logout</a></p>
</div></body></html>