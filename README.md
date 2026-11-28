# COS10026 Lab 09 — MySQL, PHP and model search

## Run in XAMPP

1. Clone this repository into XAMPP's `htdocs` directory as `lab09`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `exhibition_db.sql`. It creates `exhibition_db`, the `cars` table, and the five exact sample records from the activity.
4. Visit `http://localhost/lab09/cars.php` to see every car.
5. Visit `http://localhost/lab09/search_form.php` to search by model.

`settings.php` uses XAMPP defaults: localhost, root, an empty password, database exhibition_db, port 3306. Override with `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, `DB_PORT`, or `DB_SOCKET` environment variables when needed. Do not commit real database credentials.

## Lab tasks and files

- Tasks 1–3: `exhibition_db.sql` creates the required schema and five records. The auto-increment key generates IDs for future rows. Repeat imports leave existing rows unchanged.
- Task 4: run each statement in `queries.sql` separately in phpMyAdmin. Comments explain each query.
- Task 5: `settings.php` contains the connection settings and connection function.
- Tasks 6–7: `cars.php` reads records into a semantic HTML table, handles an empty table, and closes the connection.
- Search activity: `search_form.php` sends `model` using **GET**, appropriate for a read-only, bookmarkable search. `search_result.php` uses a prepared `LIKE` query, handles absent/empty/overlong input, displays matching cars, or shows “No matching cars found.”

## Expected query results

1. All records: five cars.
2. Alphabetical order: BMW X3; Ford Falcon; Holden Astra; Holden Commodore; Toyota Corolla.
3. Price >= 20000: BMW X3, Ford Falcon, Toyota Corolla, Holden Commodore.
4. Average by make: BMW 35000; Ford 39000; Holden 21000; Toyota 20000.
5. Price strictly between 10000 and 15000: Holden Astra.

## Design and validation

Prepared parameters protect the search query from SQL injection. Percent and underscore are escaped as literal search text; displayed values are escaped with `htmlspecialchars`. Connection errors show a helpful message while details go to the server log. The database uses the lab's required FLOAT price field; monetary values would normally use DECIMAL in a production system.

Pages use HTML5 landmarks, labelled fields, keyboard focus styles, accessible table headers, and responsive CSS. Validate generated HTML rather than PHP source. Validation/test results are recorded in `VALIDATION.md`.

GitHub stores the source; GitHub Pages does not execute PHP or host MySQL. Run the app through XAMPP or a PHP/MySQL host.
