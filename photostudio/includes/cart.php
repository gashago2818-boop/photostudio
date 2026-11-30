<?php
const CART_LIMIT = 99;
// Корзина хранится в сессии: массив «id товара => количество»
function cart_items() {
    return isset($_SESSION['sports_cart']) && is_array($_SESSION['sports_cart']) ? $_SESSION['sports_cart'] : array();
}
function cart_count() {
    return array_sum(cart_items());
}
