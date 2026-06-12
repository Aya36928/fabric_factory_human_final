<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-trash"></i> تقرير - الفاقد والهدر</h1>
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
    <div class="stat-card danger">
        <div class="icon"><i class="fas fa-sack-xmark"></i></div>
        <h3>إجمالي قيمة الهدر</h3>
        <div class="value"><?php echo format_number_value($totalWasteValue, 2); ?></div>
    </div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>أكثر الأقمشة تعرضًا للهدر</h2>
                <p>إجمالي الكمية المهدرة حسب القماش ضمن الفترة الحالية.</p>
            </div>
            <span class="chart-pill">هدر</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($wasteByFabric === []): ?>
                <p class="chart-empty">لا توجد بيانات هدر لعرضها.</p>
            <?php else: ?>
                <?php foreach ($wasteByFabric as $fabricName => $wasteQuantity): ?>
                    <?php $width = max(8, (int) round(($wasteQuantity / $maxWasteQuantity) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($fabricName); ?></span>
                            <strong><?php echo format_number_value($wasteQuantity); ?></strong>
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
        <input type="text" id="searchInput" placeholder="ابحث داخل تقرير الهدر...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('wasteTable', 'waste_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="wasteTable">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>اسم القماش</th>
                    <th>الكمية المهدرة</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة المالية للهدر</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr class="row-low-stock">
                        <td><?php echo h(date('Y-m-d H:i', strtotime($row['date']))); ?></td>
                        <td><?php echo h($row['fabric_name'] ?? 'غير معروف'); ?></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo format_number_value($row['unit_price'] ?? 0, 2); ?></td>
                        <td><?php echo format_number_value($row['waste_value'] ?? 0, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'wasteTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
