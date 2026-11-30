<?php
require dirname(__DIR__) . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $id     = filter_var(post('id'), FILTER_VALIDATE_INT);
    $cart   = cart_items();
    $product      = find_product($products, $id);

    if ($action !== 'clear' && !$product) reject(400, 'Неизвестный товар.');
    if ($action === 'add' && $product) {
        $cart[$id] = (isset($cart[$id]) ? $cart[$id] : 0) + 1;
        if ($cart[$id] > CART_LIMIT) $cart[$id] = CART_LIMIT;
        $_SESSION['sports_cart'] = $cart;
        $_SESSION['flash'] = 'Товар «' . $product['name'] . '» добавлен в корзину.';
        header('Location: shop.php');
        exit;
    }
    if ($action === 'update' && $product) {
        $quantity = filter_var(post('qty'), FILTER_VALIDATE_INT);
        if ($quantity === false) reject(400, 'Введите целое количество.');
        if ($quantity < 1)  { unset($cart[$id]); }
        else         { $cart[$id] = min($quantity, CART_LIMIT); }
    }
    if ($action === 'remove') { unset($cart[$id]); }
    if ($action === 'clear')  { $cart = []; }
    $_SESSION['sports_cart'] = $cart;
    header('Location: cart.php');
    exit;
}

$lines = [];
$total = 0;
foreach (cart_items() as $pid => $quantity) {
    $product = find_product($products, $pid);
    if (!$product) continue;
    $lineTotal = $product['price'] * $quantity;
    $total += $lineTotal;
    $lines[] = ['product' => $product, 'qty' => $quantity, 'sum' => $lineTotal];
}
$title = 'Корзина — Спортивный клуб «Темп»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>Корзина</h1>
  <?php if (!$lines): ?>
    <p>Корзина пуста. <a href="shop.php">Перейти в магазин</a></p>
  <?php else: ?>
    <div class="table-responsive"><table class="table tbl">
      <thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead>
      <?php foreach ($lines as $line): ?>
        <tr>
          <td><b><?= h($line['product']['name']) ?></b></td>
          <td><?= money($line['product']['price']) ?></td>
          <td>
            <form method="post" action="cart.php" style="display:flex;gap:6px"><?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int)$line['product']['id'] ?>">
              <input class="qty" type="number" name="qty" min="0" max="<?= CART_LIMIT ?>" value="<?= (int)$line['qty'] ?>">
              <button class="btn small light" type="submit">Обновить</button>
            </form>
          </td>
          <td><b><?= money($line['sum']) ?></b></td>
          <td>
            <form method="post" action="cart.php"><?= csrf_field() ?>
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="id" value="<?= (int)$line['product']['id'] ?>">
              <button class="linkbtn" type="submit">Удалить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table></div>
    <div class="total">Итого: <?= money($total) ?></div>
    <div class="actions">
      <form method="post" action="cart.php"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="linkbtn" type="submit">Очистить корзину</button></form>
      <a class="btn light" href="shop.php">Продолжить покупки</a>
    </div>
  <?php endif; ?>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
