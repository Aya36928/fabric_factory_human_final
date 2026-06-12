<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-rotate-left"></i> تقرير - المرتجعات</h1>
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
    <div class="stat-card warning"><h3>إجمالي المرتجعات</h3><div class="value"><?php echo $totalReturns; ?></div></div>
    <div class="stat-card"><h3>إجمالي الكميات المرتجعة</h3><div class="value"><?php echo $totalQuantity; ?></div></div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>المرتجعات حسب القماش</h2>
                <p>أكثر الأقمشة التي سجلت عليها مرتجعات.</p>
            </div>
            <span class="chart-pill">مرتجعات</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($returnsByFabric === []): ?>
                <p class="chart-empty">لا توجد مرتجعات لعرضها.</p>
            <?php else: ?>
                <?php foreach ($returnsByFabric as $fabricName => $quantity): ?>
                    <?php $width = max(8, (int) round(($quantity / $maxReturnFabricValue) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($fabricName); ?></span>
                            <strong><?php echo format_number_value($quantity); ?></strong>
                        </div>
                        <div class="bar-chart-track">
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
        <input type="text" id="searchInput" placeholder="ابحث في المرتجعات...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('returnsReportTable', 'returns_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="returnsReportTable">
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>الكمية</th>
                    <th>السبب</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo h($row['fabric_name'] ?: $row['item_name']); ?></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo h($row['reason']); ?></td>
                        <td><?php echo h($row['date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'returnsReportTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
