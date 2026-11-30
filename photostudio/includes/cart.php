<?php
const CART_LIMIT = 99;
// Корзина хранится в сессии: массив «id товара => количество»
function cart_items() {
    return isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : array();
}
function cart_count() {
    return array_sum(cart_items());
}
