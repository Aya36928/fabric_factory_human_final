<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-industry"></i> تقرير - خطوط الإنتاج</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="stats-grid">
    <div class="stat-card success"><h3>الخطوط النشطة</h3><div class="value"><?php echo format_number_value($activeCount); ?></div></div>
    <div class="stat-card danger"><h3>الخطوط المتوقفة</h3><div class="value"><?php echo format_number_value($stoppedCount); ?></div></div>
    <div class="stat-card warning"><h3>خطوط الصيانة</h3><div class="value"><?php echo format_number_value($maintenanceCount); ?></div></div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>إنتاجية خطوط الإنتاج</h2>
                <p>إجمالي الكميات المنتجة لكل خط.</p>
            </div>
            <span class="chart-pill">خطوط</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($topLineRows === []): ?>
                <p class="chart-empty">لا توجد بيانات خطوط لعرضها.</p>
            <?php else: ?>
                <?php foreach ($topLineRows as $row): ?>
                    <?php $width = max(8, (int) round((((float) ($row['total_quantity_produced'] ?? 0)) / $maxLineOutput) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($row['name']); ?></span>
                            <strong><?php echo format_number_value($row['total_quantity_produced'] ?? 0); ?></strong>
                        </div>
                        <div class="bar-chart-track">
                            <div class="bar-chart-fill accent" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="card">
    <div class="search-bar no-print">
        <input type="text" id="searchInput" placeholder="ابحث عن خط إنتاج...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('productionLinesTable', 'production_lines_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="productionLinesTable">
            <thead>
                <tr>
                    <th>اسم الخط</th>
                    <th>الطاقة الإنتاجية</th>
                    <th>الحالة</th>
                    <th>عدد الأوامر</th>
                    <th>إجمالي الإنتاج</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo h($row['name']); ?></td>
                        <td><?php echo format_number_value($row['capacity']); ?></td>
                        <td><span class="badge badge-<?php echo report_status_badge_class($row['status']); ?>"><?php echo h(translate_status($row['status'])); ?></span></td>
                        <td><?php echo format_number_value($row['total_orders'] ?? 0); ?></td>
                        <td><?php echo format_number_value($row['total_quantity_produced'] ?? 0); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'productionLinesTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
