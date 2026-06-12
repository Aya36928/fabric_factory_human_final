<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-money-bill-wave"></i> تقرير - التكاليف</h1>
    </div>
    <?php report_back_and_print_actions(); ?>
</div>

<?php if (!$costsTableExists): ?>
    <div class="alert alert-warning">
        <i class="fas fa-circle-info"></i> جدول التكاليف غير موجود بعد. يرجى إضافة بيانات التكاليف أولاً.
    </div>
    <div class="card">
        <div class="card-header">
            <h2>SQL المطلوب لإنشاء جدول التكاليف</h2>
        </div>
        <pre class="code-block"><code><?php echo h($createCostsSql); ?></code></pre>
    </div>
<?php else: ?>
    <?php report_render_error($error); ?>
    <div class="stats-grid">
        <div class="stat-card danger"><h3>إجمالي التكاليف</h3><div class="value"><?php echo format_number_value($totalCosts, 2); ?></div></div>
    </div>
    <div class="chart-grid">
        <section class="chart-card">
            <div class="chart-card-head">
                <div>
                    <h2>التكاليف حسب النوع</h2>
                    <p>أعلى بنود التكلفة المسجلة في النظام.</p>
                </div>
                <span class="chart-pill">تكاليف</span>
            </div>
            <div class="bar-chart-list">
                <?php if ($costByType === []): ?>
                    <p class="chart-empty">لا توجد بيانات تكاليف لعرضها.</p>
                <?php else: ?>
                    <?php foreach ($costByType as $type => $value): ?>
                        <?php $width = max(8, (int) round(($value / $maxCostTypeValue) * 100)); ?>
                        <div class="bar-chart-row">
                            <div class="bar-chart-labels">
                                <span><?php echo h($type); ?></span>
                                <strong><?php echo format_number_value($value, 2); ?></strong>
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
            <input type="text" id="searchInput" placeholder="ابحث في التكاليف...">
            <button class="btn btn-secondary" onclick="exportTableToCSV('costsTable', 'costs_report.csv')">
                <i class="fas fa-download"></i> تصدير CSV
            </button>
        </div>
        <div class="table-responsive">
            <table id="costsTable">
                <thead>
                    <tr>
                        <th>نوع التكلفة</th>
                        <th>رقم الدفعة</th>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo h($row['cost_type'] ?? ''); ?></td>
                            <td><?php echo h($row['batch_number'] ?? ''); ?></td>
                            <td><?php echo h($row['product_name'] ?? ''); ?></td>
                            <td><?php echo format_number_value($row['quantity'] ?? 0); ?></td>
                            <td><?php echo format_number_value($row['price'] ?? 0, 2); ?></td>
                            <td><?php echo h($row['date'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
    filterTable('searchInput', 'costsTable');
    </script>
<?php endif; ?>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
