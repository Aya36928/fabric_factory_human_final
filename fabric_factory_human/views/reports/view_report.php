<?php require_once VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-file-chart-column"></i> <?php echo htmlspecialchars($reportData['definition']['title']); ?></h1>
        <p class="breadcrumb"><?php echo htmlspecialchars($reportData['definition']['description']); ?></p>
    </div>
    <div class="btn-group">
        <button class="btn btn-secondary no-print" onclick="printReportDocument('print')">
            <i class="fas fa-print"></i> طباعة
        </button>
        <a class="btn btn-success no-print" href="<?php echo PUBLIC_URL; ?>/reports/export_report.php?report=<?php echo urlencode($reportId); ?>&start_date=<?php echo urlencode($reportData['filters']['start_date']); ?>&end_date=<?php echo urlencode($reportData['filters']['end_date']); ?>">
            <i class="fas fa-file-pdf"></i> تصدير PDF
        </a>
        <a class="btn btn-secondary no-print" href="<?php echo PUBLIC_URL; ?>/reports/index.php">
            <i class="fas fa-arrow-left"></i> العودة
        </a>
    </div>
</div>

<div class="card no-print">
    <form method="GET">
        <input type="hidden" name="report" value="<?php echo htmlspecialchars($reportId); ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="start_date">من تاريخ</label>
                <input type="date" id="start_date" name="start_date"
                       value="<?php echo htmlspecialchars($reportData['filters']['start_date']); ?>"
                       <?php echo $reportData['definition']['date_field'] ? '' : 'disabled'; ?>>
            </div>
            <div class="form-group">
                <label for="end_date">إلى تاريخ</label>
                <input type="date" id="end_date" name="end_date"
                       value="<?php echo htmlspecialchars($reportData['filters']['end_date']); ?>"
                       <?php echo $reportData['definition']['date_field'] ? '' : 'disabled'; ?>>
            </div>
        </div>
        <div class="btn-group right">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> تطبيق الفلاتر
            </button>
        </div>
    </form>
</div>

<div class="summary-grid">
    <?php foreach ($reportData['summary'] as $summaryItem): ?>
        <div class="summary-tile">
            <span class="summary-label"><?php echo htmlspecialchars((string) $summaryItem['label']); ?></span>
            <strong class="summary-value"><?php echo htmlspecialchars(report_value_format($summaryItem['value'])); ?></strong>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-table"></i> بيانات التقرير</h2>
    </div>
    <div class="table-responsive">
        <table id="dynamicReportTable">
            <thead>
                <tr>
                    <?php foreach ($reportData['columns'] as $column): ?>
                        <th><?php echo htmlspecialchars($column['label']); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData['rows'])): ?>
                    <tr>
                        <td colspan="<?php echo max(1, count($reportData['columns'])); ?>" class="text-center">
                            لا توجد بيانات مطابقة للفلاتر المختارة.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reportData['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($reportData['columns'] as $column): ?>
                                <td><?php echo htmlspecialchars(report_value_format($row[$column['key']] ?? '')); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-brain"></i> منطق التوليد الذكي</h2>
    </div>
    <div class="notes-list">
        <?php foreach ($reportData['analysis_notes'] as $note): ?>
            <div class="note-item"><?php echo htmlspecialchars($note); ?></div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layout/footer.php'; ?>
