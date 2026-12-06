<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle . " | " . $siteName; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=Reem+Kufi:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="index.php">🍓 <?php echo $siteName; ?></a>
  <nav>
    <a href="index.php" class="<?php echo $page === 'home' ? 'active' : ''; ?>">الرئيسية</a>
    <a href="index.php#menu">المنيو</a>
    <a href="order.php" class="btn-small <?php echo $page === 'order' ? 'active' : ''; ?>">اطلبي الحين</a>
  </nav>
</header>
