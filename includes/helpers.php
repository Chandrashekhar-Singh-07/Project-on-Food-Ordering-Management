<?php
/**
 * Small helper functions shared across pages
 */

// Total quantity of items currently in the cart (for the header badge)
function cart_count() {
    if (empty($_SESSION['cart'])) return 0;
    $total = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $total += $qty;
    }
    return $total;
}

// Icon + background gradient per category, used on dish thumbnails
// (No real photos yet, so each category gets a distinct icon tile instead of a broken image.)
function category_style($categoryName) {
    $map = [
        'Starters'              => ['icon' => '🍢', 'bg' => 'linear-gradient(135deg,#C0392B,#9E2E20)'],
        'Main Course'           => ['icon' => '🍛', 'bg' => 'linear-gradient(135deg,#E0A63A,#B9822A)'],
        'Breads'                => ['icon' => '🫓', 'bg' => 'linear-gradient(135deg,#8B5E34,#6E4A29)'],
        'Rice & Biryani'        => ['icon' => '🍚', 'bg' => 'linear-gradient(135deg,#445F3C,#334830)'],
        'Beverages & Desserts'  => ['icon' => '🍨', 'bg' => 'linear-gradient(135deg,#22201D,#3a362f)'],
    ];
    return $map[$categoryName] ?? ['icon' => '🍽️', 'bg' => 'linear-gradient(135deg,#8B5E34,#6E4A29)'];
}

// Turn a status string like "Out for Delivery" into a CSS-safe class suffix
function status_class($status) {
    return str_replace(' ', '-', $status);
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
