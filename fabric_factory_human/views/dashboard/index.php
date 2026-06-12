<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-chart-line"></i> لوحة التحكم</h1>
</div>

<?php if ($stats['low_stock'] > 0): ?>
<div class="alert alert-warning dashboard-alert">
    <i class="fas fa-triangle-exclamation"></i>
    <div>
        <strong>تنبيه مخزون منخفض</strong>
        <p><?php echo (int) $stats['low_stock']; ?> منتجات مخزونها منخفض.</p>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/inventory/low_stock.php'); ?>" class="btn btn-warning">
        <i class="fas fa-eye"></i> عرض القائمة
    </a>
</div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon"><i class="fas fa-box"></i></div>
        <h3>إجمالي الأقمشة</h3>
        <div class="value"><?php echo format_number_value($stats['fabrics']); ?></div>
    </div>

    <div class="stat-card success">
        <div class="icon"><i class="fas fa-industry"></i></div>
        <h3>خطوط الإنتاج</h3>
        <div class="value"><?php echo format_number_value($stats['production_lines']); ?></div>
    </div>

    <div class="stat-card warning">
        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>المخزون المنخفض</h3>
        <div class="value"><?php echo format_number_value($stats['low_stock']); ?></div>
    </div>

    <div class="stat-card danger">
        <div class="icon"><i class="fas fa-chart-bar"></i></div>
        <h3>الإنتاج اليومي</h3>
        <div class="value"><?php echo format_number_value($stats['today_production']); ?></div>
    </div>

    <div class="stat-card">
        <div class="icon"><i class="fas fa-truck"></i></div>
        <h3>الموردين</h3>
        <div class="value"><?php echo format_number_value($stats['suppliers']); ?></div>
    </div>

    <div class="stat-card success">
        <div class="icon"><i class="fas fa-arrows-alt"></i></div>
        <h3>حركات اليوم</h3>
        <div class="value"><?php echo format_number_value($stats['today_movements']); ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-history"></i> آخر الأنشطة</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>الوصف</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentActivities as $activity): ?>
                <tr>
                    <td>
                        <span class="badge badge-<?php echo h($activity['badge_class']); ?>">
                            <?php echo h(translate_status((string) $activity['type'])); ?>
                        </span>
                    </td>
                    <td><?php echo h(($activity['fabric_name'] ?? 'غير معروف') . ' - ' . format_number_value($activity['quantity']) . ' وحدة'); ?></td>
                    <td><?php echo h(date('Y-m-d H:i', strtotime((string) $activity['date']))); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($lowStockItems)): ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-bell"></i> تنبيهات المخزون المنخفض</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>الكمية الحالية</th>
                    <th>الحد الأدنى</th>
                    <th>الفرق</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowStockItems as $row): ?>
                <tr class="row-low-stock">
                    <td><?php echo h($row['name']); ?></td>
                    <td><?php echo format_number_value($row['quantity']); ?></td>
                    <td><?php echo format_number_value($row['minimum_quantity']); ?></td>
                    <td><span class="badge badge-danger"><?php echo format_number_value($row['difference']); ?></span></td>
                    <td><span class="badge badge-warning">منخفض</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="btn-group right">
        <a href="<?php echo h(PUBLIC_URL . '/inventory/low_stock.php'); ?>" class="btn btn-warning">
            <i class="fas fa-box-open"></i> عرض جميع المنتجات منخفضة المخزون
        </a>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-industry"></i> حالة خطوط الإنتاج</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>اسم الخط</th>
                    <th>السعة</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productionLines as $line): ?>
                <tr>
                    <td><?php echo h($line['name']); ?></td>
                    <td><?php echo format_number_value($line['capacity']); ?> وحدة/ساعة</td>
                    <td><span class="badge badge-<?php echo h($line['status_class']); ?>"><?php echo h(translate_status((string) $line['status'])); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
