ALTER TABLE fabrics
ADD COLUMN minimum_quantity INT NOT NULL DEFAULT 0 AFTER quantity;

UPDATE fabrics
SET minimum_quantity = COALESCE(min_quantity, 0)
WHERE minimum_quantity = 0;
