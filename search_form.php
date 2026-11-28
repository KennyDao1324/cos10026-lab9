<?php
declare(strict_types=1);
$pageTitle = 'Search by model';
require __DIR__ . '/includes/header.php';
?>
<section class="card" aria-labelledby="search-heading">
  <h2 id="search-heading">Find your next car</h2>
  <p>Search using all or part of a car model, such as <strong>Astra</strong> or <strong>Corolla</strong>.</p>
  <form method="get" action="search_result.php">
    <label for="model">Car model</label>
    <p id="model-help">Enter up to 40 characters. Searches are not case-sensitive.</p>
    <div class="search-controls">
      <input type="search" id="model" name="model" maxlength="40" required aria-describedby="model-help">
      <button type="submit">Search cars</button>
    </div>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
