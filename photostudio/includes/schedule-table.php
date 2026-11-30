<?php if (!$rows): ?><p>Съёмок по выбранным условиям нет.</p><?php else: ?>
<div class="table-responsive"><table class="table"><thead><tr><th>Дата и время</th><th>Услуга</th><th>Зал</th><th>Цена</th><th>Запись</th></tr></thead><tbody>
<?php foreach ($rows as $lesson): ?><tr>
<td><?= h(format_date($lesson['starts_at']).', '.substr($lesson['starts_at'],11,5)) ?></td>
<td><?= h($lesson['name']) ?> · <?= (int)$lesson['duration'] ?> мин</td><td><?= h($lesson['hall']) ?></td><td><?= money($lesson['price']) ?></td>
<td><?php if ($lesson['free']): ?><a href="book.php?lesson=<?= (int)$lesson['id'] ?>">Записаться</a><?php else: ?>Занято<?php endif; ?></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
