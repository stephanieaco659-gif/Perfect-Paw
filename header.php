<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
function active($file, $current) { return $file === $current ? 'class="active"' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Perfect Paws Dog Grooming' ?></title>
  <meta name="description" content="<?= $page_desc ?? 'Professional dog grooming services.' ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <div class="logo"><span>🐾</span> Perfect Paws</div>
  <nav>
    <a href="index.php"    <?= active('index.php',$current) ?>>Home</a>
    <a href="services.php" <?= active('services.php',$current) ?>>Services &amp; Pricing</a>
    <a href="gallery.php"  <?= active('gallery.php',$current) ?>>Gallery</a>
    <a href="book.php"     <?= active('book.php',$current) ?>>Online Booking</a>
    <a href="contact.php"  <?= active('contact.php',$current) ?>>Contact</a>
    <a href="book.php" class="btn-nav">Book Now</a>
  </nav>
</header>
<main>