USE exhibition_db;

-- 1. Return every column and every car record.
SELECT * FROM cars;

-- 2. Show make, model and price, sorted alphabetically by make then model.
SELECT make, model, price FROM cars ORDER BY make, model;

-- 3. Return the make and model of cars priced at least $20,000.
SELECT make, model FROM cars WHERE price >= 20000;

-- 4. Calculate the average price for each make.
SELECT make, AVG(price) AS average_price FROM cars GROUP BY make;

-- 5. Return models priced strictly above $10,000 and below $15,000.
SELECT make, model FROM cars WHERE price < 15000 AND price > 10000;
