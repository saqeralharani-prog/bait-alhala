<?php
require "includes/data.php";
require "includes/functions.php";
$page = "home";
$pageTitle = "الرئيسية";
include "includes/header.php";
?>
<section class="hero">
  <div class="hero-text">
    <span class="eyebrow"><?php echo greeting(); ?>، أهلاً بك في</span>
    <h1><?php echo $siteName; ?></h1>
    <p><?php echo $siteSlogan; ?></p>
    <div class="hero-actions">
      <a href="order.php" class="btn">اطلب الآن</a>
      <a href="#menu" class="btn btn-ghost">تصفح القائمة</a>
    </div>
    <?php if (date("N") >= 5 && date("N") <= 6): ?>
      <p class="notice">عرض نهاية الأسبوع: التوصيل مجاني للطلبات فوق <?php echo $freeDeliveryLimit . " " . $currency; ?></p>
    <?php else: ?>
      <p class="notice">نستقبل طلباتكم يومياً من الساعة 10 صباحاً حتى 11 مساءً</p>
    <?php endif; ?>
  </div>
  <div class="hero-art"><img src="assets/img/hero.jpg" alt="تشكيلة من حلويات بيت الحلا"></div>
</section>

<section id="menu" class="section">
  <div class="head">
    <span class="eyebrow">قائمتنا</span>
    <h2>قائمة الحلويات</h2>
    <p class="sub">لدينا <?php echo count($products); ?> أصناف تُحضَّر طازجة كل يوم</p>
  </div>
  <div class="grid">
    <?php foreach ($products as $key => $item): ?>
      <article class="card">
        <div class="card-img"><img src="<?php echo $item["image"]; ?>" alt="<?php echo $item["name"]; ?>" loading="lazy"></div>
        <div class="card-body">
          <h3><?php echo $item["name"]; ?></h3>
          <p><?php echo $item["desc"]; ?></p>
          <div class="card-foot">
            <strong><?php echo formatPrice($item["price"], $currency); ?></strong>
            <a href="order.php?product=<?php echo $key; ?>" class="btn-small">اطلب</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section features">
  <div><b>01</b><h3>مكونات طازجة</h3><p>نختار أجود المكونات يومياً.</p></div>
  <div><b>02</b><h3>توصيل سريع</h3><p>توصيل خلال ساعة مع خيار التوصيل السريع.</p></div>
  <div><b>03</b><h3>صنع بيتي</h3><p>وصفات بيتية أصيلة بإتقان.</p></div>
</section>
<?php include "includes/footer.php"; ?>
