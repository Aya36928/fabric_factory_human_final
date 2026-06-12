<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-box-open"></i> تقرير - المنتجات النهائية</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="card no-print">
    <form method="GET">
        <div class="form-row">
            <div class="form-group">
                <label for="from">من تاريخ</label>
                <input type="date" id="from" name="from" value="<?php echo h($from); ?>">
            </div>
            <div class="form-group">
                <label for="to">إلى تاريخ</label>
                <input type="date" id="to" name="to" value="<?php echo h($to); ?>">
            </div>
        </div>
        <div class="btn-group right">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> تطبيق الفلتر</button>
        </div>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card success"><h3>إجمالي المنتجات</h3><div class="value"><?php echo format_number_value($totalProducts); ?></div></div>
    <div class="stat-card"><h3>إجمالي الكميات المنتجة</h3><div class="value"><?php echo format_number_value($totalQuantity); ?></div></div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>الإنتاج حسب الخط</h2>
                <p>إجمالي الكميات المنتجة لكل خط إنتاج.</p>
            </div>
            <span class="chart-pill">نهائي</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($productsByLine === []): ?>
                <p class="chart-empty">لا توجد بيانات منتجات نهائية لعرضها.</p>
            <?php else: ?>
                <?php foreach ($productsByLine as $lineName => $quantity): ?>
                    <?php $width = max(8, (int) round(($quantity / $maxProductsByLine) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($lineName); ?></span>
                            <strong><?php echo format_number_value($quantity); ?></strong>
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
        <input type="text" id="searchInput" placeholder="ابحث في المنتجات النهائية...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('finishedProductsTable', 'finished_products_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="finishedProductsTable">
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكمية</th>
                    <th>تاريخ الإنتاج</th>
                    <th>خط الإنتاج</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo h($row['product_name'] ?? $row['name'] ?? ''); ?></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo h(date('Y-m-d', strtotime($row['production_date']))); ?></td>
                        <td><?php echo h($row['line_name'] ?? 'غير محدد'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'finishedProductsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
