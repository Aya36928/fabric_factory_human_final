<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-check"></i> المنتجات النهائية</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/production/add_finished_product.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة منتج جديد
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
        <input type="text" id="searchInput" placeholder="ابحث عن منتج...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('productsTable', 'finished_products.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="productsTable">
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكمية</th>
                    <th>أمر الإنتاج</th>
                    <th>القماش</th>
                    <th>تاريخ الإنتاج</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo h($product['name']); ?></td>
                        <td><?php echo format_number_value($product['quantity']); ?></td>
                        <td>#<?php echo (int) $product['order_id']; ?></td>
                        <td><?php echo h($product['fabric_name']); ?></td>
                        <td><?php echo h(date('Y-m-d', strtotime((string) $product['production_date']))); ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h(PUBLIC_URL . '/production/edit_finished_product.php?id=' . (int) $product['product_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h(PUBLIC_URL . '/production/finished_products.php?delete=' . (int) $product['product_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا المنتج؟')">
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
filterTable('searchInput', 'productsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
