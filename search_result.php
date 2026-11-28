<?php
declare(strict_types=1);
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Search results';
$input = $_GET['model'] ?? '';
$model = is_string($input) ? trim($input) : '';
$message = '';
$cars = [];
$error = false;
if ($model === '') {
    $message = 'Please enter a model to search.';
} elseif (mb_strlen($model, 'UTF-8') > 40) {
    $message = 'Please enter a model of 40 characters or fewer.';
    http_response_code(400);
} else {
    try {
        $conn = connect_database();
        // Bound parameters prevent SQL injection; escape LIKE wildcards so
        // a user's percent or underscore is searched as a literal character.
        $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $model) . '%';
        $statement = $conn->prepare("SELECT car_id, make, model, price, yom FROM cars WHERE model LIKE ? ESCAPE '!' ORDER BY make, model");
        $statement->bind_param('s', $pattern);
        $statement->execute();
        $result = $statement->get_result();
        while ($row = $result->fetch_assoc()) {
            $cars[] = $row;
        }
        $result->free();
        $statement->close();
        $conn->close();
        if ($cars === []) {
            $message = 'No matching cars found.';
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Lab 09 search error: ' . $exception->getMessage());
        http_response_code(503);
        $error = true;
        $message = 'Unable to connect to the database or search car records. Please try again later.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="card" aria-labelledby="results-heading">
  <h2 id="results-heading">Search results</h2>
  <?php if ($model !== ''): ?><p>You searched for: <strong><?= escape($model) ?></strong></p><?php endif; ?>
  <?php if ($message !== ''): ?>
    <p class="notice"<?= $error ? ' role="alert"' : '' ?>><?= escape($message) ?></p>
  <?php else: ?>
    <p><?= count($cars) ?> matching car<?= count($cars) === 1 ? '' : 's' ?> found.</p>
    <?php render_cars($cars, 'Cars matching your model search'); ?>
  <?php endif; ?>
  <p><a href="search_form.php">Search again</a> · <a href="cars.php">View all cars</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
