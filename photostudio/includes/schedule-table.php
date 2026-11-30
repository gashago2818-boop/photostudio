<?php if (!$shoots): ?>
  <p>Съёмок по выбранным условиям нет.</p>
<?php else: ?>
  <table class="tbl">
    <thead>
      <tr><th>Дата и время</th><th>Услуга</th><th>Зал</th><th>Цена</th><th>Запись</th></tr>
    </thead>
    <tbody>
      <?php foreach ($shoots as $shoot): ?>
        <tr>
          <td><?= h(format_date($shoot['starts_at'])) ?>, <?= h(substr($shoot['starts_at'], 11, 5)) ?></td>
          <td><?= h($shoot['name']) ?> · <?= (int)$shoot['duration'] ?> мин</td>
          <td><?= h($shoot['hall']) ?></td>
          <td><?= money($shoot['price']) ?></td>
          <td>
            <?php if ($shoot['free']): ?>
              <a href="book.php?lesson=<?= (int)$shoot['id'] ?>">Записаться</a>
            <?php else: ?>
              Занято
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
