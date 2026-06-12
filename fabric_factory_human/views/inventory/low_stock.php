<?php require_once VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-triangle-exclamation"></i> المنتجات منخفضة المخزون</h1>
        <p class="breadcrumb">عرض جميع العناصر التي وصلت إلى الحد الأدنى أو أقل.</p>
    </div>
    <a href="<?php echo PUBLIC_URL; ?>/dashboard.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> العودة إلى لوحة التحكم
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?></div>
<?php elseif (empty($lowStockItems)): ?>
    <div class="alert alert-success">
        <i class="fas fa-circle-check"></i>
        لا توجد حالياً أي منتجات منخفضة المخزون.
    </div>
<?php else: ?>
    <div class="alert alert-warning dashboard-alert">
        <i class="fas fa-bell"></i>
        <div>
            <strong>تنبيه مخزون منخفض</strong>
            <p><?php echo count($lowStockItems); ?> منتج مخزونه منخفض.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table id="lowStockTable">
                <thead>
                    <tr>
                        <th>اسم المنتج</th>
                        <th>النوع</th>
                        <th>الكمية الحالية</th>
                        <th>الحد الأدنى</th>
                        <th>العجز</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockItems as $item): ?>
                        <tr class="row-low-stock">
                            <td><?php echo h($item['name']); ?></td>
                            <td><?php echo h($item['type']); ?></td>
                            <td><?php echo format_number_value($item['quantity']); ?></td>
                            <td><?php echo format_number_value($item['minimum_quantity']); ?></td>
                            <td><span class="badge badge-danger"><?php echo format_number_value($item['difference']); ?></span></td>
                            <td><span class="badge badge-warning"><?php echo h($item['status']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once VIEWS_PATH . '/layout/footer.php'; ?>
