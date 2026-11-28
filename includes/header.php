<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Browse and search used cars in the Lab 09 MySQL database.">
  <title><?= escape($pageTitle) ?> | Lab 09 Car Exhibition</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>
  <header>
    <div class="shell">
      <p class="eyebrow">COS10026 · Lab 09</p>
      <h1>Car Exhibition</h1>
      <nav aria-label="Main navigation">
        <a href="cars.php">All cars</a>
        <a href="search_form.php">Search by model</a>
      </nav>
    </div>
  </header>
  <main id="main-content" class="shell">
