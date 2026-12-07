<?php
// المتغيرات (Variables): بيانات الموقع وقائمة المنتجات
$siteName   = "بيت الحلا";
$siteSlogan = "حلويات بيتية تُصنع بإتقان وتصل إلى باب منزلك";
$currency   = "ر.س";
$taxRate    = 0.15;           // ضريبة القيمة المضافة 15%
$deliveryFee = 15;            // رسوم التوصيل
$freeDeliveryLimit = 150;     // التوصيل مجاني فوق هذا المبلغ

$products = [
    "cheesecake" => ["name" => "تشيز كيك لوتس",     "price" => 35, "image" => "assets/img/cheesecake.jpg", "desc" => "قاعدة بسكويت لوتس مع كريمة الجبن الناعمة."],
    "kunafa"     => ["name" => "كنافة بالقشطة",     "price" => 45, "image" => "assets/img/kunafa.jpg", "desc" => "كنافة ذهبية محشية قشطة طازجة وقطر خفيف."],
    "brownies"   => ["name" => "براونيز شوكولاتة",  "price" => 25, "image" => "assets/img/brownies.jpg", "desc" => "براونيز طري بقطع الشوكولاتة البلجيكية."],
    "cupcake"    => ["name" => "كب كيك فانيلا",     "price" => 20, "image" => "assets/img/cupcake.jpg", "desc" => "علبة 6 حبات مزينة بكريمة الزبدة."],
    "basbousa"   => ["name" => "بسبوسة بالمكسرات",  "price" => 30, "image" => "assets/img/basbousa.jpg", "desc" => "بسبوسة سميد بالفستق واللوز."],
    "donuts"     => ["name" => "دونات مشكّل",       "price" => 28, "image" => "assets/img/donuts.jpg", "desc" => "علبة 6 حبات بنكهات متنوعة."],
];
