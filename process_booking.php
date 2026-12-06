<?php
require 'includes/db.php';
session_start();

function back($msg, $type = 'error') {
    $_SESSION['flash'] = ['text' => $msg, 'type' => $type];
    header('Location: book.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('Invalid request.');

$owner  = trim($_POST['owner_name']   ?? '');
$phone  = trim($_POST['phone']        ?? '');
$email  = trim($_POST['email']        ?? '');
$dog    = trim($_POST['dog_name']     ?? '');
$breed  = trim($_POST['breed']        ?? '');
$sid    = (int)($_POST['service_id']  ?? 0);
$date   = $_POST['booking_date']      ?? '';
$time   = $_POST['booking_time']      ?? '';
$notes  = trim($_POST['notes']        ?? '');

if (!$owner || !$phone || !$dog || !$sid || !$date || !$time)
    back('Please fill in all required fields.');

$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) back('Invalid date.');
if ($d < new DateTime('today')) back('Please choose a future date.');

// Business hours 8:00–18:00, Monday–Saturday
$dow = (int)$d->format('N'); // 1=Mon … 7=Sun
if ($dow === 7) back('We are closed on Sundays.');
if ($time < '08:00' || $time > '18:00') back('Please choose a time between 8:00 AM and 6:00 PM.');

// Verify service exists
$stmt = $conn->prepare("SELECT id FROM services WHERE id = ?");
$stmt->bind_param('i', $sid); $stmt->execute();
if (!$stmt->get_result()->fetch_assoc()) back('Selected service not found.');

// Optional: prevent double-booking same slot
$stmt = $conn->prepare("SELECT id FROM bookings WHERE booking_date=? AND booking_time=? AND status<>'cancelled'");
$stmt->bind_param('ss', $date, $time); $stmt->execute();
if ($stmt->get_result()->fetch_assoc()) back('That time slot is already booked. Please pick another.');

// Insert
$stmt = $conn->prepare("INSERT INTO bookings
  (owner_name, phone, email, dog_name, breed, service_id, booking_date, booking_time, notes)
  VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('sssssisss', $owner, $phone, $email, $dog, $breed, $sid, $date, $time, $notes);

if ($stmt->execute()) {
    back('Thank you! Your booking request has been received. We\'ll contact you to confirm.', 'success');
} else {
    back('Something went wrong. Please try again.');
}