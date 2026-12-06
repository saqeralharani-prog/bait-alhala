<?php
require "includes/data.php";
require "includes/functions.php";
$page = "order";
$pageTitle = "اطلبي الحين";

$errors = [];
$result = null;
$old = [
    "name" => "", "phone" => "", "product" => clean($_GET["product"] ?? ""),
    "quantity" => 1, "method" => "pickup", "address" => "", "notes" => "",
];

// استقبال البيانات ومعالجتها عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old = [
        "name"     => clean($_POST["name"] ?? ""),
        "phone"    => clean($_POST["phone"] ?? ""),
        "product"  => clean($_POST["product"] ?? ""),
        "quantity" => (int) ($_POST["quantity"] ?? 0),
        "method"   => clean($_POST["method"] ?? ""),
        "address"  => clean($_POST["address"] ?? ""),
        "notes"    => clean($_POST["notes"] ?? ""),
    ];
    $errors = validateOrder($old, $products);

    if (empty($errors)) {
        $item     = $products[$old["product"]];
        $subtotal = calculateSubtotal($item["price"], $old["quantity"]);
        $delivery = calculateDelivery($old["method"], $subtotal, $deliveryFee, $freeDeliveryLimit);
        $tax      = ($subtotal + $delivery) * $taxRate;
        $total    = $subtotal + $delivery + $tax;
        $result = compact("item", "subtotal", "delivery", "tax", "total");
        $result["number"] = orderNumber();
    }
}
include "includes/header.php";
?>
<section class="section narrow">
<?php if ($result): ?>
  <div class="receipt">
    <div class="ok">✅</div>
    <h2>شكراً <?php echo $old["name"]; ?>، وصلنا طلبك!</h2>
    <p class="sub">رقم الطلب: <b><?php echo $result["number"]; ?></b></p>
    <table>
      <tr><td>الصنف</td><td><?php echo $result["item"]["emoji"] . " " . $result["item"]["name"]; ?></td></tr>
      <tr><td>الكمية</td><td><?php echo $old["quantity"]; ?></td></tr>
      <tr><td>سعر الحبة</td><td><?php echo formatPrice($result["item"]["price"], $currency); ?></td></tr>
      <tr><td>المجموع الفرعي</td><td><?php echo formatPrice($result["subtotal"], $currency); ?></td></tr>
      <tr><td>طريقة الاستلام</td><td><?php echo deliveryLabel($old["method"]); ?></td></tr>
      <tr><td>رسوم التوصيل</td><td><?php echo $result["delivery"] == 0 ? "مجاناً" : formatPrice($result["delivery"], $currency); ?></td></tr>
      <tr><td>الضريبة (<?php echo $taxRate * 100; ?>%)</td><td><?php echo formatPrice($result["tax"], $currency); ?></td></tr>
      <tr class="total"><td>الإجمالي</td><td><?php echo formatPrice($result["total"], $currency); ?></td></tr>
      <?php if ($old["address"] !== ""): ?><tr><td>العنوان</td><td><?php echo $old["address"]; ?></td></tr><?php endif; ?>
      <?php if ($old["notes"] !== ""): ?><tr><td>ملاحظات</td><td><?php echo $old["notes"]; ?></td></tr><?php endif; ?>
    </table>
    <p class="sub">بنتواصل معك على الرقم <?php echo $old["phone"]; ?> لتأكيد الطلب.</p>
    <a href="order.php" class="btn">طلب جديد</a>
  </div>
<?php else: ?>
  <h2>اطلبي حلاك</h2>
  <p class="sub">عبّي البيانات وبنحسب لك الإجمالي على طول</p>

  <?php if (!empty($errors)): ?>
    <div class="errors">
      <b>فيه ملاحظات بسيطة:</b>
      <ul><?php foreach ($errors as $e) { echo "<li>$e</li>"; } ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="order.php" class="form" novalidate>
    <label>الاسم <input type="text" name="name" value="<?php echo $old["name"]; ?>" placeholder="مثال: نورة"></label>
    <label>رقم الجوال <input type="tel" name="phone" value="<?php echo $old["phone"]; ?>" placeholder="05xxxxxxxx" dir="ltr"></label>
    <label>نوع الحلا
      <select name="product">
        <option value="">— اختاري —</option>
        <?php foreach ($products as $key => $item): ?>
          <option value="<?php echo $key; ?>" <?php echo $old["product"] === $key ? "selected" : ""; ?>>
            <?php echo $item["name"] . " — " . formatPrice($item["price"], $currency); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>الكمية <input type="number" name="quantity" min="1" max="20" value="<?php echo $old["quantity"]; ?>"></label>
    <fieldset>
      <legend>طريقة الاستلام</legend>
      <?php foreach (["pickup", "delivery", "express"] as $m): ?>
        <label class="radio"><input type="radio" name="method" value="<?php echo $m; ?>" <?php echo $old["method"] === $m ? "checked" : ""; ?>> <?php echo deliveryLabel($m); ?></label>
      <?php endforeach; ?>
    </fieldset>
    <label>العنوان (للتوصيل) <input type="text" name="address" value="<?php echo $old["address"]; ?>" placeholder="الحي، الشارع"></label>
    <label>ملاحظات <textarea name="notes" rows="3" placeholder="مثال: اكتبوا على الكيك عيد ميلاد سعيد"><?php echo $old["notes"]; ?></textarea></label>
    <button type="submit" class="btn">أرسلي الطلب</button>
  </form>
<?php endif; ?>
</section>
<?php include "includes/footer.php"; ?>
