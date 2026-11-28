# Lab 09 verification

Verified on 28 November 2026 with XAMPP PHP 8.2.4 and MariaDB 10.4.28 in an isolated temporary database.

## Passed

- All eight PHP files passed `php -l`.
- `exhibition_db.sql` imported successfully into MariaDB.
- All five Task 4 queries returned the expected data documented in the README.
- `cars.php` returned HTTP 200 and displayed all five supplied cars.
- The search form uses GET with a labelled `model` input.
- Case-insensitive `astra` returned Astra.
- Partial `or` returned Corolla and Commodore.
- An unknown model returned “No matching cars found.”
- Absent, empty/whitespace, and array-valued model input returned the input prompt without a PHP error.
- Literal `%` did not match every row.
- SQL injection text did not expose rows.
- Script markup was escaped in the output.
- Input longer than 40 characters returned HTTP 400.

## External validation

The generated car-list, search-form, and successful search-result HTML were submitted to the W3C Nu validator, and styles.css was submitted to the W3C CSS validator. Both services returned a Cloudflare browser challenge rather than validation results. No W3C pass is claimed.

For marking, use the validators' direct-input interface to validate the browser-generated HTML and styles.css. The HTML includes a doctype, language, charset, viewport, unique form labels, table caption and scoped column headers. Presentation uses CSS instead of obsolete HTML table attributes.

## Run for your tutor

Import exhibition_db.sql in phpMyAdmin, start XAMPP Apache/MySQL, and open `http://localhost/lab09/cars.php`. Use the README instructions and queries.sql to demonstrate the database and search activity.
