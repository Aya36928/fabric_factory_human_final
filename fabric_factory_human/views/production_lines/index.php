<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-industry"></i> خطوط الإنتاج</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/production/add_production_line.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة خط جديد
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
    </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="ابحث عن خط إنتاج...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('linesTable', 'production_lines.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="linesTable">
            <thead>
                <tr>
                    <th>اسم الخط</th>
                    <th>السعة (وحدة/ساعة)</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lines as $line): ?>
                    <tr>
                        <td><?php echo h($line['name']); ?></td>
                        <td><?php echo format_number_value($line['capacity']); ?></td>
                        <td><span class="badge badge-<?php echo h($line['status_class']); ?>"><?php echo h(translate_status($line['status'])); ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h(PUBLIC_URL . '/production/edit_production_line.php?id=' . (int) $line['line_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h(PUBLIC_URL . '/production/production_lines.php?delete=' . (int) $line['line_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا الخط؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'linesTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
