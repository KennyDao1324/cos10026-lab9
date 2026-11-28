<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render_cars(array $cars, string $caption): void
{
    ?>
    <div class="table-scroll" role="region" aria-label="Car records" tabindex="0">
      <table>
        <caption><?= escape($caption) ?></caption>
        <thead><tr>
          <th scope="col">ID</th><th scope="col">Make</th>
          <th scope="col">Model</th><th scope="col">Price (AUD)</th>
          <th scope="col">Year</th>
        </tr></thead>
        <tbody>
        <?php foreach ($cars as $car): ?>
          <tr>
            <td><?= escape((string) $car['car_id']) ?></td>
            <td><?= escape($car['make']) ?></td>
            <td><?= escape($car['model']) ?></td>
            <td class="number">$<?= number_format((float) $car['price'], 2) ?></td>
            <td><?= escape((string) $car['yom']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php
}
