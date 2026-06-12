<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-list"></i> أوامر الإنتاج</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/add_production_order.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة أمر جديد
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
        <input type="text" id="searchInput" placeholder="ابحث عن أمر...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('ordersTable', 'production_orders.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="ordersTable">
            <thead>
                <tr>
                    <th>رقم الأمر</th>
                    <th>خط الإنتاج</th>
                    <th>القماش</th>
                    <th>الحالة</th>
                    <th>الكمية</th>
                    <th>تاريخ البدء</th>
                    <th>تاريخ الانتهاء</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo (int) $order['order_id']; ?></td>
                        <td><?php echo h($order['line_name']); ?></td>
                        <td><?php echo h($order['fabric_name']); ?></td>
                        <td><span class="badge badge-<?php echo report_status_badge_class($order['status'] ?? 'pending'); ?>"><?php echo h(translate_status($order['status'] ?? 'pending')); ?></span></td>
                        <td><?php echo format_number_value($order['quantity']); ?></td>
                        <td><?php echo h(date('Y-m-d H:i', strtotime((string) $order['start_date']))); ?></td>
                        <td><?php echo !empty($order['end_date']) ? h(date('Y-m-d H:i', strtotime((string) $order['end_date']))) : '-'; ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?php echo h(PUBLIC_URL . '/edit_production_order.php?id=' . (int) $order['order_id']); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo h(PUBLIC_URL . '/production_orders.php?delete=' . (int) $order['order_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا الأمر؟')">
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
filterTable('searchInput', 'ordersTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
