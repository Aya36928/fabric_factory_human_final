<?php require VIEWS_PATH . '/layout/header.php'; ?>

<style>
    .returns-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .returns-header h1 {
        margin: 0;
    }

    .returns-header-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
</style>

<div class="page-header returns-header">
    <div>
        <h1><i class="fas fa-undo"></i> المرتجعات</h1>
    </div>
    <a href="<?php echo h($returnsBaseUrl . '/add_return.php'); ?>" class="btn btn-primary returns-header-action">
        <i class="fas fa-plus"></i>
        <span>إضافة مرتجع جديد</span>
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
        <input type="text" id="searchInput" placeholder="ابحث عن مرتجع...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('returnsTable', 'returns.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="returnsTable">
            <thead>
                <tr>
                    <th>اسم العنصر</th>
                    <th>الكمية</th>
                    <th>السبب</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($returns as $return): ?>
                    <tr>
                        <td><?php echo h(($return['fabric_name'] ?? '') !== '' ? $return['fabric_name'] : $return['item_name']); ?></td>
                        <td><?php echo format_number_value($return['quantity']); ?></td>
                        <td><?php echo h($return['reason']); ?></td>
                        <td><?php echo h(date('Y-m-d', strtotime($return['date']))); ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h($returnsBaseUrl . '/edit_return.php?id=' . (int) $return['return_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h($returnsBaseUrl . '/index.php?delete=' . (int) $return['return_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا المرتجع؟')">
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
filterTable('searchInput', 'returnsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
