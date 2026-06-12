<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-sliders"></i> تقرير - مخصص</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php report_render_error($error); ?>

<div class="card no-print">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="report_type">نوع التقرير</label>
                <select id="report_type" name="report_type" required>
                    <option value="">اختر نوع التقرير</option>
                    <option value="inventory" <?php echo $reportType === 'inventory' ? 'selected' : ''; ?>>المخزون</option>
                    <option value="stock_movements" <?php echo $reportType === 'stock_movements' ? 'selected' : ''; ?>>حركة المخزون</option>
                    <option value="production_orders" <?php echo $reportType === 'production_orders' ? 'selected' : ''; ?>>أوامر الإنتاج</option>
                    <option value="finished_products" <?php echo $reportType === 'finished_products' ? 'selected' : ''; ?>>المنتجات النهائية</option>
                    <option value="waste" <?php echo $reportType === 'waste' ? 'selected' : ''; ?>>الهدر</option>
                    <option value="returns" <?php echo $reportType === 'returns' ? 'selected' : ''; ?>>المرتجعات</option>
                </select>
            </div>
            <div class="form-group">
                <label for="keyword">كلمة البحث</label>
                <input type="text" id="keyword" name="keyword" value="<?php echo h($keyword); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="date_from">تاريخ البداية</label>
                <input type="date" id="date_from" name="date_from" value="<?php echo h($fromDate); ?>">
            </div>
            <div class="form-group">
                <label for="date_to">تاريخ النهاية</label>
                <input type="date" id="date_to" name="date_to" value="<?php echo h($toDate); ?>">
            </div>
        </div>
        <div class="btn-group right">
            <button type="submit" class="btn btn-primary"><i class="fas fa-play"></i> تشغيل التقرير</button>
        </div>
    </form>
</div>

<?php if ($submitted && $reportType !== '' && $error === ''): ?>
    <div class="stats-grid">
        <div class="stat-card">
            <h3>عدد النتائج</h3>
            <div class="value"><?php echo format_number_value($resultCount); ?></div>
        </div>
        <?php if ($secondaryMetricValue !== null): ?>
            <div class="stat-card success">
                <h3><?php echo h($secondaryMetricLabel); ?></h3>
                <div class="value"><?php echo format_number_value($secondaryMetricValue, 2); ?></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="chart-grid">
        <section class="chart-card">
            <div class="chart-card-head">
                <div>
                    <h2><?php echo h($chartTitle !== '' ? $chartTitle : 'ملخص النتائج'); ?></h2>
                    <p><?php echo h($chartSubtitle !== '' ? $chartSubtitle : 'الرسم البياني مبني على النتائج الحالية للتقرير.'); ?></p>
                </div>
                <span class="chart-pill"><?php echo h($chartPill !== '' ? $chartPill : 'مخصص'); ?></span>
            </div>
            <div class="bar-chart-list">
                <?php if ($chartRows === []): ?>
                    <p class="chart-empty">لا توجد بيانات كافية لعرض الرسم البياني لهذا التقرير.</p>
                <?php else: ?>
                    <?php foreach ($chartRows as $chartRow): ?>
                        <?php $width = max(8, (int) round((((float) $chartRow['value']) / $chartMaxValue) * 100)); ?>
                        <div class="bar-chart-row">
                            <div class="bar-chart-labels">
                                <span><?php echo h($chartRow['label']); ?></span>
                                <strong><?php echo format_number_value($chartRow['value'], 2); ?></strong>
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
            <input type="text" id="searchInput" placeholder="ابحث داخل النتائج...">
            <button class="btn btn-secondary" onclick="exportTableToCSV('customReportTable', 'custom_report.csv')">
                <i class="fas fa-download"></i> تصدير CSV
            </button>
        </div>
        <div class="table-responsive">
            <table id="customReportTable">
                <thead>
                    <tr>
                        <?php foreach ($columns as $label => $field): ?>
                            <th><?php echo h($label); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($columns as $label => $field): ?>
                                <td><?php echo h((string) ($row[$field] ?? '')); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    filterTable('searchInput', 'customReportTable');
    </script>
<?php endif; ?>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
