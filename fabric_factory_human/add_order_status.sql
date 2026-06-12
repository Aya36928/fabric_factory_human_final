ALTER TABLE production_orders
ADD COLUMN IF NOT EXISTS status ENUM('pending','in_progress','completed','cancelled')
DEFAULT 'pending' AFTER end_date;
