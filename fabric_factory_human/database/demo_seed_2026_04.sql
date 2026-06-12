START TRANSACTION;

CREATE TABLE IF NOT EXISTS system_settings (
    `key` VARCHAR(100) PRIMARY KEY,
    `value` TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS costs (
    cost_id INT AUTO_INCREMENT PRIMARY KEY,
    cost_type VARCHAR(100) NOT NULL,
    batch_number VARCHAR(100),
    product_name VARCHAR(255),
    quantity INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0,
    date DATE NOT NULL
);

ALTER TABLE production_orders
    ADD COLUMN IF NOT EXISTS status ENUM('pending','in_progress','completed','cancelled')
    DEFAULT 'pending' AFTER end_date;

ALTER TABLE returns ADD COLUMN IF NOT EXISTS fabric_id INT NULL AFTER date;
ALTER TABLE returns ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER fabric_id;
ALTER TABLE returns ADD COLUMN IF NOT EXISTS movement_id INT NULL AFTER user_id;

INSERT IGNORE INTO system_settings (`key`, `value`) VALUES
('demo_seed_2026_04', 'pending'),
('factory_name', 'مصنع النسيج الحديث'),
('factory_email', 'operations@moderntextile.example'),
('factory_phone', '+970-59-555-2400'),
('factory_address', 'المنطقة الصناعية - الخليل');

SET @seed_done := (
    SELECT CASE WHEN `value` = 'done' THEN 1 ELSE 0 END
    FROM system_settings
    WHERE `key` = 'demo_seed_2026_04'
    LIMIT 1
);

INSERT INTO suppliers (name, contact, address, business_type)
SELECT seed.name, seed.contact, seed.address, seed.business_type
FROM (
    SELECT 'شركة الأفق للأقمشة' AS name, '0591112401' AS contact, 'رام الله - المنطقة الصناعية' AS address, 'أقمشة قطنية' AS business_type
    UNION ALL
    SELECT 'مؤسسة النول الذهبي', '0591112402', 'نابلس - شارع الصناعة', 'أقمشة فاخرة'
    UNION ALL
    SELECT 'الشرق للخيوط الصناعية', '0591112403', 'غزة - المدينة الصناعية', 'خيوط صناعية'
    UNION ALL
    SELECT 'بيت الحرير الحديث', '0591112404', 'بيت لحم - المنطقة الحرفية', 'حرير طبيعي'
) AS seed
WHERE @seed_done = 0;

INSERT INTO fabric_suppliers (fabric_id, supplier_id)
SELECT seed.fabric_id, seed.supplier_id
FROM (
    SELECT 1 AS fabric_id, (SELECT supplier_id FROM suppliers WHERE name = 'شركة الأفق للأقمشة' LIMIT 1) AS supplier_id
    UNION ALL
    SELECT 2, (SELECT supplier_id FROM suppliers WHERE name = 'بيت الحرير الحديث' LIMIT 1)
    UNION ALL
    SELECT 3, (SELECT supplier_id FROM suppliers WHERE name = 'مؤسسة النول الذهبي' LIMIT 1)
    UNION ALL
    SELECT 4, (SELECT supplier_id FROM suppliers WHERE name = 'مؤسسة النول الذهبي' LIMIT 1)
    UNION ALL
    SELECT 5, (SELECT supplier_id FROM suppliers WHERE name = 'الشرق للخيوط الصناعية' LIMIT 1)
    UNION ALL
    SELECT 6, (SELECT supplier_id FROM suppliers WHERE name = 'بيت الحرير الحديث' LIMIT 1)
) AS seed
WHERE @seed_done = 0
  AND seed.supplier_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM fabric_suppliers fs
      WHERE fs.fabric_id = seed.fabric_id
        AND fs.supplier_id = seed.supplier_id
  );

INSERT INTO production_lines (name, capacity, status)
SELECT seed.name, seed.capacity, seed.status
FROM (
    SELECT 'خط الطباعة الحرارية' AS name, 180 AS capacity, 'Active' AS status
    UNION ALL
    SELECT 'خط التفتيش النهائي', 120, 'Active'
) AS seed
WHERE @seed_done = 0
  AND NOT EXISTS (
      SELECT 1
      FROM production_lines pl
      WHERE pl.name = seed.name
  );

INSERT INTO stock_movements (fabric_id, type, quantity, note, date, user_id)
SELECT seed.fabric_id, seed.type, seed.quantity, seed.note, seed.date, seed.user_id
FROM (
    SELECT 1 AS fabric_id, 'IN' AS type, 180 AS quantity, 'توريد رول قطن مصري للدفعة B-2601' AS note, '2026-01-08 09:30:00' AS date, 3 AS user_id
    UNION ALL
    SELECT 1, 'OUT', 90, 'صرف لأمر إنتاج PO-2601-CT', '2026-01-12 07:45:00', 4
    UNION ALL
    SELECT 1, 'WASTE', 12, 'قصاصات نهاية الرول أثناء القص', '2026-01-12 16:10:00', 4
    UNION ALL
    SELECT 1, 'IN', 8, 'RETURN: تفاوت لون بسيط من عميل الجملة', '2026-02-18 13:00:00', 2
    UNION ALL
    SELECT 2, 'IN', 75, 'استلام شحنة حرير طبيعي لموسم الربيع', '2026-01-15 10:00:00', 3
    UNION ALL
    SELECT 2, 'OUT', 40, 'صرف لأمر إنتاج PO-2603-SK', '2026-02-03 08:20:00', 4
    UNION ALL
    SELECT 2, 'WASTE', 5, 'هدر ناتج عن عيب نسج في بداية التشغيل', '2026-02-03 15:30:00', 4
    UNION ALL
    SELECT 2, 'IN', 6, 'RETURN: بقايا طلب ملغى قبل الشحن', '2026-03-01 11:45:00', 2
    UNION ALL
    SELECT 3, 'IN', 120, 'توريد كتان فاخر للمجموعة الصيفية', '2026-01-20 09:10:00', 3
    UNION ALL
    SELECT 3, 'OUT', 95, 'صرف لأمر إنتاج PO-2602-LN', '2026-02-07 08:05:00', 4
    UNION ALL
    SELECT 4, 'OUT', 30, 'صرف لعينة معاطف شتوية', '2026-02-14 09:30:00', 4
    UNION ALL
    SELECT 5, 'IN', 150, 'توريد بوليستر صناعي للتغليف الداخلي', '2026-01-25 12:20:00', 3
    UNION ALL
    SELECT 5, 'OUT', 130, 'صرف لأمر إنتاج PO-2604-PL', '2026-03-06 07:55:00', 4
    UNION ALL
    SELECT 6, 'WASTE', 3, 'هدر بسيط بسبب تلف حواف الرول', '2026-03-11 14:00:00', 4
    UNION ALL
    SELECT 6, 'IN', 4, 'RETURN: مقاس رول غير مطابق لمواصفة العميل', '2026-03-20 10:35:00', 2
) AS seed
WHERE @seed_done = 0
  AND NOT EXISTS (
      SELECT 1
      FROM stock_movements sm
      WHERE sm.fabric_id = seed.fabric_id
        AND sm.type = seed.type
        AND sm.quantity = seed.quantity
        AND sm.date = seed.date
        AND sm.note = seed.note
  );

UPDATE fabrics
SET quantity = quantity + CASE fabric_id
    WHEN 1 THEN 86
    WHEN 2 THEN 36
    WHEN 3 THEN 25
    WHEN 4 THEN -30
    WHEN 5 THEN 20
    WHEN 6 THEN 1
    ELSE 0
END
WHERE @seed_done = 0
  AND fabric_id IN (1, 2, 3, 4, 5, 6);

INSERT INTO production_orders (line_id, fabric_id, quantity, start_date, end_date, status)
SELECT seed.line_id, seed.fabric_id, seed.quantity, seed.start_date, seed.end_date, seed.status
FROM (
    SELECT 1 AS line_id, 1 AS fabric_id, 70 AS quantity, '2026-01-12 08:00:00' AS start_date, '2026-01-13 17:00:00' AS end_date, 'completed' AS status
    UNION ALL
    SELECT 2, 3, 55, '2026-02-07 08:00:00', '2026-02-08 16:00:00', 'completed'
    UNION ALL
    SELECT 5, 2, 28, '2026-02-03 09:00:00', '2026-02-04 15:30:00', 'completed'
    UNION ALL
    SELECT 1, 5, 80, '2026-03-06 08:30:00', NULL, 'in_progress'
    UNION ALL
    SELECT 3, 4, 35, '2026-04-05 09:15:00', NULL, 'pending'
    UNION ALL
    SELECT 5, 6, 12, '2026-04-09 10:00:00', '2026-04-09 14:00:00', 'cancelled'
) AS seed
WHERE @seed_done = 0
  AND NOT EXISTS (
      SELECT 1
      FROM production_orders po
      WHERE po.line_id = seed.line_id
        AND po.fabric_id = seed.fabric_id
        AND po.quantity = seed.quantity
        AND po.start_date = seed.start_date
  );

INSERT INTO finished_products (order_id, name, quantity, production_date)
SELECT seed.order_id, seed.name, seed.quantity, seed.production_date
FROM (
    SELECT (SELECT order_id FROM production_orders WHERE line_id = 1 AND fabric_id = 1 AND start_date = '2026-01-12 08:00:00' LIMIT 1) AS order_id,
           'مفارش قطنية فاخرة' AS name, 64 AS quantity, '2026-01-13 17:15:00' AS production_date
    UNION ALL
    SELECT (SELECT order_id FROM production_orders WHERE line_id = 2 AND fabric_id = 3 AND start_date = '2026-02-07 08:00:00' LIMIT 1),
           'ستائر كتان مخططة', 49, '2026-02-08 16:20:00'
    UNION ALL
    SELECT (SELECT order_id FROM production_orders WHERE line_id = 5 AND fabric_id = 2 AND start_date = '2026-02-03 09:00:00' LIMIT 1),
           'أوشحة حرير كلاسيكية', 24, '2026-02-04 16:00:00'
) AS seed
WHERE @seed_done = 0
  AND seed.order_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM finished_products fp
      WHERE fp.order_id = seed.order_id
        AND fp.name = seed.name
        AND fp.production_date = seed.production_date
  );

INSERT INTO returns (item_name, quantity, reason, date, fabric_id, user_id, movement_id)
SELECT seed.item_name, seed.quantity, seed.reason, seed.date, seed.fabric_id, seed.user_id, seed.movement_id
FROM (
    SELECT 'قطن مصري' AS item_name, 8 AS quantity, 'تفاوت لون بسيط من عميل الجملة' AS reason, '2026-02-18' AS date, 1 AS fabric_id, 2 AS user_id,
           (SELECT movement_id FROM stock_movements WHERE fabric_id = 1 AND type = 'IN' AND note = 'RETURN: تفاوت لون بسيط من عميل الجملة' AND date = '2026-02-18 13:00:00' LIMIT 1) AS movement_id
    UNION ALL
    SELECT 'حرير طبيعي', 6, 'بقايا طلب ملغى قبل الشحن', '2026-03-01', 2, 2,
           (SELECT movement_id FROM stock_movements WHERE fabric_id = 2 AND type = 'IN' AND note = 'RETURN: بقايا طلب ملغى قبل الشحن' AND date = '2026-03-01 11:45:00' LIMIT 1)
    UNION ALL
    SELECT 'كشمير', 4, 'مقاس رول غير مطابق لمواصفة العميل', '2026-03-20', 6, 2,
           (SELECT movement_id FROM stock_movements WHERE fabric_id = 6 AND type = 'IN' AND note = 'RETURN: مقاس رول غير مطابق لمواصفة العميل' AND date = '2026-03-20 10:35:00' LIMIT 1)
) AS seed
WHERE @seed_done = 0
  AND seed.movement_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM returns r
      WHERE r.fabric_id = seed.fabric_id
        AND r.date = seed.date
        AND r.quantity = seed.quantity
        AND r.reason = seed.reason
  );

INSERT INTO notifications (type, title, message, is_read, created_at)
SELECT seed.type, seed.title, seed.message, seed.is_read, seed.created_at
FROM (
    SELECT 'low_stock' AS type, 'تنبيه مخزون منخفض' AS title, 'كمية الكشمير اقتربت من الحد الأدنى بعد آخر عمليات الصرف.' AS message, 0 AS is_read, '2026-03-21 08:30:00' AS created_at
    UNION ALL
    SELECT 'high_waste', 'تنبيه ارتفاع هدر', 'تم تسجيل هدر أعلى من المعتاد على القطن المصري خلال وردية القص.' , 1, '2026-01-12 16:30:00'
    UNION ALL
    SELECT 'production', 'متابعة أمر إنتاج', 'أمر إنتاج البوليستر الصناعي ما زال قيد التنفيذ على الخط الرئيسي.', 0, '2026-03-07 09:00:00'
) AS seed
WHERE @seed_done = 0;

INSERT INTO costs (cost_type, batch_number, product_name, quantity, price, date)
SELECT seed.cost_type, seed.batch_number, seed.product_name, seed.quantity, seed.price, seed.date
FROM (
    SELECT 'مواد خام' AS cost_type, 'B-2601' AS batch_number, 'مفارش قطنية فاخرة' AS product_name, 70 AS quantity, 875.00 AS price, '2026-01-12' AS date
    UNION ALL
    SELECT 'صباغة وتشطيب', 'B-2602', 'ستائر كتان مخططة', 55, 420.00, '2026-02-08'
    UNION ALL
    SELECT 'تعبئة وتغليف', 'B-2603', 'أوشحة حرير كلاسيكية', 28, 190.00, '2026-02-04'
    UNION ALL
    SELECT 'صيانة تشغيلية', 'M-2603', 'خط الخياطة الرئيسي', 1, 310.00, '2026-03-10'
    UNION ALL
    SELECT 'مستلزمات جودة', 'Q-2604', 'فحص نهائي للشحنات', 1, 145.00, '2026-04-11'
) AS seed
WHERE @seed_done = 0
  AND NOT EXISTS (
      SELECT 1
      FROM costs c
      WHERE c.cost_type = seed.cost_type
        AND c.batch_number = seed.batch_number
        AND c.date = seed.date
  );

UPDATE system_settings
SET `value` = 'done'
WHERE `key` = 'demo_seed_2026_04'
  AND @seed_done = 0;

COMMIT;
