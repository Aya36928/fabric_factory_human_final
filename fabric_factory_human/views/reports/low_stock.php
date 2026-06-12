<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-triangle-exclamation"></i> تقرير - المخزون المنخفض</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="stats-grid">
    <div class="stat-card warning">
        <div class="icon"><i class="fas fa-box-open"></i></div>
        <h3>عدد العناصر منخفضة المخزون</h3>
        <div class="value"><?php echo format_number_value($lowStockCount); ?></div>
    </div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>أعلى حالات النقص</h2>
                <p>الأقمشة الأكثر احتياجًا لإعادة التزويد.</p>
            </div>
            <span class="chart-pill">تنبيه</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($topShortageRows === []): ?>
                <p class="chart-empty">لا توجد عناصر منخفضة المخزون حالياً.</p>
            <?php else: ?>
                <?php foreach ($topShortageRows as $row): ?>
                    <?php
                    $shortage = max(0, (float) $row['min_quantity'] - (float) $row['quantity']);
                    $width = max(8, (int) round(($shortage / $maxShortage) * 100));
                    ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($row['name']); ?></span>
                            <strong><?php echo format_number_value($shortage); ?></strong>
                        </div>
                        <div class="bar-chart-track muted">
                            <div class="bar-chart-fill warning-fill" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="card">
    <div class="search-bar no-print">
        <input type="text" id="searchInput" placeholder="ابحث عن قماش منخفض المخزون...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('lowStockTable', 'low_stock_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="lowStockTable">
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>النوع</th>
                    <th>الكمية الحالية</th>
                    <th>الحد الأدنى</th>
                    <th>النقص</th>
                    <th>سعر الوحدة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr class="row-low-stock">
                        <td><?php echo h($row['name']); ?></td>
                        <td><?php echo h($row['type']); ?></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo format_number_value($row['min_quantity']); ?></td>
                        <td><?php echo format_number_value((int) $row['min_quantity'] - (int) $row['quantity']); ?></td>
                        <td><?php echo format_number_value($row['unit_price'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'lowStockTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
