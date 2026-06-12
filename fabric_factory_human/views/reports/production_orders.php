<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-list-check"></i> تقرير - أوامر الإنتاج</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>توزيع أوامر الإنتاج</h2>
                <p>عدد الأوامر حسب الحالة الحالية.</p>
            </div>
            <span class="chart-pill">أوامر</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($ordersByStatus === []): ?>
                <p class="chart-empty">لا توجد أوامر لعرض الرسم البياني.</p>
            <?php else: ?>
                <?php foreach ($ordersByStatus as $status => $count): ?>
                    <?php $width = max(8, (int) round(($count / $maxOrderStatus) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($statusLabels[$status] ?? $status); ?></span>
                            <strong><?php echo format_number_value($count); ?></strong>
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

<?php report_render_error($error); ?>

<div class="card no-print">
    <form method="GET">
        <div class="form-row">
            <div class="form-group">
                <label for="line_id">خط الإنتاج</label>
                <select id="line_id" name="line_id">
                    <option value="">الكل</option>
                    <?php foreach ($lineRows as $line): ?>
                        <option value="<?php echo (int) $line['line_id']; ?>" <?php echo $line_id === (int) $line['line_id'] ? 'selected' : ''; ?>>
                            <?php echo h($line['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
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

<div class="card">
    <div class="search-bar no-print">
        <input type="text" id="searchInput" placeholder="ابحث في أوامر الإنتاج...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('productionOrdersTable', 'production_orders_report.csv')">
            <i class="fas fa-download"></i> تصدير CSV
        </button>
    </div>
    <div class="table-responsive">
        <table id="productionOrdersTable">
            <thead>
                <tr>
                    <th>رقم الأمر</th>
                    <th>خط الإنتاج</th>
                    <th>القماش المستخدم</th>
                    <th>الحالة</th>
                    <th>الكمية</th>
                    <th>تاريخ البدء</th>
                    <th>تاريخ الانتهاء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>#<?php echo (int) $row['order_id']; ?></td>
                        <td><?php echo h($row['line_name'] ?? 'غير محدد'); ?></td>
                        <td><?php echo h($row['fabric_name'] ?? 'غير محدد'); ?></td>
                        <td><span class="badge badge-<?php echo report_status_badge_class($row['status'] ?? 'pending'); ?>"><?php echo h(translate_status($row['status'] ?? 'pending')); ?></span></td>
                        <td><?php echo format_number_value($row['quantity']); ?></td>
                        <td><?php echo h(date('Y-m-d H:i', strtotime($row['start_date']))); ?></td>
                        <td><?php echo $row['end_date'] ? h(date('Y-m-d H:i', strtotime($row['end_date']))) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'productionOrdersTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
