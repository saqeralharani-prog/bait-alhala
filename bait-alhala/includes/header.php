<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle . " | " . $siteName; ?></title>
  <meta name="description" content="<?php echo $siteSlogan; ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
<div class="topbar">التوصيل مجاني للطلبات التي تتجاوز <?php echo $freeDeliveryLimit . " " . $currency; ?></div>
<header class="nav">
  <a class="brand" href="index.php"><?php echo $siteName; ?><small>حلويات بيتية فاخرة</small></a>
  <nav>
    <a href="index.php" class="<?php echo $page === 'home' ? 'active' : ''; ?>">الرئيسية</a>
    <a href="index.php#menu">قائمة الحلويات</a>
    <a href="order.php" class="btn-small <?php echo $page === 'order' ? 'current' : ''; ?>">اطلب الآن</a>
  </nav>
</header>
