<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-box"></i> إدارة الأقمشة والمخزون</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/inventory/add_fabric.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة قماش جديد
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
        <input type="text" id="searchInput" placeholder="ابحث عن قماش...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('fabricsTable', 'fabrics.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="fabricsTable">
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>النوع</th>
                    <th>الكمية</th>
                    <th>الحد الأدنى</th>
                    <th>السعر (للوحدة)</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fabrics as $fabric): ?>
                    <tr class="<?php echo $fabric['is_low_stock'] ? 'row-low-stock' : ''; ?>">
                        <td><?php echo h($fabric['name']); ?></td>
                        <td><?php echo h($fabric['type']); ?></td>
                        <td><?php echo format_number_value($fabric['quantity']); ?></td>
                        <td><?php echo format_number_value($fabric['minimum_quantity']); ?></td>
                        <td><?php echo number_format((float) $fabric['unit_price'], 2); ?> شيكل</td>
                        <td><span class="badge badge-<?php echo h($fabric['status_class']); ?>"><?php echo h($fabric['status_text']); ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/edit_fabric.php?id=' . (int) $fabric['fabric_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/fabrics.php?delete=' . (int) $fabric['fabric_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا القماش؟')">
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
filterTable('searchInput', 'fabricsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
