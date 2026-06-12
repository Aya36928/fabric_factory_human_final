<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-arrows-alt"></i> حركة المخزون</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/inventory/add_movement.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة حركة جديدة
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?php echo h($error); ?>
    </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="ابحث عن حركة...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('movementsTable', 'stock_movements.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="movementsTable">
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>نوع الحركة</th>
                    <th>الكمية</th>
                    <th>التفاصيل</th>
                    <th>التاريخ</th>
                    <th>المستخدم</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movements as $movement): ?>
                    <tr>
                        <td><?php echo h($movement['fabric_name']); ?></td>
                        <td><span class="badge badge-<?php echo h($movement['type_class']); ?>"><?php echo h($movement['type_label']); ?></span></td>
                        <td><?php echo format_number_value($movement['quantity']); ?></td>
                        <td><?php echo h($movement['details'] !== '' ? $movement['details'] : '-'); ?></td>
                        <td><?php echo h(date('Y-m-d H:i', strtotime((string) $movement['date']))); ?></td>
                        <td><?php echo h($movement['user_name'] !== '' ? $movement['user_name'] : '-'); ?></td>
                        <td>
                            <?php if ($movement['is_return_movement']): ?>
                                <span class="badge badge-secondary">من صفحة المرتجعات</span>
                            <?php else: ?>
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/stock_movements.php?delete=' . (int) $movement['movement_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذه الحركة؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'movementsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
