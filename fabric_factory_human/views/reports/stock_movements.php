<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-right-left"></i> تقرير - حركة المخزون</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="card no-print">
    <form method="GET">
        <div class="form-row">
            <div class="form-group">
                <label for="type">نوع الحركة</label>
                <select id="type" name="type">
                    <option value="">الكل</option>
                    <option value="IN" <?php echo $type === 'IN' ? 'selected' : ''; ?>>IN</option>
                    <option value="OUT" <?php echo $type === 'OUT' ? 'selected' : ''; ?>>OUT</option>
                    <option value="WASTE" <?php echo $type === 'WASTE' ? 'selected' : ''; ?>>WASTE</option>
                    <option value="RETURN" <?php echo $type === 'RETURN' ? 'selected' : ''; ?>>RETURN</option>
                </select>
            </div>
            <div class="form-group">
                <label for="search">اسم القماش</label>
                <input type="text" id="search" name="search" value="<?php echo h($search); ?>">
            </div>
        </div>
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
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> تطبيق الفلاتر</button>
        </div>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card success"><h3>إجمالي الإدخال</h3><div class="value"><?php echo $totalIn; ?></div></div>
    <div class="stat-card warning"><h3>إجمالي الإخراج</h3><div class="value"><?php echo $totalOut; ?></div></div>
    <div class="stat-card danger"><h3>إجمالي الهدر</h3><div class="value"><?php echo $totalWaste; ?></div></div>
    <div class="stat-card"><h3>إجمالي المرتجعات</h3><div class="value"><?php echo $totalReturns; ?></div></div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>توزيع الكميات حسب نوع الحركة</h2>
                <p>الرسم يعكس إجمالي الكميات ضمن الفلاتر الحالية.</p>
            </div>
            <span class="chart-pill">الحركات</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($movementChartRows === []): ?>
                <p class="chart-empty">لا توجد بيانات لعرض الرسم البياني.</p>
            <?php else: ?>
                <?php foreach ($movementChartRows as $chartRow): ?>
                    <?php $width = max(8, (int) round(($chartRow['value'] / $maxMovementValue) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($chartRow['label']); ?></span>
                            <strong><?php echo format_number_value($chartRow['value']); ?></strong>
                        </div>
                        <div class="bar-chart-track">
                            <div class="bar-chart-fill <?php echo h($chartRow['class']); ?>" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="card">
    <div class="search-bar no-print">
        <input type="text" id="searchInput" placeholder="ابحث داخل التقرير...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('stockMovementsTable', 'stock_movements_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="stockMovementsTable">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>اسم القماش</th>
                    <th>نوع الحركة</th>
                    <th>الكمية</th>
                    <th>المستخدم</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php $isReturnMovement = str_starts_with((string) ($row['note'] ?? ''), 'RETURN:'); ?>
                    <tr>
                        <td><?php echo h(date('Y-m-d H:i', strtotime($row['date']))); ?></td>
                        <td><?php echo h($row['fabric_name'] ?? 'غير معروف'); ?></td>
                        <td><span class="badge badge-<?php echo $isReturnMovement ? 'info' : report_status_badge_class($row['type']); ?>"><?php echo h($isReturnMovement ? 'RETURN' : $row['type']); ?></span></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo h($row['user_name'] ?? 'غير محدد'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'stockMovementsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
