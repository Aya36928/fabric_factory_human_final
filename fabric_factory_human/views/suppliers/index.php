<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-truck"></i> إدارة الموردين</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/inventory/add_supplier.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة مورد جديد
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
        <input type="text" id="searchInput" placeholder="ابحث عن مورد...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('suppliersTable', 'suppliers.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="suppliersTable">
            <thead>
                <tr>
                    <th>اسم المورد</th>
                    <th>الهاتف</th>
                    <th>العنوان</th>
                    <th>نوع النشاط</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($suppliers as $supplier): ?>
                    <tr>
                        <td><?php echo h($supplier['name']); ?></td>
                        <td><?php echo h($supplier['contact']); ?></td>
                        <td><?php echo h($supplier['address']); ?></td>
                        <td><?php echo h($supplier['business_type']); ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/edit_supplier.php?id=' . (int) $supplier['supplier_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/suppliers.php?delete=' . (int) $supplier['supplier_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا المورد؟')">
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
filterTable('searchInput', 'suppliersTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
