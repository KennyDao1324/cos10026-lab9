<?php
declare(strict_types=1);
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'All cars';
$cars = [];
$error = false;
try {
    $conn = connect_database();
    $result = $conn->query('SELECT car_id, make, model, price, yom FROM cars ORDER BY car_id');
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    $result->free();
    $conn->close();
} catch (mysqli_sql_exception $exception) {
    error_log('Lab 09 database error: ' . $exception->getMessage());
    http_response_code(503);
    $error = true;
}
require __DIR__ . '/includes/header.php';
?>
<section class="card" aria-labelledby="cars-heading">
  <h2 id="cars-heading">All cars</h2>
  <p>Explore the used cars in our exhibition, or <a href="search_form.php">search for a model</a>.</p>
  <?php if ($error): ?>
    <p class="notice" role="alert">Unable to connect to the database or read car records. Please try again later.</p>
  <?php elseif ($cars === []): ?>
    <p class="notice">There are no cars to display.</p>
  <?php else: ?>
    <?php render_cars($cars, 'Available used cars'); ?>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
