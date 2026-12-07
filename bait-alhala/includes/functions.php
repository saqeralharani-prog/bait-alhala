<?php
// الدوال (Functions)

// تنظيف المدخلات لحماية الموقع
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

// تنسيق السعر مع العملة
function formatPrice($amount, $currency = "ر.س") {
    return number_format($amount, 2) . " " . $currency;
}

// حساب المجموع الفرعي للطلب
function calculateSubtotal($price, $quantity) {
    return $price * $quantity;
}

// حساب رسوم التوصيل حسب طريقة الاستلام (switch)
function calculateDelivery($method, $subtotal, $fee, $freeLimit) {
    switch ($method) {
        case "delivery":
            if ($subtotal >= $freeLimit) {
                return 0;
            } else {
                return $fee;
            }
        case "express":
            return $fee * 2;
        case "pickup":
        default:
            return 0;
    }
}

// اسم طريقة الاستلام بالعربي
function deliveryLabel($method) {
    switch ($method) {
        case "delivery": return "توصيل عادي";
        case "express":  return "توصيل سريع (خلال ساعة)";
        default:         return "استلام من المحل";
    }
}

// رسالة ترحيب حسب وقت اليوم (if / elseif / else)
function greeting() {
    $hour = (int) date("G");
    if ($hour < 12) {
        return "صباح الخير";
    } elseif ($hour < 18) {
        return "مساء الخير";
    } else {
        return "مساء النور";
    }
}

// التحقق من بيانات النموذج وإرجاع قائمة الأخطاء
function validateOrder($data, $products) {
    $errors = [];
    if ($data["name"] === "" || mb_strlen($data["name"]) < 3) {
        $errors[] = "يرجى إدخال الاسم (3 أحرف على الأقل).";
    }
    if (!preg_match('/^05[0-9]{8}$/', $data["phone"])) {
        $errors[] = "يجب أن يبدأ رقم الجوال بـ 05 ويتكون من 10 أرقام.";
    }
    if (!array_key_exists($data["product"], $products)) {
        $errors[] = "يرجى اختيار الصنف.";
    }
    if ($data["quantity"] < 1 || $data["quantity"] > 20) {
        $errors[] = "يجب أن تكون الكمية من 1 إلى 20.";
    }
    if (!in_array($data["method"], ["pickup", "delivery", "express"], true)) {
        $errors[] = "يرجى اختيار طريقة الاستلام.";
    }
    if ($data["method"] !== "pickup" && $data["address"] === "") {
        $errors[] = "يرجى إدخال عنوان التوصيل.";
    }
    return $errors;
}

// توليد رقم طلب
function orderNumber() {
    return "HL-" . date("ymd") . "-" . rand(100, 999);
}
