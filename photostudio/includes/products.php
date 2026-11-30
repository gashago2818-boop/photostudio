<?php
$products = array(
    array('id' => 1, 'name' => 'Коврик для йоги', 'price' => 650, 'desc' => 'Нескользящий коврик длиной 180 см.'),
    array('id' => 2, 'name' => 'Ракетка для бадминтона', 'price' => 1200, 'desc' => 'Лёгкая ракетка для тренировок.'),
    array('id' => 3, 'name' => 'Набор гантелей', 'price' => 2900, 'desc' => 'Две гантели по 2 кг.'),
    array('id' => 4, 'name' => 'Воланы', 'price' => 250, 'desc' => 'Набор из трёх воланов.'),
    array('id' => 5, 'name' => 'Скакалка', 'price' => 2400, 'desc' => 'Регулируемая длина.'),
    array('id' => 6, 'name' => 'Эспандер', 'price' => 3000, 'desc' => 'Среднее сопротивление.'),
    array('id' => 7, 'name' => 'Мяч', 'price' => 450, 'desc' => 'Мяч для упражнений на баланс.'),
    array('id' => 8, 'name' => 'Бутылка для воды', 'price' => 700, 'desc' => 'Объём 750 мл.'),
);

function find_product($products, $id) {
    foreach ($products as $p) { if ((int)$p['id'] === (int)$id) return $p; }
    return null;
}
