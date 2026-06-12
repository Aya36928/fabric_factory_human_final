<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-boxes-stacked"></i> تقرير - المخزون الحالي</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="card no-print">
    <form method="GET">
        <div class="form-row">
            <?php if ($hasCreatedAt): ?>
                <div class="form-group">
                    <label for="from">من تاريخ</label>
                    <input type="date" id="from" name="from" value="<?php echo h($fromDate); ?>">
                </div>
                <div class="form-group">
                    <label for="to">إلى تاريخ</label>
                    <input type="date" id="to" name="to" value="<?php echo h($toDate); ?>">
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-circle-info"></i> لا يوجد حقل تاريخ في جدول الأقمشة، لذلك تم إخفاء فلتر التاريخ.
                </div>
            <?php endif; ?>
        </div>
        <div class="btn-group right">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> تطبيق الفلتر</button>
        </div>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon"><i class="fas fa-box"></i></div>
        <h3>عدد الأقمشة</h3>
        <div class="value"><?php echo $totalCount; ?></div>
    </div>
    <div class="stat-card success">
        <div class="icon"><i class="fas fa-sack-dollar"></i></div>
        <h3>إجمالي قيمة المخزون</h3>
        <div class="value"><?php echo format_number_value($totalValue, 2); ?></div>
    </div>
    <div class="stat-card warning">
        <div class="icon"><i class="fas fa-triangle-exclamation"></i></div>
        <h3>مخزون منخفض</h3>
        <div class="value"><?php echo $lowStockCount; ?></div>
    </div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>أعلى الأقمشة في المخزون</h2>
                <p>مقارنة سريعة لأكثر الأصناف توفراً ضمن الفلتر الحالي.</p>
            </div>
            <span class="chart-pill">مخزون</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($topQuantityRows === []): ?>
                <p class="chart-empty">لا توجد بيانات لعرض الرسم البياني.</p>
            <?php else: ?>
                <?php foreach ($topQuantityRows as $row): ?>
                    <?php $width = max(8, (int) round(((float) $row['quantity'] / $maxTopQuantity) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($row['name']); ?></span>
                            <strong><?php echo format_number_value($row['quantity']); ?></strong>
                        </div>
                        <div class="bar-chart-track soft">
                            <div class="bar-chart-fill success" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="card">
    <div class="search-bar no-print">
        <input type="text" id="searchInput" placeholder="ابحث عن عنصر في المخزون...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('inventoryTable', 'inventory_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>

    <div class="table-responsive">
        <table id="inventoryTable">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>النوع</th>
                    <th>الكمية</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة الإجمالية</th>
                    <th>الحد الأدنى</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php $isLow = (int) $row['quantity'] <= (int) $row['min_quantity']; ?>
                    <tr class="<?php echo $isLow ? 'row-low-stock' : ''; ?>">
                        <td><?php echo h($row['name']); ?></td>
                        <td><?php echo h($row['type']); ?></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo format_number_value($row['unit_price'], 2); ?></td>
                        <td><?php echo format_number_value($row['total_value'], 2); ?></td>
                        <td><?php echo format_number_value($row['min_quantity']); ?></td>
                        <td><span class="badge badge-<?php echo $isLow ? 'danger' : 'success'; ?>"><?php echo $isLow ? 'منخفض' : 'طبيعي'; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'inventoryTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
