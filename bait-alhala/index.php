<?php
require "includes/data.php";
require "includes/functions.php";
$page = "home";
$pageTitle = "الرئيسية";
include "includes/header.php";
?>
<section class="hero">
  <div class="hero-text">
    <span class="tag"><?php echo greeting(); ?> 👋</span>
    <h1><?php echo $siteName; ?></h1>
    <p><?php echo $siteSlogan; ?></p>
    <div class="hero-actions">
      <a href="order.php" class="btn">اطلبي حلاك</a>
      <a href="#menu" class="btn btn-ghost">شوفي المنيو</a>
    </div>
    <?php if (date("N") >= 5 && date("N") <= 6): ?>
      <p class="notice">🎉 عرض نهاية الأسبوع: التوصيل مجاني فوق <?php echo $freeDeliveryLimit; ?> <?php echo $currency; ?></p>
    <?php else: ?>
      <p class="notice">🚚 التوصيل مجاني للطلبات فوق <?php echo $freeDeliveryLimit; ?> <?php echo $currency; ?></p>
    <?php endif; ?>
  </div>
  <div class="hero-art" aria-hidden="true">🍰</div>
</section>

<section id="menu" class="section">
  <h2>المنيو</h2>
  <p class="sub">عندنا <?php echo count($products); ?> أصناف تنعمل يومياً</p>
  <div class="grid">
    <?php foreach ($products as $key => $item): ?>
      <article class="card">
        <div class="emoji"><?php echo $item["emoji"]; ?></div>
        <h3><?php echo $item["name"]; ?></h3>
        <p><?php echo $item["desc"]; ?></p>
        <div class="card-foot">
          <strong><?php echo formatPrice($item["price"], $currency); ?></strong>
          <a href="order.php?product=<?php echo $key; ?>" class="btn-small">اطلبي</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section features">
  <div><span>🥚</span><h3>مكونات طازجة</h3><p>نختار أجود المكونات كل يوم.</p></div>
  <div><span>⏱️</span><h3>توصيل سريع</h3><p>توصيل خلال ساعة بخيار التوصيل السريع.</p></div>
  <div><span>💗</span><h3>صنع بيتي</h3><p>وصفات بيتية بطعم أصيل.</p></div>
</section>
<?php include "includes/footer.php"; ?>
