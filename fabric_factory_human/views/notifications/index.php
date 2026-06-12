<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-bell"></i> التنبيهات</h1>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="ابحث عن تنبيه...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('notificationsTable', 'notifications.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="notificationsTable">
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>العنوان</th>
                    <th>الرسالة</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $notification): ?>
                <tr>
                    <td><span class="badge badge-<?php echo h($notification['type_class']); ?>"><?php echo h($notification['type']); ?></span></td>
                    <td><?php echo h($notification['title']); ?></td>
                    <td>
                        <?php
                        $message = (string) $notification['message'];
                        echo h(substr($message, 0, 70));
                        echo strlen($message) > 70 ? '...' : '';
                        ?>
                        <?php if ($notification['type'] === 'low_stock'): ?>
                            <div class="notification-link">
                                <a href="<?php echo h(PUBLIC_URL . '/inventory/low_stock.php'); ?>">عرض المنتجات منخفضة المخزون</a>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo h(date('Y-m-d H:i', strtotime((string) $notification['created_at']))); ?></td>
                    <td><span class="badge badge-<?php echo h($notification['status_class']); ?>"><?php echo h($notification['status_text']); ?></span></td>
                    <td>
                        <div class="table-actions">
                            <?php if (!(int) $notification['is_read']): ?>
                            <a href="<?php echo h(PUBLIC_URL . '/notifications/index.php?mark_read=' . (int) $notification['notification_id']); ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> وضع علامة
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo h(PUBLIC_URL . '/notifications/index.php?delete=' . (int) $notification['notification_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا التنبيه؟')">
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

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-exclamation-circle"></i> ملخص التنبيهات</h2>
    </div>

    <div class="stats-grid">
        <div class="stat-card warning">
            <div class="icon"><i class="fas fa-box"></i></div>
            <h3>مخزون منخفض</h3>
            <div class="value"><?php echo format_number_value($summary['low_stock']); ?></div>
        </div>

        <div class="stat-card danger">
            <div class="icon"><i class="fas fa-stop"></i></div>
            <h3>خطوط متوقفة</h3>
            <div class="value"><?php echo format_number_value($summary['line_stopped']); ?></div>
        </div>

        <div class="stat-card danger">
            <div class="icon"><i class="fas fa-trash"></i></div>
            <h3>هدر عالي</h3>
            <div class="value"><?php echo format_number_value($summary['high_waste']); ?></div>
        </div>
    </div>
</div>

<script>
filterTable('searchInput', 'notificationsTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
